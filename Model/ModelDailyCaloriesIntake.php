<?php

namespace Model;

class ModelDailyCaloriesIntake extends Operation
{

    private $id_user;
    public function __construct($id_user)
    {
        parent::__construct();
        $this->id_user = $id_user;
    }

    public function Execute()
    {
        $sql = "SELECT m.id, m.id_food, f.naziv, m.weight, f.protein, f.fats, f.carbs FROM meal m INNER JOIN food f ON f.id = m.id_food WHERE DATE_FORMAT(m.created_at, '%Y-%m-%d') = DATE_FORMAT(NOW(), '%Y-%m-%d') AND m.id_user = ?";
        if($stmt=$this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_user);
            if($stmt->execute()) return $stmt->fetchAll();
        }
        return false;

    }
}