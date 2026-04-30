<?php

namespace Controller;
use Model\Manager;
use Model\ModelSetWeight;
class UpdateWeight extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["weight"]) && intval($_POST["weight"])){
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelSetWeight($_SESSION["id"], $_POST["weight"]))){
                http_response_code(200);
                header("Location: ".$_SERVER['HTTP_REFERER']);
            }
            else{
                http_response_code(500);
            }
        }else{
            http_response_code(412);
        }


    }

}