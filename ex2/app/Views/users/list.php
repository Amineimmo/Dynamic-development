<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
</head>
<body>
        
    <h1>Liste des utilisateurs</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $users = UserModel::findAll(); 
            foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user->num) ?></td>
                    <td><?= htmlspecialchars($user->nom) ?></td>
                    <td><?= htmlspecialchars($user->prenom) ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td><?= htmlspecialchars($user->tel) ?></td>
                    <td><?= htmlspecialchars($user->date) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (!empty($flash)): ?>
        <div style="color: green;">
            <?= htmlspecialchars($flash) ?>
        </div>
        <?php endif; ?>
    <a href="/users/create">Ajouter un utilisateur</a>
    
</body>
</html>