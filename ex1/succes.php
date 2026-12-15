<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Succès</title>
</head>
<body>
    <h1>Succès</h1>
    <p><strong>Félicitations</strong>
    
    <?php
    include_once 'index.php';
    echo htmlspecialchars($donnees['nom_complet']); ?>
    , votre formulaire a été soumis avec succès.</p>
</body>
</html>