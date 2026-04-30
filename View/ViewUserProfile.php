<?php

namespace View;

class ViewUserProfile extends View
{
    private $userData;
    private $weight;
    private $weeklyCalorie;
    private $lastImages;
    public function __construct($userData, $weight, $weeklyCalorie, $lastImages)
    {
        $this->userData = $userData;
        $this->weight = $weight;
        $this->weeklyCalorie=$weeklyCalorie;
        $this->lastImages=$lastImages;
        
    }
    public function Show()
    {


        $html='<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - '.$this->userData['fname'].' '.$this->userData["lname"].'</title>
        <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
<script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/d3@7"></script>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

    <style>
        body{
            min-height:100vh;
            display:flex;
            flex-direction: column;
       
            justify-content: space-between;
            
        }
    </style>

</head>

<body><div id="userProfile">
    <h1>Vaš Profil - '.$this->userData['fname'].' '.$this->userData["lname"].'</h1>
    
';
        $html.="<script>let data=".json_encode($this->weight)."</script>";
$html.= "<div id='weight'><div id='current'><h2>Trenutna kilaža
</h2><p>".$this->weight[count($this->weight)-1]["weight"]."kg</p><p id='updateWeight'>Ažurirajte kilažu</p></div><div id='chart'></div> </div>";

$html.="<div id='weeklyCalorie'>";
        $currentDate = new \DateTime();
//$html.="<div id='graphWeekKcal'></div>";

        $dates = [];


        for ($i = 0; $i < 7; $i++) {
            $date = clone $currentDate;
            $date->sub(new \DateInterval('P' . $i . 'D'));
            $dates[] = $date->format('Y-m-d');
        }/*


        $dates = array_reverse($dates);

        $array_asspc = array();
        foreach($dates as $date){
            for($i = 0;$i<count($this->weeklyCalorie);$i++){
                if($this->weeklyCalorie[$i]["dan"] ==$date && $i<=count($this->weeklyCalorie)-1){
                    //$html.= "<div id='col'><div class='dateName'>$date</div><div class='kcal'>".ceil($this->weeklyCalorie[$i]["kalorije"])." kcal</div></div>";
                    $array_asspc[] = ["dan"=>$this->weeklyCalorie[$i]["dan"], "kalorije"=>ceil($this->weeklyCalorie[$i]["kalorije"])];
                    break;
                }else if($i==count($this->weeklyCalorie)-1){
                    //$html.= "<div id='col'><div class='dateName'>$date</div><div class='kcal'>"."0 kcal"."</div></div>";
                    $array_asspc[] = ["dan"=>$this->weeklyCalorie[$i]["dan"], "kalorije"=>ceil(0)];
                    break;
                }



            }

        }

        $html.="<script>let weeklyData = ".json_encode($dates)."</script>";*/
     /*   if($this->lastImages){
            $html.="<div id='images'><h1 id='image_title'>Slike ".'<i id="addImage" class="fa-solid fa-camera fa-lg"></i>'."</h1><div id='image'>";
            foreach ($this->lastImages as $row){
                $html.="<img src='".$row["location"]."'/>";
            }
            $html.="</div></div>";
        }*/


$html.="</div>";



        $html.=' <script src="View\public\js\header.js" type="application/javascript"></script><script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>';









$html.='<script src="View\public\js\weightGraph.js" type="application/javascript"></script><script src="View\public\js\updateWeight.js" type="application/javascript"></script>';









        return $html;
    }

}