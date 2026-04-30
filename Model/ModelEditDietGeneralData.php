<?php

namespace Model;

class ModelEditDietGeneralData extends Operation
{
    private $title;
    private $protein;
    private $fat;
    private $carb;
    private $description;
    private $id;

    public function __construct($title, $protein, $fat, $carb, $description, $id) {
        parent::__construct();
        $this->title = $title;
        $this->protein = $protein;
        $this->fat = $fat;
        $this->carb = $carb;
        $this->description = $description;
        $this->id  =$id;
    }
    public function Execute()
    {
        $sql = "UPDATE diet SET title = ?, protein =? , fat = ?, carb=? , description = ? WHERE id = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->title);
            $stmt->bindParam(2, $this->protein);
            $stmt->bindParam(3, $this->fat);
            $stmt->bindParam(4, $this->carb);
            $stmt->bindParam(5, $this->description);
            $stmt->bindParam(6, $this->id);
            if($stmt->execute()){
                return true;
            }
        }
        return false;

    }
}