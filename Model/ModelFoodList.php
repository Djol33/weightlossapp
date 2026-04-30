<?php

namespace Model;

class ModelFoodList extends Operation
{

    private $text;
    public function __construct($text)
    {
        parent::__construct();
        $this->text = $text;
    }
    public function Execute()
    {
        $text = "%".$this->text."%";
        $sql = "SELECT * FROM food WHERE naziv LIKE ? AND is_active=1";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $text);

            if($stmt->execute() && $stmt->rowCount()){
                return $stmt->fetchAll();
            }

        }
        return false;
    }
}