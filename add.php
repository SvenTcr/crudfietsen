<?php
    // functie: fiets toevoegen
    // auteur: Sven Boender

    require_once('functions.php');

    // test of er op knop is gedrukt 
    if(isset($_POST['btn_add'])){

        // test of insert gelukt is
        if(addFiets($_POST['merk'], $_POST['type'], $_POST['prijs']) == true){
            echo "<script>alert('Fiets toegevoegd')</script>";
            echo "<script> location.replace('index.php'); </script>";
        } else {
            echo '<script>alert("Fiets niet toegevoegd")</script>';
        }
    }
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Voeg Fiets Toe</title>
</head>
<body>
  <h2>Voeg Fiets Toe</h2>
  <form method="post">
    
    <label for="merk">Merk:</label>
    <input type="text" id="merk" name="merk" required><br>

    <label for="type">Type:</label>
    <input type="text" id="type" name="type" required><br>

    <label for="prijs">Prijs:</label>
    <input type="number" id="prijs" name="prijs" required step="0.01"><br>

    <button type="submit" name="btn_add">Toevoegen</button>
  </form>
  <br><br>
  <a href='index.php'>Home</a>
</body>
</html>