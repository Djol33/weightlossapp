<?php

namespace Controller;
use Model\Manager;
use Model\ModelGetDiet;

class Diet
{
    private $protein;
    private $carbs;
    private $fats;
    private $maxKcal;

     public function __construct()
     {
         $man = Manager::Instance();
         $res = $man->ExecuteOP(new ModelGetDiet($_SESSION["id"]));
         if( $res && count($res)){

             $this->maxKcal = TDEE::Exec()-400;
             $this->fats = ($this->maxKcal * ($res["fat"] /100 ))/9;
             $this->protein = ($this->maxKcal * ($res["protein"] /100 ))/4;
             $this->carbs = ($this->maxKcal * ($res["carb"] /100 ))/4;

         }

    }


    public function ShowData(){

         return array(
             "maxKcal" => $this->maxKcal,
             "protein"=>$this->protein,
                "carbs"=>$this->carbs,
             "fats"=>$this->fats
         );


    }

}