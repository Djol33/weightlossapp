<?php

namespace Model;

class ModelDietAddField extends Operation
{
    private $id_dijeta;
    private $type;

    private $text;
    public function __construct($id_dijeta,$type,$text )
    {
        parent::__construct();
        $this->id_dijeta=$id_dijeta;
        $this->type=$type;
        $this->text=$text;

    }
    public function Execute()
    {
        $table = "diet_".$this->type;
        $sql = "INSERT INTO $table (id_diet, text) VALUES (?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->id_dijeta);
            $stmt->bindParam(2, $this->text);
            return $stmt->execute();
        }
        return false;
    }
}