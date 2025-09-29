<?php

namespace App\Models;

class PostVote extends BaseModel
{
    protected $table = 'post_votes';


    protected function votedByUser($post, $user)
    {
        $sql = 'SELECT * FROM `' . $this->table . '` WHERE `post_id` = :post AND `user_id` = :user';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':post' => $post, ':user' => $user]);
        $db_items = $pdo_statement->fetchColumn();
        return $db_items;
    }

    protected function totalVotesByPost($post)
    {
        $sql = 'SELECT SUM(`vote`) FROM `' . $this->table . '` WHERE `post_id` = :post';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':post' => $post]);
        $db_items = $pdo_statement->fetchColumn();
        return $db_items;

    }

    protected function totalVotesByUser($user)
    {
        $sql = 'SELECT SUM(`vote`) FROM `' . $this->table . '` WHERE `user_id` = :user';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute([':user' => $user]);
        $db_items = $pdo_statement->fetchColumn();
        return $db_items;
    }

}