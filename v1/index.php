<?php
    require 'db.php';

    $etudiants = $pdo->query('SELECT * FROM etudiants ORDER BY nom')->fetchAll();
    $roles = $pdo->query('SELECT * FROM roles ORDER BY libelle')->fetchAll();
?>

<a href="create.php">Ajouter</a>

<h1>Étudiants</h1>
<table>
    <?php foreach ($etudiants as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['nom']) ?></td>
            <td><?= htmlspecialchars($e['prenom']) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['niveau']) ?></td>
            <td>
                <a href="edit.php?id=<?= $e['id'] ?>">
                    Modifier
                </a>
            </td>
            <td>
                <form method="post" action="delete.php">
                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                    <button>Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table> <br>

<h1>Rôles</h1>
<table>
    <?php foreach ($roles as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['libelle']) ?></td>
            <td><?= htmlspecialchars($r['status']) ?></td>
            <td>
                <a href="edit.php?idR=<?= $r['idR'] ?>">
                    Modifier
                </a>
            </td>
            <td>
                <form method="post" action="delete.php">
                    <input type="hidden" name="idR" value="<?= $r['idR'] ?>">
                    <button>Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>