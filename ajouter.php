<?php
require_once "connexion.php";

if (isset($_POST['ajouter'])) {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $specialite = $_POST['specialite'];

    $note1 = floatval($_POST['note1']);
    $note2 = floatval($_POST['note2']);

    $moyenne = ($note1 + $note2) / 2;

    $sql = "INSERT INTO etudiants (matricule, nom, prenom, specialite, moyenne) 
            VALUES ('$matricule', '$nom', '$prenom', '$specialite', '$moyenne')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div class="container">
        <h2>➕ Ajouter un étudiant</h2>
        <form method="POST" oninput="moyenne.value = ((+note1.value + +note2.value)/2).toFixed(2)">
            <label>Matricule :</label>
            <input type="text" name="matricule" required>

            <label>Nom :</label>
            <input type="text" name="nom" required>

            <label>Prénom :</label>
            <input type="text" name="prenom" required>

            <label>Spécialité :</label>
            <input type="text" name="specialite" required>

            <label>Note 1 :</label>
            <input type="number" step="0.01" name="note1" required>

            <label>Note 2 :</label>
            <input type="number" step="0.01" name="note2" required>

            <div class="moyenne-preview">
                Moyenne calculée : <output name="moyenne">0</output>
            </div>

            <button type="submit" name="ajouter">✅ Ajouter</button>
        </form>
        <a class="retour" href="index.php">⬅ Retour à la liste</a>
    </div>
</body>
</html>
