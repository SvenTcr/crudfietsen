<?php
// Auteur: Sven Boender
// Functie: eigen gemaakte functies

// Initialisatie

function connectDb(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "fietsenmaker";

    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}


function getData($table){
    // connect database
    $conn=connectDb();

    // SQL querie opstellen
    $sql = "SELECT * FROM $table";

    // SQL querie naar server sturen
    $result = mysqli_query($conn, $sql);

    // haal alle rijen op
    $rows = [];
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }

    return $rows;

}

function getAllFietsen() {
    $conn = connectDb();
    $sql = "SELECT * FROM fietsen";
    $result = mysqli_query($conn, $sql);
    $fietsen = [];
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $fietsen[] = $row;
        }
    }
    return $fietsen;
}

// voeg een fiets toe
function addFiets($merk, $type, $prijs) {
    $conn = connectDb();
    $stmt = mysqli_prepare($conn, "INSERT INTO fietsen (merk, type, prijs) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssd", $merk, $type, $prijs);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

// verwijder een fiets
function deleteFiets($id) {
    $conn = connectDb();
    $stmt = mysqli_prepare($conn, "DELETE FROM fietsen WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

// wijzig een fiets
function updateFiets($id, $merk, $type, $prijs) {
    $conn = connectDb();
    $stmt = mysqli_prepare($conn, "UPDATE fietsen SET merk=?, type=?, prijs=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssdi", $merk, $type, $prijs, $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

// haal fiets op via ID
function getFietsById($id) {
    $conn = connectDb();
    $stmt = mysqli_prepare($conn, "SELECT * FROM fietsen WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

?>