<?php

namespace Model;

class ModelCheckRecepieOwnership extends Operation
{
    private $id_user;
    private $id_recipie;

    public function __construct($id_user, $id_recipie)
    {

        parent::__construct();
        $this->id_user = $id_user;
        $this->id_recipie = $id_recipie;
    }
    public function Execute()
    {
        $sql = "SELECT 1 FROM recept WHERE id=? AND id_user = ?";
        if($stmt=$this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_recipie);
            $stmt->bindParam(2, $this->id_user);
            if($stmt->execute() && $stmt->rowCount()==1){
                return true;
            }
        }
        return false;
    }
}