<?php

namespace Model;

class ModelHeaderParent extends Operation
{

    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql = "SELECT * from header WHERE parent_id IS NULL";
        if($stmt = $this->db->prepare($sql)){
            if($stmt->execute()){
                $res2 = $stmt->fetchAll();
                return $res2;
            }
        }
        return false;
    }

}