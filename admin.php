<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>
    <h1>Bienvenue, <?php echo $_SESSION['admin']; ?></h1>
    <a href="logout.php">Déconnexion</a>
    
    <h2>Réservations</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Date</th>
            <th>Détails</th>
            <th>Numéro de Téléphone</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM reservation";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['date']}</td>
                    <td>{$row['details']}</td>
                    <td>{$row['numero_de_telephone']}</td>
                    <td>
                        <a href='edit_reservation.php?id={$row['id']}'>Modifier</a> | 
                        <a href='delete_reservation.php?id={$row['id']}'>Supprimer</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

    <h2>Utilisateurs</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM users";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['message']}</td>
                    <td>
                        <a href='edit_user.php?id={$row['id']}'>Modifier</a> | 
                        <a href='delete_user.php?id={$row['id']}'>Supprimer</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
