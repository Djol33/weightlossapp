<?php

namespace Controller;

use Model\Manager;
use Model\ModelStopDiet;

class StopDiet extends Controller
{
    public static function Exec()
    {

            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelStopDiet($_SESSION['id']))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }


    }
}