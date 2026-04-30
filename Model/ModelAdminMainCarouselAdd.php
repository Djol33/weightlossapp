<?php

namespace Model;

class ModelAdminMainCarouselAdd extends Operation
{
    private $name;
    private $href;
    private $alt;
    public function __construct($name, $href, $alt)
    {
        parent::__construct();
        $this->name=$name;
        $this->href = $href;
        $this->alt=$alt;
    }
    public function Execute()
    {
        $sql = "INSERT INTO main_carousel (image_loc, alt,href) VALUES (?,?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1,$this->name);
            $stmt->bindParam(2, $this->alt);
            $stmt->bindParam(3, $this->href);
            return $stmt->execute();
        }
        return false;
    }

}