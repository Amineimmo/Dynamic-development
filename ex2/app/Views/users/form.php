<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'ajout d'utilisateur</title>
</head>
<body>
    <h1>Formulaire d'ajout d'utilisateur</h1>
    <?php 
    $errors = isset($_GET['errors']) ? explode(',', $_GET['errors']) : [];
    if (!empty($errors)): ?>
        <div style="color: red;">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="/users/create" method="POST">
        <label for="num">Numéro:</label><br>
        <input type="text" id="num" name="num" required><br><br>

        <label for="nom">Nom:</label><br>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="prenom">Prénom:</label><br>
        <input type="text" id="prenom" name="prenom" required><br><br>

        <label for=""email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="tel">Téléphone:</label><br>
        <input type="text" id="tel" name="tel" required><br><br>

        <label for="date">Date:</label><br>
        <input type="date" id="date" name="date" required><br><br>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>