<?php

namespace Model;

class ModelAddFood extends Operation
{
    private $id_food;
    private $id_user;
    private $weight;
    public function __construct($id_food,$id_user, $weight)
    {
        parent::__construct();
        $this->id_food = $id_food;
        $this->id_user=$id_user;
        $this->weight = $weight;
    }
    public function Execute()
    {
        $sql = "INSERT INTO meal (id_user, id_food, weight) VALUES(?,?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_user);
            $stmt->bindParam(2, $this->id_food);

            $stmt->bindParam(3, $this->weight);
            if($stmt->execute()){
                return true;
            }


        }
        return false;
    }

}