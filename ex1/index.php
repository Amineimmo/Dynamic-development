<?php
session_start();
// coller ici SIMULER_PANNE et sauvegarderUtilisateur()
// Example of what the teacher might provide:
const SIMULER_PANNE = false;

function sauvegarderUtilisateur($donnees, $file) {
    if (SIMULER_PANNE) {
        return false; 
    }
    $existing = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $existing[] = $donnees;
    file_put_contents($file, json_encode($existing, JSON_PRETTY_PRINT)); 
    return true;
}
$file = "data.json";
$donnees = ['nom_complet' => '', 'email' => ''];
$erreurs = [];
$erreurTechnique = false;
$succes = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donnees['nom_complet'] = trim($_POST['username'] ?? '');
    $donnees['email'] = trim($_POST['email'] ?? '');
    if ($donnees['nom_complet'] === '') {
    $erreurs['username'] = 'Le nom complet est obligatoire.';
    } elseif (mb_strlen($donnees['nom_complet']) > 50) {
        $erreurs['username'] = 'Le nom complet ne doit pas dépasser 50 caractères.';
    } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s-]+$/u', $donnees['nom_complet'])) {
        $erreurs['username'] = 'Le nom complet ne doit contenir que des lettres, des espaces et des tirets.';
    }
    if($donnees['email'] === '') {
        $erreurs['email'] = 'L\'email est obligatoire.';
    } elseif(!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'L\'email n\'est pas valide.';
    }
        if ($erreurs === []) {
    if (sauvegarderUtilisateur($donnees, $file) === true) {
        header('Location: succes.php');
        exit;
    } else {
        $erreurTechnique = true;
    }
} else {
        $succes = false;
    }
// TODO 1 : lire et nettoyer chaque champ
// TODO 2 : contrôler chaque champ et remplir $erreurs
// TODO 3 : si aucune erreur, sauvegarder et mettre à jour $succes ou $erreurTechnique
}
?>
<!-- TODO 4 : si $succes → page succès, sinon → bandeau éventuel + formulaire -->






<!--LE CODE HTML-->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>EX1</title>
  </head>
  <body>
    <h1>EX1</h1>    
    <p>Exercice 1 de tp2 Dev web dynamique<br /></p>
    <form action="" method="POST">
      <label for="username">Name:</label>
      <input
        type="text"
        id="username"
        name="username"
        maxlength="50"
        required
        value="<?= htmlspecialchars($donnees['nom_complet']) ?>"
      />
      <?php if (isset($erreurs['username'])): ?>
    <p class="erreur"><?= htmlspecialchars($erreurs['username']) ?></p>
    <?php endif; ?>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($donnees['email']) ?>" />
      <?php if (isset($erreurs['email'])): ?>
    <p class="erreur"><?= htmlspecialchars($erreurs['email']) ?></p>
    <?php endif; ?>
      <button type="submit">Send</button>
    </form>
        <?php if ($succes): ?>
        <p class="succes">Les données ont été sauvegardées avec succès.</p>
    <?php elseif ($erreurTechnique): ?>
        <div class="bandeau-erreur">Une erreur technique est survenue. Veuillez réessayer plus tard.</div>
    <?php endif; ?>
  </body>
</html>

