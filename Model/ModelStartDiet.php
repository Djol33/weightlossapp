<?php

namespace Model;

class ModelStartDiet extends Operation
{
    private $id_diet;
    private $id_user;
    public function __construct($id_diet, $id_user)
    {
        parent::__construct();
        $this->id_diet = $id_diet;
        $this->id_user = $id_user;
    }

    public function Execute()
    {
        $sql = "INSERT INTO user_diet (id_user, id_diet) VALUES (?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_user);
            $stmt->bindParam(2, $this->id_diet);
            return $stmt->execute();
        }
        return false;
    }
}