<?php

namespace Controller;
use Model\Manager;
use Model\ModelAddUsers;
class AdminUserAd extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["id"])){
            $man = Manager::Instance();

            if($man->ExecuteOP(new ModelAddUsers($_POST["id"]))) header("Location: ".$_SERVER["HTTP_REFERER"]);

        }
    }
}