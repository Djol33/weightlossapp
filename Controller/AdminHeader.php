<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminHeader;
use View\ViewAdminHeader;
class AdminHeader extends Controller
{

    public static function Exec()
    {
        $man = Manager::Instance();
        if($res =$man->ExecuteOP(new ModelAdminHeader()) ){
            $view = new ViewAdminHeader($res);
            echo $view->Show();
        }
    }
}