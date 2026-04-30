<?php

namespace Model;

class ModelRecepieGet extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id = $id;
    }
    public function Execute()
    {
        $sql = "SELECT *, r.id as rec_id, rn.id as rnid FROM recept r left JOIN recept_namirnice rn ON rn.id_recept=r.id INNER JOIN food f ON rn.id_namirnice = f.id WHERE r.id=? AND r.is_active=1";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id);

            if($stmt->execute()) {
                $a = ($stmt->fetchAll());

                return $a;
            }
        }
        return false;
    }
}