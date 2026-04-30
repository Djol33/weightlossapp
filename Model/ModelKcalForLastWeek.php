<?php

namespace Model;

class ModelKcalForLastWeek extends Operation
{

    private $user_id;
    public function __construct($user_id)
    {
        parent::__construct();
        $this->user_id=$user_id;

    }
    public function Execute()
    {
        try{
            $sql = "SELECT 
            DATE(m.created_at) as dan, 
            SUM((m.weight / 100) * f.protein * 4 + 
                (m.weight / 100) * f.carbs * 4 + 
                (m.weight / 100) * f.fats * 9) as kalorije 
        FROM 
            meal m 
        INNER JOIN 
            food f ON f.id = m.id_food 
        WHERE 
            DATE(m.created_at) < CURDATE() + INTERVAL 1 DAY 
            AND DATE(m.created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
            AND m.id_user = :param 
        GROUP BY 
            DATE(m.created_at)";

            if($stmt= $this->db->prepare($sql)){

                $stmt->bindParam(":param", $this->user_id);
                if($stmt->execute()){
                    return $stmt->fetchAll();
                }

            }
            return false;
        }catch (\PDOException $e){
            echo $e->getMessage();
        }

    }
}