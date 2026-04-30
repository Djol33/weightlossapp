<?php

namespace Model;

class ModelAdminHeader extends Operation
{
    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {

        $sql = "SELECT * FROM header";

        if($stmt = $this->db->prepare($sql)){

                if($stmt->execute()){
                    return $stmt->fetchAll();
                }

        }
        return false;
    }
}