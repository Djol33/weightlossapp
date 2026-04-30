<?php

namespace Controller;
use Model\Manager;
use Model\ModelDeleteRecipie;
use Model\ModelCheckRecepieOwnership;
class DeleteRecipie extends Controller
{

    public static function Exec()
    {
        if(isset($_POST["id_recept"]) && isset($_SESSION["id"])){
            $man = Manager::Instance();
            $id_recept = htmlspecialchars($_POST["id_recept"]);
            if(($_SESSION["rolename"]==2) || $man->ExecuteOP(new ModelCheckRecepieOwnership($_SESSION["id"], $id_recept))){
                $man->ExecuteOP(new ModelDeleteRecipie($id_recept));
                header("Location: /");
            }
        }
    }
}