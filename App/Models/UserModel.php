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

    public function register(string $name, string $email, string $password)
    {
        $this->db->query('INSERT INTO users (name, email, password) VALUES(:name, :email, :password)');
        $this->db->bind(':name', $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':password', $password);

        $this->db->execute();
    }
    public function findUserByEmail(string $email)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }
}
