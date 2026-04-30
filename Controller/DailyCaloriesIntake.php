<?php

namespace Controller;
use Model\Manager;
use View\ViewDailyCaloriesIntake;
use Model\ModelDailyCaloriesIntake;
use Controller\TDEE;
class DailyCaloriesIntake extends Controller
{

    public static function Exec()
    {
        $man = Manager::Instance();
        $res = $man->ExecuteOP(new ModelDailyCaloriesIntake($_SESSION["id"]));
        $view = new ViewDailyCaloriesIntake($res, TDEE::Exec());
        echo $view->Show();

    }
}