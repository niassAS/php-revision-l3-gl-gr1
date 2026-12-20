<?php
require 'db.php';
$pdo->prepare('DELETE FROM etudiants WHERE id = ?')->execute([(int) $_POST['id']]);
header('Location: index.php');
exit;
