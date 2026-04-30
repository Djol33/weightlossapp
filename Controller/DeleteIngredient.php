<?php

namespace Controller;
use Model\Manager;
use Model\ModelDeleteIngredient;
use Model\ModelCheckRecepieOwnership;
class DeleteIngredient extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost("ingredient", "id_recept")){
            $man = Manager::Instance();

            if($_SESSION["rolename"]==2 || $man->ExecuteOP(new ModelCheckRecepieOwnership($_SESSION["id"], $_POST["id_recept"])) ){
                if($man->ExecuteOP(new ModelDeleteIngredient($_POST["id_recept"], $_POST["ingredient"]))){
                    header("Location: ".$_SERVER["HTTP_REFERER"]);
                }else{
                    header("Location: /");

                }
            }
        }
    }

}