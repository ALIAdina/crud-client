<?php
require 'config.php';
$clients = $pdo->query("SELECT * FROM clients")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des clients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center">Liste des clients</h2>

<div style="text-align:center; margin-bottom:20px;">
    <a href="ajouter.html">➕ Ajouter un client</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($clients as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= $c['nom'] ?></td>
        <td><?= $c['prenom'] ?></td>
        <td><?= $c['email'] ?></td>
        <td><?= $c['telephone'] ?></td>
        <td>
            <a href="modifier.php?id=<?= $c['id'] ?>">✏️ Modifier</a>
            <a href="supprimer.php?id=<?= $c['id'] ?>" onclick="return confirm('Supprimer ce client ?')">🗑️ Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
