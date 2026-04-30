<?php

namespace View;

class ViewActiveUsersList extends View
{
    private $dataView;

    public function __construct($data)
    {
        $this->dataView=$data;

    }
    public function Show()
    {
        $html='
    
        <!DOCTYPE html>
<html lang="en">
<head>
<script src="https://kit.fontawesome.com/104d21a00f.js" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Apartments</title>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
    <script src="View/public/js/header.js" type="application/javascript"></script>
    <script src="https://kit.fontawesome.com/104d21a00f.js" type="application/javascript" crossorigin="anonymous"></script>
            <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">

        </head>
        <body>
        <h1 id="head">Obriši Korisnike </h1>
                <form action="AdminRemoveUsers" method="POST" id="support1">
        <table>
        <thead>
        <tr>
        <th>check</th>
        <th>Ime</ht>
        <th>Preyime</th>
        <th>Email</th>
        </tr>
        </thead>
        <tbody>

    ';
        foreach($this->dataView as $row){
            $html.="
            <tr>
                        <td>"."<input type='checkbox' name='id[]' value='".$row['id']."' "."</td>
            <td>".$row["fname"]."</td>
                        <td>".$row["lname"]."</td>
                                    <td>".$row["email"]."</td>
          
</tr>
            ";
        }
        $html.="</tbody></table><input type='submit'   value='Obriši Korisnike'/></form> ";
        return $html;

    }

}