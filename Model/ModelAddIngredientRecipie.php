<?php

namespace Model;

class ModelAddIngredientRecipie extends Operation
{
    private $id_rec;
    private $id_food;
    private $weight;
    public function __construct($id_rec, $id_food, $weight)
    {
        parent::__construct();
        $this->id_rec=$id_rec;
        $this->weight=$weight;
        $this->id_food=$id_food;
    }
    public function Execute()
    {
        $sql = "INSERT INTO recept_namirnice (id_recept, id_namirnice, grami)
VALUES(?,?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_rec);
            $stmt->bindParam(2, $this->id_food);
            $stmt->bindParam(3, $this->weight);
            return $stmt->execute();


        }
        return false;
    }
}