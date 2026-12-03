<?php

declare(strict_types=1);

namespace CryptoScanTest\Kdf;

final class KeyDerivation
{
    public static function derivePbkdf2(string $password, string $salt, int $iterations = 100000): string
    {
        return hash_pbkdf2('sha256', $password, $salt, $iterations, 32, false);
    }

    public static function hashPasswordArgon2id(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID);
    }
}
