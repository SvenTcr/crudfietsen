<?php
    // functie: update fiets
    // auteur: Sven Boender

    require_once('functions.php');

    // test of er op wijzig-knop is gedrukt 
    if(isset($_POST['btn_wzg'])){

        // test of update gelukt is
        if(updateFiets($_POST['id'], $_POST['merk'], $_POST['type'], $_POST['prijs']) == true){
            echo "<script>alert('Fiets gewijzigd')</script>";
        } else {
            echo '<script>alert("Fiets niet gewijzigd")</script>';
        }
    }

    // test id meegegeven in de URL
    if(isset($_GET['id'])){  
        // haal alle info van betreffende id
        $id = $_GET['id'];
        $row = getFietsById($id);
      } else {
          echo "Geen id opgegeven<br>";
          exit;
      }
  ?> 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Wijzig Fiets</title>
</head>
<body>
  <h2>Wijzig Fiets</h2>
  <form method="post">
    
    <input type="hidden" id="merk" name="id" required value="<?php echo $row['id']; ?>"><br>
    <label for="merk">Merk:</label>
    <input type="text" id="merk" name="merk" required value="<?php echo $row['merk']; ?>"><br>

    <label for="type">Type:</label>
    <input type="text" id="type" name="type" required value="<?php echo $row['type']; ?>"><br>

    <label for="prijs">Prijs:</label>
    <input type="number" id="prijs" name="prijs" required value="<?php echo $row['prijs']; ?>"><br>

    <button type="submit" name="btn_wzg">Wijzig</button>
  </form>
  <br><br>
  <a href='index.php'>Home</a>
</body>
</html>

