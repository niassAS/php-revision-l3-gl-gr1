<?php
require 'db.php';
$stmt = $pdo->prepare(
    'SELECT * FROM etudiants WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$e = $stmt->fetch();
if (!$e) {
    http_response_code(404);
    exit('Étudiant introuvable');
}
?>

<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?= $e['id'] ?>">
    <input name="nom" value="<?= htmlspecialchars($e['nom']) ?>">
    <input name="prenom" value="<?= htmlspecialchars($e['prenom']) ?>">
    <input type="email" name="email" value="<?= htmlspecialchars($e['email']) ?>">
    <select name="niveau">
        <?php $niveaux = ['L1', 'L2', 'L3']; ?>
        <?php foreach ($niveaux as $n): ?>
            <option <?= $n === $e['niveau'] ? 'selected' : '' ?>>
                <?= $n ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button>Mettre à jour</button>
</form>

<form method="post" action="update.php">
    <input type="hidden" name="idR" value="<?= $e['idR'] ?>">
    <input name="libelle" value="<?= htmlspecialchars($e['libelle']) ?>">
    <input name="status" value="<?= htmlspecialchars($e['status']) ?>">
    <button>Mettre à jour</button>
</form>
