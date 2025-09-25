<?php

namespace App\Models;

class Series extends BaseModel
{
    protected function search($name)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `name` LIKE :name';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':name' => '%' . $name . '%']);

        $db_items = $pdo_statement->fetchAll();
        return self::castToModel($db_items);
    }

}
