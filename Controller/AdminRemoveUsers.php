<?php

namespace Controller;
use Model\Manager;
use Model\ModelRemoveUser;
class AdminRemoveUsers extends Controller
{

    public static function Exec()
    {
    if(isset($_POST["id"])){
        $man = Manager::Instance();
        if($man->ExecuteOP(new ModelRemoveUser($_POST["id"]))){
            header("Location: ".$_SERVER["HTTP_REFERER"]);
        }

    }
    else{
        echo "err";
    }

    }
}