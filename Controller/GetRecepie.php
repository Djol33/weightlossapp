<?php

namespace Controller;
use Model\Manager;
use Model\ModelRecepieGet;
use View\ViewGetRecepie;
class GetRecepie extends Controller
{
    public static function Exec()
    {
        if(isset($_GET["id"])){
            $man = Manager::Instance();
            $data = ($man->ExecuteOP(new ModelRecepieGet($_GET["id"])));

            $view = new ViewGetRecepie($data);
            echo $view->Show();
        }

    }

}