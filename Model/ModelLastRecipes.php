<?php

namespace Model;

class ModelLastRecipes extends Operation
{
    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql = "SELECT * FROM recept WHERE is_active = 1 ORDER BY created_at DESC LIMIT 4";
        if($stmt = $this->db->prepare($sql)){
            if($stmt->execute()){
                return $stmt->fetchAll();
            }
        }
        return false;
    }
}