<?php

namespace Controller;
use Model\DeleteFoodList;
use Model\Manager;
class DeleteFood extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["id"])){
            $man = Manager::Instance();
            if($man->ExecuteOP(new DeleteFoodList($_POST["id"]))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }

        }
    }
}