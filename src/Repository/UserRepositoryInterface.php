<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;

/**
 * Kontrakt dostępu do użytkowników — implementacją może być repozytorium
 * z danymi przykładowymi albo (później) repozytorium PostgreSQL.
 */
interface UserRepositoryInterface
{
    /**
     * Zwraca konto stanowiska dla danej roli lub null, gdy nie istnieje.
     */
    public function findByRole(string $role): ?User;
}
