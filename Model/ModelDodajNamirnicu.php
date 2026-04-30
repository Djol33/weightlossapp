<?php

namespace Model;

class ModelDodajNamirnicu extends Operation
{

    private $naziv;
    private $protein;
    private $carbs;
    private $fats;
    private $kcal;
    public function __construct($naziv,$protein, $carbs, $fats)
    {
        parent::__construct();
        $this->protein=$protein;
        $this->naziv=$naziv;
        $this->carbs=$carbs;
        $this->fats=$fats;
        $this->kcal = $protein*4 + $fats*9 +$carbs*4;

    }
    public function Execute()
    {
        $sql = "INSERT INTO food (  naziv, protein, carbs, fats,  kcal) VALUES ( ?,?,?,?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->naziv);
            $stmt->bindParam(2, $this->protein);
            $stmt->bindParam(3, $this->carbs);
            $stmt->bindParam(4, $this->fats);
            $stmt->bindParam(5, $this->kcal);
            if($stmt->execute()) return true;
        }
        return false;
    }

}