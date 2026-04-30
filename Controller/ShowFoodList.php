<?php

namespace Controller;

use Model\Manager;
use Model\ModelFoodList;
use View\ViewFoodList;
class ShowFoodList extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        if($res  = $man->ExecuteOP(new ModelFoodList(""))){
            $view = new ViewFoodList($res);
            echo $view->Show();
        }
    }
}