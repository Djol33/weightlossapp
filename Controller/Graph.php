<?php

namespace Controller;

use Controller\Diet;
use Model\Manager;
use Model\ModelDailyCaloriesIntake;
class Graph extends Controller
{
    public static function Exec()
    {
        $diet = new Diet();
        $diet = $diet->ShowData();
        $man = Manager::Instance();
        $takenCalories =$man->ExecuteOP(new ModelDailyCaloriesIntake($_SESSION["id"]));

        header("Content-Type: application/json");
        echo json_encode((["maxNutrition" => $diet, "takenToday" => $takenCalories] ));

    }

}