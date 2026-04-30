<?php

namespace Model;

class ModelAddRecepie extends Operation
{
    private $naziv;
    private $user_id;
    private $description;
    private $loc;
    public function __construct($naziv, $user_id, $description, $loc)
    {
        parent::__construct();
        $this->naziv = $naziv;
        $this->user_id = $user_id;
        $this->description=$description;
        if($this->loc) $this->loc = $loc;
        else $this->loc='View/public/images/large_image/no_image.jpg';
    }

    public function Execute()
    {
        $sql ="Insert into recept (name, id_user, description, image) VALUES (?,?,?,?)";
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1,$this->naziv);
            $stmt->bindParam(2, $this->user_id);
            $stmt->bindParam(3,$this->description);
            $stmt->bindParam(4,$this->loc);
            if($stmt->execute()) return $this->db->lastInsertId();
        }
        return false;
    }
}