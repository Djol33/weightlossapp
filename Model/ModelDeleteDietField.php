<?php

namespace Model;

class ModelDeleteDietField extends Operation
{

    private $id_diet;
    private $id_field;
    private $id_type_table;
    public function __construct($id_diet,$id_field, $id_type_table)
    {
        parent::__construct();
        $this->id_diet=$id_diet;
        $this->id_field=$id_field;
        $this->id_type_table=$id_type_table;
    }
    public function Execute()
    {
        $id_type_table=$this->id_type_table;
        $sql = "DELETE FROM $id_type_table WHERE id = ? and id_diet = ?";
        if($stmt=$this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_field);
            $stmt->bindParam(2, $this->id_diet);
            echo $stmt->queryString;

            if($stmt->execute()){

                return true;
            }


        }
        return false;
    }
}