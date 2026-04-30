<?php

namespace Controller;
use Model\Manager;
use Model\ModelGeneralDataDiet;
use View\ViewEditDiet;
class EditDietData extends Controller
{
    public static function Exec()
    {
        if(isset($_GET["id"])){
            $man = Manager::Instance();
            if($res=$man->ExecuteOP(new ModelGeneralDataDiet($_GET["id"]))){
                $view = new ViewEditDiet($res);
                echo $view->Show();
            }
        }
    }

}