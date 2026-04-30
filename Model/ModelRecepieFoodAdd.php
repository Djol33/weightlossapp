<?php

namespace Model;

class ModelRecepieFoodAdd extends Operation
{
    private $name_food;
    private $weight;
    private $id_recepie;
    public function __construct($name_food, $weight, $id_recepie)
    {
        parent::__construct();
        $this->id_recepie = $id_recepie;
        $this->weight=$weight;
        $this->name_food=$name_food;

    }
    public function Execute()
    {
        $sql = "INSERT into recept_namirnice (id_recept, id_namirnice, grami) VALUES (?,?,?)";
        $id_food_sql = "SELECT id FROM food WHERE naziv = ?";

        if($stmt = $this->db->prepare($id_food_sql)){
            $stmt->bindParam(1, $this->name_food);
            if($stmt->execute()){
                $id = $stmt->fetch();

                if($stmt2 = $this->db->prepare($sql)){
                    $stmt2->bindParam(1, $this->id_recepie) ;
                    $stmt2->bindParam(2, $id["id"]) ;
                    $stmt2->bindParam(3, $this->weight) ;

                    if($stmt2->execute()){
                        return true;
                    }
                }else throw new \Exception();

            }else throw new \Exception();
        }else throw new \Exception();
        return false;

    }

}