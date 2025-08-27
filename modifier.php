<?php 
require_once "connexion.php"; 
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM etudiants WHERE id=$id");
$etudiant = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier étudiant</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:0;}
    .container {
      width: 40%; margin: 50px auto; padding: 20px;
      background: white; border-radius: 12px; box-shadow:0px 3px 10px rgba(0,0,0,0.1);
    }
    h2 {text-align:center; color:#f39c12;}
    form {display:flex; flex-direction:column; gap:15px;}
    input {
      padding: 10px; border:1px solid #ccc; border-radius:8px; font-size:14px;
    }
    .btn {padding:10px; border:none; border-radius:8px; cursor:pointer;}
    .btn-submit {background:#f39c12; color:white;}
    .btn-back {background:#3498db; color:white; text-align:center; display:block; margin-top:10px; padding:10px;}
  </style>
</head>
<body>
  <div class="container">
    <h2>✏ Modifier l'étudiant SVP et mettre à jour</h2>
    <form method="POST" action="">
      <input type="text" name="matricule" value="<?= $etudiant['matricule'] ?>" required>
      <input type="text" name="nom" value="<?= $etudiant['nom'] ?>" required>
      <input type="text" name="prenom" value="<?= $etudiant['prenom'] ?>" required>
      <input type="text" name="specialite" value="<?= $etudiant['specialite'] ?>" required>
      <input type="number" step="0.01" name="moyenne" value="<?= $etudiant['moyenne'] ?>" required>
      <button class="btn btn-submit" type="submit">Mettre à jour</button>
    </form>
    <a href="index.php" class="btn-back">⬅ Retour</a>
  </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $specialite = $_POST['specialite'];
    $moyenne = $_POST['moyenne'];

    $sql = "UPDATE etudiants SET 
              matricule='$matricule',
              nom='$nom',
              prenom='$prenom',
              specialite='$specialite',
              moyenne='$moyenne'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>
