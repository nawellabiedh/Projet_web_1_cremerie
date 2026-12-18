<?php

namespace App\Models;

class Shop extends CRUD
{
    protected string $table = 'shops';

    /**
     * Colonnes communes à toutes les listes de crèmeries.
     * Écrites une seule fois : la page d'accueil, les favoris et les
     * crèmeries d'un propriétaire affichent la même carte, donc elles
     * doivent recevoir exactement les mêmes colonnes.
     */
    private const COLONNES = "
        s.id,
        s.name,
        s.description,
        s.address,
        s.postal_code,
        s.city_id,
        s.owner_id,
        c.name AS city_name,
        p.name AS province_name,

        (
            SELECT si.image_url
            FROM shop_images si
            WHERE si.shop_id = s.id
            ORDER BY si.position ASC, si.id ASC
            LIMIT 1
        ) AS image_url,

        (
            SELECT si.caption
            FROM shop_images si
            WHERE si.shop_id = s.id
            ORDER BY si.position ASC, si.id ASC
            LIMIT 1
        ) AS image_alt,

        (
            SELECT ROUND(AVG(r.rating), 1)
            FROM reviews r
            WHERE r.shop_id = s.id
        ) AS average_rating,

        (
            SELECT COUNT(*)
            FROM reviews r
            WHERE r.shop_id = s.id
        ) AS review_count
    ";

    /**
     * Jointures communes à toutes les listes de crèmeries.
     */
    private const JOINTURES = "
        FROM shops s

        INNER JOIN cities c
            ON s.city_id = c.id

        INNER JOIN provinces p
            ON c.province_id = p.id
    ";

    /**
     * Récupère les crèmeries avec leurs informations complémentaires.
     */
    public function getAllWithDetails(
        string $search = '',
        string $cityId = '',
        string $sort = 'name',
        array $categories = []
    ): array {
        $sql = "
            SELECT " . self::COLONNES . "
            " . self::JOINTURES . "
            WHERE 1 = 1
        ";

        $params = [];

        // Recherche par nom, description ou adresse.
        if ($search !== '') {
            $sql .= "
                AND (
                    s.name LIKE :search_name
                    OR s.description LIKE :search_description
                    OR s.address LIKE :search_address
                )
            ";

            $searchValue = '%' . $search . '%';

            $params['search_name'] = $searchValue;
            $params['search_description'] = $searchValue;
            $params['search_address'] = $searchValue;
        }

        // Filtre par ville.
        if ($cityId !== '' && ctype_digit((string) $cityId)) {
            $sql .= " AND s.city_id = :city_id";
            $params['city_id'] = (int) $cityId;
        }

        // Filtre par catégorie.
        if (!empty($categories)) {
            $marqueurs = [];

            foreach ($categories as $index => $category) {
                $marqueur = ':category_' . $index;
                $marqueurs[] = $marqueur;
                $params[$marqueur] = $category;
            }

            $sql .= "
            AND s.id IN (
            SELECT shop_id
            FROM shop_categories
            WHERE category IN (" . implode(', ', $marqueurs) . ")
        )";
        }

        // Tri sécurisé.
        switch ($sort) {
            case 'rating':
                $sql .= " ORDER BY average_rating IS NULL, average_rating DESC, s.name ASC";
                break;

            case 'recent':
                $sql .= " ORDER BY s.created_at DESC";
                break;

            default:
                $sql .= " ORDER BY s.name ASC";
                break;
        }

        $stmt = $this->prepare($sql);
        $stmt->execute($params);

        return $this->addCategories($stmt->fetchAll());
    }

