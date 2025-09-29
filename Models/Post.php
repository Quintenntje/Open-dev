<?php

namespace App\Models;

class Post extends BaseModel
{

    protected function create($data)
    {
        $sql = 'INSERT INTO `' . $this->table . '` (`name`, `description`, `category_id`, `user_id`, `featured_image`) VALUES (:name, :description, :category_id, :user_id, :featured_image)';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':name' => $data['name'], ':description' => $data['description'], ':category_id' => $data['category_id'], ':user_id' => $data['user_id'], ':featured_image' => $data['featured_image'], ':likes' => "0"]);
        $db_items = $pdo_statement->fetchObject();
        return self::castToModel($db_items);
    }

    protected function update($data)
    {
        $sql = 'UPDATE `' . $this->table . '` SET `name` = :name, `description` = :description, `category_id` = :category_id, `featured_image` = :featured_image WHERE `id` = :id';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':name' => $data['name'], ':description' => $data['description'], ':category_id' => $data['category_id'], ':featured_image' => $data['featured_image'], ':id' => $data['id']]);
        $db_items = $pdo_statement->fetchObject();
        return self::castToModel($db_items);
    }

    protected function search($name)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `name` LIKE :name';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':name' => '%' . $name . '%']);

        $db_items = $pdo_statement->fetchAll();
        return self::castToModel($db_items);
    }

    protected function filterOnCategory($category)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `category_id` = :category';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':category' => $category]);
        $db_items = $pdo_statement->fetchAll();
        return self::castToModel($db_items);
    }

    protected function postsByUser($user)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `user_id` = :user';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':user' => $user]);
        $db_items = $pdo_statement->fetchAll();
        return self::castToModel($db_items);
    }

    protected function countPostsByUser($user)
    {
        $sql = 'SELECT COUNT(*) FROM `' . $this->table . '` WHERE `user_id` = :user';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':user' => $user]);
        return $pdo_statement->fetchColumn();
    }

    



}
