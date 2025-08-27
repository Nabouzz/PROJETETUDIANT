<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Étudiants</title>
  <link rel="stylesheet" href="styleindex.css">
</head>
<body>

  <header>
    <h1>📘 Gestion des Étudiants</h1>
  </header>

  <div class="container">
    <h2>Liste des Étudiants</h2>
    <a href="ajouter.php" class="btn btn-add">➕ Ajouter un étudiant</a>
    
    <br><br>

    <table>
      <thead>
        <tr>
          <th>Matricule</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Spécialité</th>
          <th>Moyenne</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        require_once "connexion.php";
        $result = $conn->query("SELECT * FROM etudiants");

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['matricule']}</td>
                    <td>{$row['nom']}</td>
                    <td>{$row['prenom']}</td>
                    <td>{$row['specialite']}</td>
                    <td>{$row['moyenne']}</td>
                    <td class='actions'>
                      <a class='btn btn-edit' href='modifier.php?id={$row['id']}'>✏ Modifier</a>
                      <a class='btn btn-delete' href='supprimer.php?id={$row['id']}' onclick=\"return confirm('Voulez-vous vraiment supprimer ?');\">🗑 Supprimer</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Aucun étudiant trouvé.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
