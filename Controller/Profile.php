<?php

namespace Controller;
use Model\Manager;
use Model\ModelWeightChanges;
use Model\ModelUserProfile;
use View\ViewUserProfile;
use Controller\WeeklyCalorie;
use Controller\ShowLastImages;
class Profile extends Controller
{

    public static function Exec()
    {
        $man = Manager::Instance();
        $userProfile = $man->ExecuteOP(new ModelUserProfile($_SESSION["id"]));
        $userWeightChanges = $man->ExecuteOP(new ModelWeightChanges($_SESSION['id']));
        $view = new ViewUserProfile($userProfile, $userWeightChanges, WeeklyCalorie::Exec(), ShowLastImages::Exec());
        echo $view->Show();
    }
}