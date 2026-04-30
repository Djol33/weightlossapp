<?php

namespace Controller;
use Model\Manager;
use Model\ModelBanUserList;
use View\ViewBannedUsersList;
class AdminAddUsers extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        if($res = $man->ExecuteOP(new ModelBanUserList())){
            $view = new ViewBannedUsersList($res);
            echo $view->Show();
        }

    }

}