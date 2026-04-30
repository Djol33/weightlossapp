<?php

namespace Model;

class ModelUpdateImage extends Operation
{
    private $id_recipe;
    private $loc;
    public function __construct($id_recipe, $loc = NULL)
    {
        parent::__construct();
        $this->loc=$loc;
        $this->id_recipe = $id_recipe;

    }
    public function Execute()
    {
        // TODO: Implement Execute() method.
        $sql = "UPDATE recept SET image = ? WHERE id=?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->loc);
            $stmt->bindParam(2, $this->id_recipe);
            if($stmt->execute()){
                return true;
            }
        }
        return false;
    }

}