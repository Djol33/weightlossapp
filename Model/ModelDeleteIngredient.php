<?php

namespace Model;

class ModelDeleteIngredient extends Operation
{
    private $id_rec;
    private $id_ing;
    public function __construct($id_rec,$id_ing)
    {
        parent::__construct();
        $this->id_rec=$id_rec;
        $this->id_ing = $id_ing;
    }
    public function Execute()
    {
        $sql = "DELETE FROM recept_namirnice WHERE id_recept = ? AND id= ? ";
        $countIng = "SELECT COUNT(*) as count FROM recept r INNER JOIN recept_namirnice rn on r.id = rn.id_recept WHERE rn.id_recept = ?";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_rec);
            $stmt->bindParam(2, $this->id_ing);
            if($a = $stmt->execute()){
                $stmt = $this->db->prepare($countIng);
                $stmt->bindParam(1, $this->id_rec);
                $stmt->execute();
                $res = $stmt->fetch();
                if(($res["count"]) && $a){

                    return true;
                }
                else{
                    $sqlDelte = "UPDATE recept SET is_active = 0 WHERE id = ?";
                    $stmt = $this->db->prepare($sqlDelte);
                    $stmt->bindParam(1, $this->id_rec);
                    $stmt->execute();

                    return false;
                }

            }

        }

        return false;
    }

}