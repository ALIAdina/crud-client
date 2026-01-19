<?php
require 'config.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "UPDATE clients SET nom=?, prenom=?, email=?, telephone=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['email'],
        $_POST['telephone'],
        $id
    ]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id=?");
$stmt->execute([$id]);
$client = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier client</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Modifier client</h2>

    <form method="post">
        <input type="text" name="nom" value="<?= $client['nom'] ?>" required>
        <input type="text" name="prenom" value="<?= $client['prenom'] ?>" required>
        <input type="email" name="email" value="<?= $client['email'] ?>">
        <input type="text" name="telephone" value="<?= $client['telephone'] ?>">
        <button type="submit">Modifier</button>
    </form>
</div>

</body>
</html>
