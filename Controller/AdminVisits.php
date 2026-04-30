<?php

namespace Controller;

class AdminVisits extends Controller
{
    public static function Exec()
    {
        $rute = [];
        $sumaposeta = 0;
        $logFile = file('Logger/Logs.txt');

        foreach ($logFile as $line) {

            $col = explode(' ', $line);

            if (isset($col[0], $col[3]) && $col[3] !== 'last') {
                $timestamp = ($col[0]);  
                $juce = strtotime('-24 hours', time());
                if ($timestamp >= $juce && $timestamp <= time()) {
                    $route = $col[3];
                    if (!isset($rute[$route])) {
                        $rute[$route] = 1;
                    } else {
                        $rute[$route]++;
                    }
                    $sumaposeta++;
                }
            }
        }
       $html= " ";


        foreach ($rute as $route => $visits) {
            $html.= "<p>Ruta: $route, br. poseta u 24h: ".round(($visits/$sumaposeta) *100, 2) . "%</p><br/>";
        }
        return $html;
    }
}