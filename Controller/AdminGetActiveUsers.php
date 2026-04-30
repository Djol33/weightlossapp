<?php

namespace Controller;
use Model\Manager;
use Model\ModelGetAllActiveUsers;
use View\ViewActiveUsersList;
class AdminGetActiveUsers extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        $res = $man->ExecuteOP(new ModelGetAllActiveUsers());

        $view = new ViewActiveUsersList($res);
        echo $view->Show();
    }

}