    /**
     * Récupère les crèmeries qu'un client a mises en favori.
     * Les colonnes sont les mêmes que celles de la liste principale,
     * pour que la page des favoris réutilise le même gabarit de carte.
     */
    public function getFavoritesByUserId(int $userId): array
    {
        $sql = "
            SELECT " . self::COLONNES . "
            " . self::JOINTURES . "

            INNER JOIN favorites f
                ON f.shop_id = s.id

            WHERE f.user_id = :user_id

            ORDER BY s.name ASC
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId
        ]);

        return $this->addCategories($stmt->fetchAll());
    }

    /**
     * Récupère les crèmeries gérées par un propriétaire.
     */
    public function getByOwnerId(int $ownerId): array
    {
        $sql = "
            SELECT " . self::COLONNES . "
            " . self::JOINTURES . "
            WHERE s.owner_id = :owner_id
            ORDER BY s.name ASC
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'owner_id' => $ownerId
        ]);

        return $this->addCategories($stmt->fetchAll());
    }

    /**
     * Récupère une crèmerie avec ses informations complémentaires.
     * Retourne false si elle n'existe pas.
     */
    public function getShopWithDetails(int $id)
    {
        $sql = "
            SELECT " . self::COLONNES . "
            " . self::JOINTURES . "
            WHERE s.id = :id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        $shop = $stmt->fetch();

        if (!$shop) {
            return false;
        }

        $shops = $this->addCategories([$shop]);

        return $shops[0];
    }

    /**
     * Vérifie qu'une crèmerie appartient bien à un utilisateur.
     * Sert à protéger la modification et la suppression.
     */
    public function isOwnedBy(int $shopId, int $userId): bool
    {
        $sql = "
            SELECT 1
            FROM shops
            WHERE id = :id
              AND owner_id = :owner_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'id' => $shopId,
            'owner_id' => $userId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Récupère les villes pour le filtre.
     */
    public function getCities(): array
    {
        $sql = "
            SELECT id, name
            FROM cities
            ORDER BY name ASC
        ";

        return $this->query($sql)->fetchAll();
    }

    /**
     * Ajoute à chaque crèmerie la liste de ses catégories.
     *
     * Une seule requête est faite pour toutes les crèmeries affichées,
     * et non une par crèmerie : avec vingt crèmeries, cela ferait vingt
     * allers-retours vers la base pour rien.
     */
    private function addCategories(array $shops): array
    {
        if (!$shops) {
            return [];
        }

        $ids = array_column($shops, 'id');

        // Un marqueur par identifiant : ?, ?, ?
        $marqueurs = implode(', ', array_fill(0, count($ids), '?'));

        $sql = "
            SELECT shop_id, category
            FROM shop_categories
            WHERE shop_id IN ($marqueurs)
            ORDER BY category ASC
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute($ids);

        // Les catégories sont regroupées par crèmerie.
        $categories = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $categories[$ligne['shop_id']][] = $ligne['category'];
        }

        foreach ($shops as &$shop) {
            $shop['categories'] = $categories[$shop['id']] ?? [];
        }

        unset($shop);

        return $shops;
    }

    public function getOwnedByUserId(int $userId): array
    {
        $sql = "
        SELECT
            s.*,
            c.name AS city_name,
            p.name AS province_name,

            (
                SELECT si.image_url
                FROM shop_images si
                WHERE si.shop_id = s.id
                ORDER BY si.position ASC, si.id ASC
                LIMIT 1
            ) AS image_url,

            (
                SELECT si.caption
                FROM shop_images si
                WHERE si.shop_id = s.id
                ORDER BY si.position ASC, si.id ASC
                LIMIT 1
            ) AS image_alt,

            (
                SELECT AVG(r.rating)
                FROM reviews r
                WHERE r.shop_id = s.id
            ) AS average_rating

        FROM shops s

        INNER JOIN cities c ON s.city_id = c.id
        INNER JOIN provinces p ON c.province_id = p.id

        WHERE s.owner_id = :owner_id

        ORDER BY s.name ASC
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['owner_id' => $userId]);

        $shops = $stmt->fetchAll();

        // Récupérer les catégories de chaque crèmerie
        foreach ($shops as &$shop) {

            $categorySql = "
            SELECT category
            FROM shop_categories
            WHERE shop_id = :shop_id
            ORDER BY category ASC
        ";

            $categoryStmt = $this->prepare($categorySql);

            $categoryStmt->execute([
                'shop_id' => $shop['id']
            ]);

            $shop['categories'] = $categoryStmt->fetchAll(
                \PDO::FETCH_COLUMN
            );
        }

        unset($shop);

        return $shops;
    }


    /**
     * Met à jour les catégories d'une crèmerie.
     */
    public function updateCategories(int $shopId, array $categories): void
    {
        // Supprimer les anciennes catégories.
        $stmt = $this->prepare("
        DELETE FROM shop_categories
        WHERE shop_id = :shop_id
    ");

        $stmt->execute([
            'shop_id' => $shopId
        ]);

        // Ajouter les nouvelles catégories.
        foreach ($categories as $category) {
            $stmt = $this->prepare("
            INSERT INTO shop_categories (shop_id, category)
            VALUES (:shop_id, :category)
        ");

            $stmt->execute([
                'shop_id' => $shopId,
                'category' => $category
            ]);
        }
    }
}
