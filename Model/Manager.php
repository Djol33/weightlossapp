<?php

namespace Model;

class Manager
{
    private static $instance;
    public function __construct(){

    }
    public  static function Instance(){
        if(self::$instance == null){
            self::$instance = new Manager();
        }
        return self::$instance;
    }
    public function ExecuteOP(Operation $op){
        try{
            //$op->db->beginTransaction();

            $res = $op->Execute();
            //$op->db->commit();
            return $res;

        }
        catch (\PDOException $e){
            echo $e->getMessage();
            //header("Location: " .$_SERVER["HTTP_REFERER"] );
            //$op->db->rollBack();
            return false;


        }
        catch(\Exception $e){
            echo $e->getMessage();
            //header("Location: " .$_SERVER["HTTP_REFERER"] );
            return false;

        }


    }
}