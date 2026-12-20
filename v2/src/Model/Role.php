<?php

declare(strict_types=1);

namespace App\Model;

class Role{
    public function __construct(
        public readonly ?int $id,
        public readonly string $libelle,
        public readonly bool $statut
    ) {
    }
}