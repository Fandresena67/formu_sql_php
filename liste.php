<?php
include('db_connect.php');


$sql = "SELECT * FROM inscriptions ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des inscrits</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .no-print { margin-bottom: 20px; padding: 10px; cursor: pointer; }
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <h2>Liste des personnes inscrites</h2>
    
    <button onclick="window.print()" class="no-print">Imprimer la liste</button>
    <!-- <a href="" class="no-print">Retour au formulaire</a> -->

    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de Naissance</th>
            <th>Lieu</th>
            <th>Adresse</th>
            <th>Nom du Père</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['date_naissance']}</td>
                    <td>{$row['lieu_naissance']}</td>
                    <td>{$row['adresse']}</td>
                    <td>{$row['nom_pere']}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
<?php mysqli_close($conn); ?>
