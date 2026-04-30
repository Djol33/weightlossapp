<?php

namespace Model;

class ModelDietData extends Operation
{
    private $id;
    public function __construct($id)
    {
        parent::__construct();
        $this->id = $id;
    }
    public function Execute()
    {
        $data = [];
        $sql = "SELECT * FROM diet where id = ? AND is_active=1";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id);
            if($stmt->execute() && $stmt->rowCount()==1){
                $data["general_data"] = $stmt->fetch();
                $sql = "SELECT id, id_diet, text FROM diet_pros WHERE id_diet=?";
                if($stmt= $this->db->prepare($sql)) {
                    $stmt->bindParam(1, $this->id);
                    $stmt->execute();
                    $data["pro"] = $stmt->fetchAll();
                }
                $sql = "SELECT id, id_diet, text FROM diet_cons WHERE id_diet=?";
                if($stmt= $this->db->prepare($sql)) {
                    $stmt->bindParam(1, $this->id);
                    $stmt->execute();
                    $data["cons"] = $stmt->fetchAll();
                }
                $sql = "SELECT id, id_diet, text FROM diet_advice WHERE id_diet=?";
                if($stmt= $this->db->prepare($sql)) {
                    $stmt->bindParam(1, $this->id);
                    $stmt->execute();
                    $data["advice"] = $stmt->fetchAll();
                }
                return $data;

            }
        }
        return false;
    }

}