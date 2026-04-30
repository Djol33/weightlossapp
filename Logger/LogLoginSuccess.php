<?php

namespace Logger;

class LogLoginSuccess
{


    public function __construct( ){
    }
    public function LogWrite(){
        @$file = fopen("Logger/LoginSuccess.txt", "a");
        $row = (string)time()   ."\n";
        fwrite($file, $row);
        fclose($file);
        return  true;


    }
    public function LogCount(){
        $fajl = file("Logger/LoginSuccess.txt");
        $currentTime = time();
        $timeLimit =  60*60 *24;
        $allowedTime = $currentTime-$timeLimit;
        $counted= 0;
        $fajl = array_reverse($fajl);
        foreach($fajl as $row){
            if($row>=$allowedTime){
                $counted++;
            }



        }
        return $counted;
    }

}