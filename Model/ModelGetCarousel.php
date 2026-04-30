<?php

namespace Model;

class ModelGetCarousel extends Operation
{
    public function __construct()
    {
        parent::__construct();
    }
    public function Execute(){
        $sql = "Select id, image_loc, alt, href FROM main_carousel WHERE is_active=1";
        if($stmt = $this->db->prepare($sql)){
            if($stmt->execute()) return $stmt->fetchAll();
        }
        return false;
    }

}