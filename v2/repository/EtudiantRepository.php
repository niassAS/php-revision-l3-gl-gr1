<?php

namespace App\Repository;

use App\Model\Etudiant;
interface EtudiantRepository {
    public function save(Etudiant $e): Etudiant;
    public function findAll(): array;
    public function find(int $id): ?Etudiant;
    public function update(Etudiant $e): Etudiant;
    public function delete(int $id): void;

}