<?php

namespace Controller;
use Model\Manager;
use Model\ModelEditDietGeneralData;
class EditDietPost extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost('title','protein','fat','carb', 'description', "id")){
            extract($_POST);
            $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $protein = htmlspecialchars($protein, ENT_QUOTES, 'UTF-8');
            $fat = htmlspecialchars($fat, ENT_QUOTES, 'UTF-8');
            $carb = htmlspecialchars($carb, ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
            $id = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelEditDietGeneralData($title, $protein,$fat,$carb,$description, $id))){
                header("Location: dijeta_podaci?id=".$id);
            }else{
                header("Locarion: /");
            }
        }
    }

}