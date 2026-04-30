<?php

namespace Controller;
use Model\ModelLastRecipes;
use Model\Manager;
class LastRecipes extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        return $man->ExecuteOP(new ModelLastRecipes());
    }
}