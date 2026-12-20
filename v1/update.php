<?php
require 'db.php';
$stmt = $pdo->prepare('UPDATE etudiants
    SET nom = ?, prenom = ?, email = ?, niveau = ?
    WHERE id = ?'
);
$stmt->execute([
    $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['niveau'], (int) $_POST['id'],
]);
header('Location: index.php');
exit;