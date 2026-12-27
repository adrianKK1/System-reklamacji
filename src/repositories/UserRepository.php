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
            'SELECT id, name, role, password_hash, is_blocked FROM users WHERE role = :role'
        );
        $statement->execute(['role' => $role]);
        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToUser($row);
    }

    /**
     * Lista kont dla API administratora — bez password_hash. PDO pgsql zwraca natywne int i bool.
     *
     * @return list<array{id: int, name: string, role: string, isBlocked: bool}>
     */
    public function findAllForAdmin(): array
    {
        return $this->database->query(
            'SELECT id, name, role, is_blocked AS "isBlocked" FROM users ORDER BY id'
        )->fetchAll();
    }

    /** false = konto nie istnieje */
    public function setBlocked(int $id, bool $isBlocked): bool
    {
        $statement = $this->database->prepare('UPDATE users SET is_blocked = :is_blocked WHERE id = :id');
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        // execute([...]) wysłałoby false jako pusty string, a to nie jest BOOLEAN w PostgreSQL
        $statement->bindValue('is_blocked', $isBlocked, PDO::PARAM_BOOL);
        $statement->execute();

        return $statement->rowCount() === 1;
    }

    /** false = konto nie istnieje */
    public function delete(int $id): bool
    {
        $statement = $this->database->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() === 1;
    }

    /** @param array<string, mixed> $row */
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['role'],
            (string) $row['password_hash'],
            (bool) $row['is_blocked'],
        );
    }
}
