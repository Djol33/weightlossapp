<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminRemoveHeader;
class AdminRemoveHeader extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["delete"])){
            $man = Manager::Instance();

            if($man->ExecuteOP(new ModelAdminRemoveHeader($_POST["delete"] ))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }else{
                echo "err";
            }
        }else{

            header("Location: ".$_SERVER["HTTP_REFERER"]);
        }
    }

}