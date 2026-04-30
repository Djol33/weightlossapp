<?php

namespace Controller;
use Model\Manager;
use Model\ModelAddDiet;
class AddDietPost extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost('title','protein','fat','carb', 'description')){
            extract($_POST);
            $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $protein = htmlspecialchars($protein, ENT_QUOTES, 'UTF-8');
            $fat = htmlspecialchars($fat, ENT_QUOTES, 'UTF-8');
            $carb = htmlspecialchars($carb, ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');

            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelAddDiet($title, $protein,$fat,$carb,$description ))){
                header("Location: dijeta_podaci?id=".$id);
            }else{
                header("Locarion: /");
            }
        }
    }
}