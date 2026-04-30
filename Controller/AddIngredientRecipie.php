<?php

namespace Controller;
use Model\Manager;
use Model\ModelRecepieFoodAdd;
use Model\ModelCheckRecepieOwnership;
class AddIngredientRecipie extends Controller
{

    public static function Exec()
    {
        if(checkIfSetPost("naziv", "gram" , "id_recept")){

            extract($_POST);
            $naziv = htmlspecialchars($naziv);
            $gram = htmlspecialchars($gram);
            $id_recept = htmlspecialchars($id_recept);
            $man = Manager::Instance();
            if($_SESSION["rolename"] ==2 || $man->ExecuteOP(new ModelCheckRecepieOwnership($_SESSION["id"], $id_recept))){
                if($man->ExecuteOP(new ModelRecepieFoodAdd( $naziv, $gram,$id_recept))){
                    header("Location: ".$_SERVER["HTTP_REFERER"]);
                }
                else{
                    header("Location: /");
                }
            }


        }

    }
}