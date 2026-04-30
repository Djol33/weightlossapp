<?php

namespace Controller;
use Model\Manager;
use Model\ModelKcalForLastWeek;

class WeeklyCalorie extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        return ($man->ExecuteOP(new ModelKcalForLastWeek($_SESSION["id"])));
    }

}