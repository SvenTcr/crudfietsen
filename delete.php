<?php
// auteur: Sven Boender
// functie: verwijder een fiets
include 'functions.php';

// haal fiets uit database
if(isset($_GET['id'])){

    // test of insert gelukt is
    if(deleteFiets($_GET['id']) == true){
        echo '<script>alert("Fietscode: ' . $_GET['id'] . '  verwijderd")</script>';
        echo "<script> location.replace('index.php'); </script>";
    } else {
        echo '<script>alert("Fiets niet verwijderd")</script>';
    }
}
?>

