<?php

namespace Model;

class ModelStopDiet extends Operation
{
    private $id_user;
    public function __construct($id_user)
    {
        parent::__construct();

        $this->id_user = $id_user;
    }

    public function Execute()
    {
        $sql = "DELETE FROM user_diet WHERE id_user = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_user);

            return $stmt->execute();
        }
        return false;
    }
}