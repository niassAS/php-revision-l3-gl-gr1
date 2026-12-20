<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'etudiant') {
        $stmt = $pdo->prepare(
                'INSERT INTO etudiants (matricule, nom, prenom, email, niveau, role_id)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
                $_POST['matricule'], $_POST['nom'], $_POST['prenom'],
                $_POST['email'], $_POST['niveau'], $_POST['idR']
        ]);
        header('Location: index.php');
        exit;
    }

    if ($action === 'role') {
        $stmt = $pdo->prepare('INSERT INTO roles (libelle, status) VALUES (?, ?)');
        $stmt->execute([$_POST['libelle'], $_POST['status']]);
        header('Location: create.php');
        exit;
    }
}

//$roles = $pdo->query('SELECT * FROM roles ORDER BY libelle')->fetchAll();
?>

<h1>Nouvel étudiant</h1>
<form method="post">
    <label>Matricule
        <input name="matricule" required maxlength="20">
    </label>
    <label>Nom <input name="nom" required></label>
    <label>Prénom <input name="prenom" required></label>
    <label>Email
        <input type="email" name="email" required>
    </label>
    <label>Niveau
        <select name="niveau">
            <option>Niveau</option>
            <option value="L1">L1</option>
            <option value="L2">L2</option>
            <option value="L3">L3</option>
        </select>
    </label>
    <button>Enregistrer</button>
</form> <br>

<h1>Nouvel role</h1>
<form method="post">
    <input type="hidden" name="action" value="role">
    <label> Libellé </label>
    <input name="libelle" required>
    <label> Statut </label>
    <input name="status" required>
    <button>Enregistrer</button>
</form>


<a href="index.php">Retour à la liste</a>
