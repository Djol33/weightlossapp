<?php

namespace Model;

 class ModelWeightChanges extends Operation
{
    private $id;
    public function __construct($id){
        parent::__construct();
        $this->id=$id;
    }
    public   function Execute(){

            $sql = "SELECT * FROM weight WHERE user_id = ?  ";
            if($stmt=$this->db->prepare($sql)){
                $stmt->bindParam(1, $this->id);
                if($stmt->execute()){
                    return $stmt->fetchAll();
                }

            }
            return false;
    }

}