<?php

namespace Model;

class ModelAdminDietList extends Operation
{
    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql = "SELECT * FROM diet WHERE is_active=1";
        if($stmt = $this->db->prepare($sql)){
            $stmt->execute();
            return $stmt->fetchAll();
        }
        return false;
    }

}