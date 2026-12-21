<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use PDO;

/**
 * Cały SQL dotyczący kont (tabela users). Wiersz z FETCH_ASSOC mapujemy ręcznie na obiekt User —
 * FETCH_CLASS ominąłby konstruktor, a w nim User sprawdza poprawność roli.
 */
final class UserRepository implements UserRepositoryInterface
{
    public function __construct(private PDO $database)
    {
    }

    public function findByRole(string $role): ?User
    {
        $statement = $this->database->prepare(
            'SELECT id, name, role, password_hash FROM users WHERE role = :role'
        );
        $statement->execute(['role' => $role]);
        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToUser($row);
    }

    /** @param array<string, mixed> $row */
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['role'],
            (string) $row['password_hash'],
        );
    }
}
