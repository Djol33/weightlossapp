<?php

namespace Model;

class ModelDietAdd extends Operation
{
    private $id_user;
    private $id_diet;
    public function __construct($id, $id_diet)
    {
        parent::__construct();
        $this->id = $id;
        $this->id_diet=$id_diet;
    }
    public function Execute()
    {
        // Set Operation
        $sql = "INSERT INTO user_diet (id_diet, id_user) VALUES (?,?)";
        if($stmt=$this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_diet);
            $stmt->bindParam(2, $this->id_user);
            return $stmt->execute();
        }
        return false;
    }


}