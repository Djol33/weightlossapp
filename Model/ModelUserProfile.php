<?php

namespace Model;

class ModelUserProfile extends Operation
{
    private $user_id;
    public function __construct($user_id)
    {
        parent::__construct();
        $this->user_id = $user_id;
    }
    public function Execute()
    {
        $sql = "SELECT fname, lname, email, dateofbirth FROM users WHERE id = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->user_id);
            if($stmt->execute()) return $stmt->fetch();
        }
        return false;
    }
}