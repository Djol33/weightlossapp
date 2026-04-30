<?php

namespace Controller;
use Model\Manager;
use Model\ModelHeader;
class Header extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        if($res = $man->ExecuteOP(new ModelHeader())){
            echo json_encode($res);
            http_response_code(200);
            header('Content-Type: application/json');
        }

    }

}