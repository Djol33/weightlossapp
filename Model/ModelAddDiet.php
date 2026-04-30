<?php

namespace Model;

class ModelAddDiet extends Operation
{
    private $title;
    private $protein;
    private $fat;
    private $carb;
    private $description;


    public function __construct($title, $protein, $fat, $carb, $description) {
        parent::__construct();
        $this->title = $title;
        $this->protein = $protein;
        $this->fat = $fat;
        $this->carb = $carb;
        $this->description = $description;

    }

    public function Execute() {
        $sql = "INSERT INTO diet (title, protein, fat, carb, description) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bindParam(1, $this->title);
            $stmt->bindParam(2, $this->protein);
            $stmt->bindParam(3, $this->fat);
            $stmt->bindParam(4, $this->carb);
            $stmt->bindParam(5, $this->description);

            if ($stmt->execute()) {
                return true; // Insert successful
            }
        }
        return false; // Prepare statement failed
    }
}