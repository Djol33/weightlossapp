<?php

namespace Controller;
use Model\Manager;
use Model\ModelFoodList;
class FoodList extends Controller
{
    public static function Exec()
    {
        if(isset($_GET["food_name"])){
            $food_name = htmlspecialchars($_GET["food_name"]);
            $man = Manager::Instance();
            if($res = $man->ExecuteOP(new ModelFoodList($food_name))){
                echo json_encode( $res);
                die();
            }

        }
        http_response_code(404);

    }

}