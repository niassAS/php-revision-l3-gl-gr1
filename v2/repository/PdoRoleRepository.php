<?php

namespace App\Repository;

use App\Model\Role;

class PdoRoleRepository implements RoleRepository{
    private function hydrate(array $r): Role {
        return new Role($r['id'], $r['libelle'], $r['statut']);
    }

    public function save(Role $r): Role {
        $stmt = $this->pdo->prepare('INSERT INTO roles(libelle, statut) VALUES (?, ?)');
        $stmt->execute();
        return $r;
    }

    public function findAll(): array {
        $stmt = $this->pdo->prepare('SELECT * FROM roles ORDER BY libelle');
        $stmt->execute();
        $row = $stmt->fetchAll();
        return $this->hydrate($row);
    }

    public function find(int $id): ?Role {
        $stmt = $this->pdo->prepare('SELECT * FROM roles WHERE id = ? ORDER BY libelle');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function update(Role $r): Role {
        $stmt = $this->pdo->prepare('UPDATE roles SET libelle = ?, statut = ?  WHERE id = ?');
        $stmt->execute([
            $r->libelle,
            $r->statut,
            $r->id
        ]);

        return $r;
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM roles WHERE id = ?');
        $stmt->execute([$id]);
    }
}