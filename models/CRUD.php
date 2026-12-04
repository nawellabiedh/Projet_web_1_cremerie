<?php

namespace App\Models;

abstract class CRUD extends \PDO
{
    protected string $table;
    protected string $primaryKey = 'id';
    public function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST
             . '; dbname=' . DB_NAME
             . '; port=' . DB_PORT
             . '; charset=utf8mb4';

        parent::__construct($dsn, DB_USER, DB_PASS, [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    /**
     * Retourne toutes les lignes de la table.
     */
    final public function select($field = null, $order = "ASC"): array
    {
        if ($field === null) {
            $field = $this->primaryKey;
        }

        $sql = "SELECT * FROM $this->table ORDER BY $field $order";
        $stmt = $this->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * Retourne une ligne à partir de sa clé primaire.
     */
    final public function find(int $id)
    {
        $sql = "SELECT * FROM $this->table WHERE $this->primaryKey = :id";
        $stmt = $this->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Insère une ligne et retourne son identifiant.
     */
    final public function insert(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $markers = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO $this->table ($columns) VALUES ($markers)";
        $stmt = $this->prepare($sql);
        $stmt->execute($data);

        return (int) $this->lastInsertId();
    }

    /**
     * Met à jour une ligne et retourne le nombre de lignes modifiées.
     */
    final public function update(int $id, array $data): int
    {
        $assignments = [];
        foreach (array_keys($data) as $column) {
            $assignments[] = "$column = :$column";
        }

        $sql = "UPDATE $this->table SET " . implode(', ', $assignments)
             . " WHERE $this->primaryKey = :primary_key";

        $data['primary_key'] = $id;

        $stmt = $this->prepare($sql);
        $stmt->execute($data);

        return $stmt->rowCount();
    }

    /**
     * Supprime une ligne et retourne le nombre de lignes supprimées.
     */
    final public function delete(int $id): int
    {
        $sql = "DELETE FROM $this->table WHERE $this->primaryKey = :id";
        $stmt = $this->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount();
    }
}