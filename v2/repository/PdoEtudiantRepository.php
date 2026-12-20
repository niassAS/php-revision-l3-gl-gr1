<?php

namespace App\Repository;

use App\Model\Etudiant;
final class PdoEtudiantRepository implements EtudiantRepository{
    public function __construct( private readonly \PDO $pdo ) {}
    private function hydrate(array $r): Etudiant {
        return new Etudiant($r['id'],
            $r['matricule'], $r['nom'],
            $r['prenom'], $r['email'],
            Niveau::from($r['niveau']));
    }
    public function save(Etudiant $e): Etudiant {
        $stmt = $this->pdo->prepare('INSERT INTO etudiants(matricule, nom, prenom, email, niveau) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute();
//        return $this->hydrate($e);
        return $e;
    }
    public function findAll(): array {
        $stmt = $this->pdo->prepare('SELECT * FROM etudiants ORDER BY nom');
        $stmt->execute();
        $row = $stmt->fetchAll();
        return $this->hydrate($row);
    }
    public function find(int $id): ?Etudiant {
        $stmt = $this->pdo->prepare('SELECT * FROM etudiants WHERE id = ? ORDER BY nom');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }
    public function update(Etudiant $e): Etudiant {
        $stmt = $this->pdo->prepare('UPDATE etudiants SET matricule = ?, nom = ?, prenom = ?, email = ?, niveau = ? WHERE id = ?');
        $stmt->execute([
            $e->matricule,
            $e->nom,
            $e->prenom,
            $e->email,
            $e->niveau->value,
            $e->id
        ]);

        return $e;
    }
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM etudiants WHERE id = ?');
        $stmt->execute([$id]);
    }
}