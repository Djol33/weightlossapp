<?php

namespace Model;

class ModelAddImage extends Operation
{

    private $user_id;
    private $location;

    public function __construct($user_id,$location)
    {
        parent::__construct();
        $this->user_id = $user_id;
        $this->location = $location;
    }
    public function Execute()
    {
        $sql = "INSERT INTO galery_user (id_user, location) VALUES(?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->user_id);
            $stmt->bindParam(2, $this->location);
            if($stmt->execute())
                return true;
        }
        return false;
    }
}