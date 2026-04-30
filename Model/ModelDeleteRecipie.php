<?php

namespace Model;

class ModelDeleteRecipie extends Operation
{
   private $id_recept;

    public function __construct($id_recept)
    {
        parent::__construct();
        $this->id_recept = $id_recept;
    }
    public function Execute()
    {
        $sql = "UPDATE recept set is_active = 0 where id = ?";
        $stmt=$this->db->prepare($sql);
        $stmt->bindParam(1, $this->id_recept);
        return $stmt->execute();

    }
}