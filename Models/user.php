<?php

namespace App\Models;

class User extends BaseModel
{
    protected function create($name, $email, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = 'INSERT INTO `' . $this->table . '` (`name`, `email`, `password`) VALUES (:name, :email, :password)';

        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':name' => $name, ':email' => $email, ':password' => $password]);

        $db_items = $pdo_statement->fetchObject();
        return self::castToModel($db_items);
    }

    protected function findByEmail($email)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `email` = :email';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':email' => $email]);
        $db_items = $pdo_statement->fetchObject();
        return self::castToModel($db_items);
    }

}
