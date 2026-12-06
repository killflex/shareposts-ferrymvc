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
