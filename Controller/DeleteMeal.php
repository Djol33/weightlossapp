<?php

namespace Controller;
use Model\Manager;
use Model\ModelDeleteMeal;
class DeleteMeal extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["id"])){
            $id=htmlspecialchars($_POST["id"]);
            $man=Manager::Instance();
            $man->ExecuteOP(new ModelDeleteMeal($id, $_SESSION["id"]));
            header("Location: ".$_SERVER["HTTP_REFERER"]);
        }
    }

}