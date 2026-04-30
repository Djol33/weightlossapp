<?php

namespace Model;

class ModelSingleRowHeader extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id=$id;
    }
    public function Execute()
    {
        $sql = "SELECT * FROM header WHERE id = ?";

        if($stmt = $this->db->prepare($sql)) {
            $stmt->bindParam(1, $this->id);
            if($stmt->execute()){
                $res = $stmt->fetch();
                return $res;
            }
        }
        return false;
    }



}