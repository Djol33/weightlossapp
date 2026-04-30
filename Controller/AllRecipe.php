<?php

namespace Controller;
use Model\Manager;
use Model\ModelAllRecipe;
class AllRecipe extends Controller
{
    public static function Exec()
    {
        extract($_GET);
        if(isset($keyword) && isset($order_by) && isset($page)){

            $man = Manager::Instance();
            if($res = $man->ExecuteOP(new ModelAllRecipe($keyword, $order_by,$page))){
                http_response_code(200);
                echo json_encode($res);
            }
            else{
                http_response_code(500);
            }
        }


    }
}