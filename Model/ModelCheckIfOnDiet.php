<?php

namespace Model;

class ModelCheckIfOnDiet extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id=$id;
    }
    public function Execute()
    {
        $sql = "SELECT * FROM user_diet ud INNER JOIN diet d ON d.id = ud.id_diet WHERE id_user = ? ORDER BY created_at LIMIT 1";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id);
            if($stmt->execute()){
                return $stmt->fetch();
            }
        }
        return false;

    }
}