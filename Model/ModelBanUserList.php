<?php

namespace Model;

class ModelBanUserList extends Operation
{
    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql ="SELECT * FROM users WHERE is_active = 0";
        $stmt = $this->db->prepare($sql);
        if($stmt->execute()) return $stmt->fetchAll();
        return false;
    }
}