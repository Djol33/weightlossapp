<?php

namespace Model;

class ModelDeleteMeal extends Operation
{
    private $id_meal;
    private $id_user;
    public function __construct($id_meal, $id_user)
    {
        parent::__construct();
        $this->id_meal = $id_meal;
        $this->id_user = $id_user;
    }
    public function Execute()
    {
        $sql = "DELETE FROM meal where id=? AND id_user = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_meal);
            $stmt->bindParam(2, $this->id_user);
            return $stmt->execute();
        }
        return false;
    }

}