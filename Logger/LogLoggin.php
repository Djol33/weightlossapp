<?php

namespace Logger;

class LogLoggin
{
    private $email;

    public function __construct($email){
        $this->email = $email;


    }
    public function LogWrite(){
        @$file = fopen("Logger/Login.txt", "a");
        $row = (string)time() . " " . $this->email ."\n";
        fwrite($file, $row);
        fclose($file);
        return  $this->block();


    }
    public function block() {
        $file = fopen("Logger/Login.txt", "r");
        $attempts = 0;
        $currentTime = time();
        $timeLimit =  60 * 5;

        if ($file) {
            while (($line = fgets($file)) !== false) {
                list($timestamp, $email) = explode(" ", trim($line));
                if ($email === $this->email && ($currentTime - $timestamp) <= $timeLimit) {
                    $attempts++;
                }
            }
            fclose($file);
        }

        return $attempts >= 3;
    }
}