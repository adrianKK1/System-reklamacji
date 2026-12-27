<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Użytkownik systemu (konto stanowiska).
 * Pola są prywatne — dostęp tylko przez gettery (hermetyzacja).
 */
final class User
{
    // Wartości ról odpowiadają polu "profile" w formularzu logowania.
    public const ROLE_STORE = 'store';
    public const ROLE_EXPERT = 'expert';
    public const ROLE_ADMIN = 'admin';

    private int $id;
    private string $name;
    private string $role;
    private string $passwordHash;
    private bool $isBlocked;

    /**
     * @param string $passwordHash hash utworzony przez password_hash(), nigdy jawne hasło
     */
    public function __construct(int $id, string $name, string $role, string $passwordHash, bool $isBlocked)
    {
        if (!self::isValidRole($role)) {
            throw new \InvalidArgumentException('Nieznana rola: ' . $role);
        }

        $this->id = $id;
        $this->name = $name;
        $this->role = $role;
        $this->passwordHash = $passwordHash;
        $this->isBlocked = $isBlocked;
    }

    /**
     * @return string[] lista wszystkich dozwolonych ról
     */
    public static function roles(): array
    {
        return [self::ROLE_STORE, self::ROLE_EXPERT, self::ROLE_ADMIN];
    }

    public static function isValidRole(string $role): bool
    {
        return in_array($role, self::roles(), true);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function isBlocked(): bool
    {
        return $this->isBlocked;
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Magiczna metoda — echo $user wypisze nazwę użytkownika.
     */
    public function __toString(): string
    {
        return $this->name;
    }
}
