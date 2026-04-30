<?php

namespace Model;

class ModelGeneralDataDiet extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id = $id;
    }
    public function Execute()
    {

        $sql = "SELECT * FROM diet where id = ? AND is_active=1";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id);
            if($stmt->execute()) return $stmt->fetch();
        }
        return false;

    }

}