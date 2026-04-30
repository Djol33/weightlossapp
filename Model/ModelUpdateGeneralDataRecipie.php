<?php

namespace Model;

class ModelUpdateGeneralDataRecipie extends Operation
{
    private $id;
    private $title;
    private $description;
    public function __construct($id, $title, $description)
    {
        parent::__construct();
        $this->id=$id;
        $this->title=$title;
        $this->description=$description;
    }
    public function Execute()
    {
        $sql = "UPDATE recept SET name = ?, description = ? WHERE id = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->title);
            $stmt->bindParam(2, $this->description);
            $stmt->bindParam(3, $this->id);

            if($stmt->execute()) {
                return true;
            }

        }
        return false;
    }

}