<?php
require_once "Data/flash.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
    <title>Obroci</title>
    <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">
</head>
<body>
    <div id="addMealWrap">   
    <form method = "POST" action = "unos_obroka" id="addMeal">
        <label for="namirnica">Pretrazite namirnicu</label>
        <input type="text" list="lista_hrane" name="namirnica" id="namirnica"/>
        <label for="kolicina">Unesite gramažu</label>
        <input type="number" name="kolicina" id="kolicina"/>
        <input type="submit"/>
        <a id="link" href="broj_kalorija">Pogledajte Unete Obroke</a>
        <datalist id="lista_hrane">

        </datalist>
        <?php
        if(hasFlash("FoodInsert")):



            ?>
            <div id="success">

                <ul>
                    <?php
                    foreach (getFlashData("FoodInsert") as $row){
                        echo "<li>$row</li>";
                    }
                    ?>
                </ul>


            </div>

        <?php
        endif;
        ?>
        <?php
        if(hasFlash("ErrorFoodInsert")):



            ?>
            <div id="success">

                <ul>
                    <?php
                    foreach (getFlashData("ErrorFoodInsert") as $row){
                        echo "<li>$row</li>";
                    }
                    ?>
                </ul>


            </div>

        <?php
        endif;
        ?>
    </form>

    </div>
<script src = "View/public/js/getFoodList.js"></script>
    <script src="View\public\js\header.js" type="application/javascript"></script>
<script src = "View/public/js/addMeal.js"></script>  
</body>
</html>