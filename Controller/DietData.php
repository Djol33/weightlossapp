<?php

namespace Controller;
use Model\ModelDietData;
use Model\Manager;
use View\ViewDietData;
use Controller\checkIfOnDiet;
class DietData extends Controller
{
    public static function Exec()
    {
        if(isset($_GET['id'])){

            $man = Manager::Instance();
            if($res = $man->ExecuteOP(new ModelDietData($_GET['id']))) {

                $view = new ViewDietData($res, checkIfOnDiet::Exec());
                echo $view->Show();
            }
        }
    }

}