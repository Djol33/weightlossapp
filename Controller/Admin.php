<?php

namespace Controller;
use Controller\AdminVisits;
use View\ViewAdmin;
use Logger\LogLoginSuccess;
class Admin extends Controller
{
    public static function Exec()
    {
        $log = new LogLoginSuccess();
        $res = $log->LogCount();
        $view = new ViewAdmin(AdminVisits::Exec(),$res);


        echo $view->Show();

    }

}