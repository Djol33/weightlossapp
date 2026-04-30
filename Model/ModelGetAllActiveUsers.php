<?php

namespace Model;

class ModelGetAllActiveUsers extends Operation
{

    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql ="SELECT * FROM users WHERE is_active = 1";
        $stmt = $this->db->prepare($sql);
        if($stmt->execute()) return $stmt->fetchAll();
        return false;
    }
}