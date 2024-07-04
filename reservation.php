<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nom = htmlspecialchars($_POST['nom']);
    $date = htmlspecialchars($_POST['date']);
    $details = htmlspecialchars($_POST['details']);
    $numero_de_telephone = htmlspecialchars($_POST['numero_de_telephone']);

    // Format des données à écrire dans le fichier texte
    $data = "Nom: $nom\nDate: $date\nDétails: $details\nNuméro de téléphone: $numero_de_telephone\n\n";

    // Chemin vers le fichier texte
    $file_path = 'reservations.txt';

    // Ouvrir le fichier en mode ajout (append)
    $file = fopen($file_path, 'a');
    if ($file) {
        // Écrire les données dans le fichier
        fwrite($file, $data);
        // Fermer le fichier
        fclose($file);
        // Rediriger vers une page de remerciement
        header("Location: thank_you.html");
        exit();
    } else {
        echo "Impossible d'ouvrir le fichier.";
    }
} else {
    echo "Invalid request method.";
}
?>
