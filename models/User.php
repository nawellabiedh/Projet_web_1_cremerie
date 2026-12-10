<?php

namespace App\Models;

class User extends CRUD
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = ['first_name', 'last_name', 'email', 'password_hash', 'role', 'created_at', 'users_id'];

    /**
     * Retourne un compte à partir de son courriel,
     * ou false si aucun compte ne correspond.
     *
     * @param string $email
     * @return array|false
     */
    public function findByEmail(string $email)
    {
        $sql  = "SELECT * FROM $this->table WHERE email = :email";
        $stmt = $this->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }
}