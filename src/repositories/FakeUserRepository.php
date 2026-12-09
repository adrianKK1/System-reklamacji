<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;

/**
 * Tymczasowe konta stanowisk (po jednym na profil logowania).
 * Hasła są przechowywane wyłącznie jako hashe z password_hash().
 *
 * Hasła demo do testów (np. w Postmanie):
 *   store  → sklep123
 *   expert → grom123
 *   admin  → admin123
 *
 * TODO: zastąpić repozytorium korzystającym z bazy PostgreSQL.
 */
final class FakeUserRepository implements UserRepositoryInterface
{
    private const USERS = [
        User::ROLE_STORE => [
            'id' => 1,
            'name' => 'Sklep ALP',
            'passwordHash' => '$2y$10$iFcqnMhuufeHU1qghkz.Ze3Db/s/hrp.F7qXaeFtThIJXuEDNZjTC',
        ],
        User::ROLE_EXPERT => [
            'id' => 2,
            'name' => 'Magazyn GROM',
            'passwordHash' => '$2y$10$xS4Cw9V4Dt1MhEqK4MiJA.eMaXx4diQoSr/0lEC/DymI9Oequm.5K',
        ],
        User::ROLE_ADMIN => [
            'id' => 3,
            'name' => 'Administrator',
            'passwordHash' => '$2y$10$WuesCEiu6yiCOLXAFh75/O6AbGo50cioT1q535f45.islKICcxOgK',
        ],
    ];

    public function findByRole(string $role): ?User
    {
        $data = self::USERS[$role] ?? null;

        if ($data === null) {
            return null;
        }

        return new User($data['id'], $data['name'], $role, $data['passwordHash']);
    }
}
