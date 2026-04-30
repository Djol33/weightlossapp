<?php

namespace Controller;
use Model\Manager;
use Model\ModelCheckRecepieOwnership;
use Model\ModelUpdateGeneralDataRecipie;

class UpdateGeneralDataRecipie extends Controller
{

    public static function Exec()
    {

        $man = Manager::Instance();
        if(isset($_POST["id_recept"]) && checkIfSetPost("title","description")){
            if($_SESSION["rolename"] == 2 || $man->ExecuteOP(new ModelCheckRecepieOwnership($_SESSION["id"], $_POST["id_recept"]))){
                if($man->ExecuteOP(new ModelUpdateGeneralDataRecipie($_POST["id_recept"], $_POST["title"], $_POST["description"]))) header("Location: ".$_SERVER["HTTP_REFERER"]);
                else{
                    header("Location: /");
                }
            }
        }
    }
}