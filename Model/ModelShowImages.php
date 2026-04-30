<?php

namespace Model;

class ModelShowImages extends Operation
{
    private $user_id;
    public function __construct($user_id)
    {
        parent::__construct();
        $this->user_id=$user_id;

    }
    public function Execute()
    {
        $sql = "SELECT * FROM galery_user WHERE id_user=? ORDER BY id DESC LIMIT 6";
        if($stmt=$this->db->prepare($sql)){
            $stmt->bindParam(1, $this->user_id);
            if($stmt->execute()){
                return $stmt->fetchAll();
            }
        }
        return false;
    }

}