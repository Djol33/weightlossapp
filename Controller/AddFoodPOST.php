<?php

namespace Controller;
require_once "GeneralFunctions/checkIsSet.php";
require_once "Data/flash.php";
use Model\Manager;
use Model\ModelAddFood;
class AddFoodPOST extends Controller
{

    public static function Exec()
    {
        if(checkIfSetPost("namirnica","kolicina")){
            extract($_POST);
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelAddFood($namirnica,$_SESSION["id"],$kolicina))){
                setFlash("FoodInsert", "Uspešno zabeleženo");
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }
            else{
                setFlash("ErrorFoodInsert", "Došlo je do greške");
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }

        }
    }
}