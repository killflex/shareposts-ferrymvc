<?php

declare(strict_types=1);

namespace App\Models;

use App\Libraries\Database;

class UserModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function register(string $name, string $email, string $password): bool
    {
        $this->db->query('INSERT INTO users (name, email, password) VALUES(:name, :email, :password)');
        $this->db->bind(':name', $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $password);

        return $this->db->execute();
    }

    public function login(string $email, string $password): ?object
    {
        $user = $this->findByEmail($email);

        if ($user === null || !password_verify($password, $user->password)) {
            return null;
        }

        if (password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
            $this->updatePassword((int) $user->id, $password);
        }

        unset($user->password);
        return $user;
    }

    public function findUserByEmail(string $email): bool
    {
        $this->db->query('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $this->db->bind(':email', $email);

        return $this->db->single() !== false;
    }

    public function findByEmail(string $email): ?object
    {
        $this->db->query('SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1');
        $this->db->bind(':email', $email);

        return $this->db->single() ?: null;
    }

    public function updatePassword(int $id, string $password): bool
    {
        $this->db->query('UPDATE users SET password = :password WHERE id = :id');
        $this->db->bind(':password', password_hash($password, PASSWORD_DEFAULT));
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }
}
