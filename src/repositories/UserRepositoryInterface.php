<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;

/**
 * Kontrakt dostępu do użytkowników — implementacja PDO: UserRepository;
 * kontroler zależy od interfejsu, więc w teście można podać inną implementację.
 */
interface UserRepositoryInterface
{
    /**
     * Zwraca konto stanowiska dla danej roli lub null, gdy nie istnieje.
     */
    public function findByRole(string $role): ?User;
}
