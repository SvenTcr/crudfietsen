<?php
include 'functions.php';

// Verwijder fiets als er een id in URL staat
if(isset($_GET['delete'])) {
    deleteFiets($_GET['delete']);
    header("Location: index.php");
}

// Haal alle fietsen op
$fietsen = getAllFietsen();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>CRUD Fietsen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>CRUD Fietsen</h1>
    <a href="add.php">Fiets toevoegen</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Merk</th>
            <th>Type</th>
            <th>Prijs</th>
            <th>Acties</th>
        </tr>
        <?php foreach($fietsen as $fiets): ?>
            <tr>
                <td><?= $fiets['id'] ?></td>
                <td><?= $fiets['merk'] ?></td>
                <td><?= $fiets['type'] ?></td>
                <td><?= $fiets['prijs'] ?></td>
                <td>
                    <a href="update.php?id=<?= $fiets['id'] ?>">Wijzig</a> |
                    <a href="index.php?delete=<?= $fiets['id'] ?>" onclick="return confirm('Weet je zeker dat je deze fiets wilt verwijderen?')">Verwijder</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>