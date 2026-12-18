<?php

namespace App\Models;

use App\Models\CRUD;

class CustomerProfile extends CRUD
{
    protected string $table = 'customer_profiles';
    protected string $primaryKey = 'id';
    protected array $fillable = ['phone', 'address', 'birth_date', 'postal_code', 'city_id', 'user_id'];


    public function findByUserId(int $userId)
    {
        $sql = "SELECT
                customer_profiles.*,
                users.first_name,
                users.last_name,
                users.email,
                cities.name AS city_name,
                provinces.name AS province_name
                FROM customer_profiles
                JOIN users ON customer_profiles.user_id = users.id
                LEFT JOIN cities ON customer_profiles.city_id = cities.id
                LEFT JOIN provinces ON cities.province_id = provinces.id
                WHERE customer_profiles.user_id = :user_id";

        $stmt = $this->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch();
    }


    public function updateByUserId(int $userId, array $data)
    {
        $sql = "UPDATE customer_profiles
            SET phone = :phone,
                address = :address,
                birth_date = :birth_date,
                postal_code = :postal_code,
                city_id = :city_id
            WHERE user_id = :user_id";

        $data['user_id'] = $userId;

        $stmt = $this->prepare($sql);
        $stmt->execute($data);

        return $stmt->rowCount();
    }
}
