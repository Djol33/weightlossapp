<?php

namespace Model;

class ModelAddUsers extends Operation
{
    private $ids;
    public function __construct($ids)
    {
        parent::__construct();
        if(count($ids)){
            $this->ids=$ids;
        }

    }
    public function Execute()
    {
        foreach($this->ids as $row){
            $sql = "UPDATE users SET is_active = 1 WHERE id =?";
            if($stmt = $this->db->prepare($sql)){
                $stmt->bindParam(1, $row);
                if($stmt->execute()){
                    continue;
                }
                return false;
            }
        }
        return true;

    }

}