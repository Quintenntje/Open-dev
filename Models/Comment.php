<?php

namespace App\Models;

class Comment extends BaseModel
{

    protected function create($data)
    {
        $sql = 'INSERT INTO `' . $this->table . '` (`post_id`, `user_id`, `content`) VALUES (:post_id, :user_id, :content)';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':post_id' => $data['post_id'], ':user_id' => $data['user_id'], ':content' => $data['content']]);
        $db_items = $pdo_statement->fetchObject();
        return self::castToModel($db_items);
    }

    protected function countCommentsByPost($post_id)
    {
        $sql = 'SELECT COUNT(*) FROM `' . $this->table . '` WHERE `post_id` = :post_id';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':post_id' => $post_id]);
        return $pdo_statement->fetchColumn();
    }

    protected function countCommentsByUser($user_id)
    {
        $sql = 'SELECT COUNT(*) FROM `' . $this->table . '` WHERE `user_id` = :user_id';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':user_id' => $user_id]);
        return $pdo_statement->fetchColumn();
    }

    protected function getCommentsByPost($post_id)
    {
        $sql = 'SELECT c.*, u.name AS user_name, u.email AS user_email
                FROM comments c
                JOIN users u ON c.user_id = u.id
                WHERE c.post_id = :post_id
                ORDER BY c.created_at ASC';

        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':post_id' => $post_id]);

        $db_items = $pdo_statement->fetchAll();
        return self::castToModel($db_items);
    }


}