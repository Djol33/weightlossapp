<?php

namespace Model;

class ModelGetDiet extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id=$id;

    }

    public function Execute()
    {
        $sql = "SELECT * FROM diet d INNER JOIN user_diet ud ON ud.id_diet = d.id WHERE ud.id_user = ? ORDER BY ud.created_at DESC";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id);
            if($stmt->execute()){
                return $stmt->fetch();
            }
        }
        return false;
    }
}