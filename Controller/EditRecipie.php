<?php

namespace Controller;
use Model\Manager;
use Model\ModelRecepieGet;
use View\ViewEditRecipie;
use Model\ModelCheckRecepieOwnership;
class EditRecipie extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        if(isset($_GET["id"])){
            if(($res = $man->ExecuteOP(new ModelRecepieGet($_GET["id"]))) && ($_SESSION["rolename"]==2 || $man->ExecuteOP(new ModelCheckRecepieOwnership($_SESSION["id"], $_GET["id"])))){
                $view = new ViewEditRecipie($res);
                echo $view->Show();
            }else{
                header("Location: /");
            }



        }

    }

}