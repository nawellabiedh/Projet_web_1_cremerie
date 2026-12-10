<?php

namespace App\Models;

class User extends CRUD
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    protected $fillable = ['first_name', 'last_name', 'email', 'password_hash', 'role', 'created_at', 'users_id'];


    public function hashPassword(string $password, $cost = 10): string
    {
        $options = [
            'cost' => $cost
        ];
        return password_hash($password, PASSWORD_BCRYPT, $options);
    }

    public function checkUser(string $email, string $password): bool
    {
        $user = $this->unique('email', $email);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                session_regenerate_id();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_first_name'] = $user['first_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR']);
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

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
