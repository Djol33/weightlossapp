<?php

namespace Model;

class ModelDeleteDiet extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id=$id;
    }
    public function Execute()
    {
        $sql = "UPDATE diet SET is_active = 0 WHERE id = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1,$this->id);
            if($stmt->execute()){
                return true;
            }
        }
        return false;
    }

}