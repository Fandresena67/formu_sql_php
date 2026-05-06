<?php
$host = "localhost";
$user = "root";
$pass = "fandresena127"; 
$dbname = "INFO";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
