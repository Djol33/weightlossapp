<?php

namespace Model;

class ModelCarouselDelete extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id = $id;

    }
    public function Execute()
    {
        $sql = "DELETE FROM main_carousel WHERE id=?";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1,$this->id);
            return $stmt->execute();
        }
        return false;
    }

}