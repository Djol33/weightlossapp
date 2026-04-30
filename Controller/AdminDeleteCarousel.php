<?php

namespace Controller;
use Model\Manager;
use Model\ModelCarouselDelete;
class AdminDeleteCarousel extends Controller
{

    public static function Exec()
    {
        if(isset($_POST["id"])){
            $ID = htmlspecialchars($_POST["id"]);
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelCarouselDelete($ID))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }else{
                header("Location: admin");
            }
        }
    }

}