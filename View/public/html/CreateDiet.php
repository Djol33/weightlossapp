<!DOCTYPE html>
<html lang="en">
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="View/public/css/style.css" type="text/css"/>
    <meta charset="UTF-8"/>
    <link rel="icon" type="image/x-icon" href="View/public/images/index/logomini3.png">




    <title>Dodaj Novu Dijetu</title>
</head>
<body>
<div id="editDiet">

    <h1>Dodaj Novu Dijetu</h1>
    <form id="editDiet" action="addNewDiet" method="POST">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="50" required>
    
        <label for="protein">Protein</label>
        <input type="number" id="protein" name="protein" required>
    
        <label for="fat">Fat</label>
        <input type="number" id="fat" name="fat" required>
    
        <label for="carb">Carbohydrates</label>
        <input type="number" id="carb" name="carb" required>
    
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required></textarea>
    
        <input type="submit" value="Potvrdi"> 
    </form>
</div>



<script src="View/public/js/header.js" type="application/javascript"></script>
</body>
</html>