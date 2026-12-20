<?php

declare(strict_types=1);
namespace App\Model;
final class Etudiant {
    public function __construct(
        public readonly ?int $id,
        public readonly string $matricule,
        public readonly string $nom,
        public readonly string $prenom,
        public readonly string $email,
        public readonly Niveau $niveau,
    ) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Email invalide : $email");
        }
    }
}