<?php

namespace App\Repository;

use App\Model\Role;

interface RoleRepository {
    public function save(Role $r): Role;
    public function findAll(): array;
    public function find(int $id): ?Role;
    public function update(Role $r): Role;
    public function delete(int $id): void;

}