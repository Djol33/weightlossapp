<?php

namespace Model;

class DeleteFoodList extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id=$id;
    }
    public function Execute()
    {
        foreach($this->id as $row){
            $sql = "UPDATE food SET is_active = 0 WHERE id = ?";
            if($stmt = $this->db->prepare($sql)){
                $stmt->bindParam(1, $row);
                $stmt->execute();
            }
        }
        return true;
    }

}