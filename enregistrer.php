<?php
// On importe la connexion
include('db_connect.php');

// On récupère les données du formulaire
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$date_naiss = $_POST['date_naiss'];
$lieu_naiss = $_POST['lieu_naiss'];
$adresse = $_POST['adresse'];
$nom_pere = $_POST['nom_pere'];

// Requête SQL
$sql = "INSERT INTO inscriptions (nom, prenom, date_naissance, lieu_naissance, adresse, nom_pere) 
        VALUES ('$nom', '$prenom', '$date_naiss', '$lieu_naiss', '$adresse', '$nom_pere')";

if (mysqli_query($conn, $sql)) {
    echo "<h1>Succès !</h1>";
    echo "<p>Données enregistrées. <a href='liste.php'>Voir la liste</a></p>";
} else {
    echo "Erreur : " . mysqli_error($conn);
}

mysqli_close($conn);
?>
