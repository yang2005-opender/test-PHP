<?php

declare(strict_types=1);

namespace CryptoScanTest\Hash;

final class WeakHash
{
    public static function digestMd5(string $input): string
    {
        return md5($input);
    }

    public static function digestSha1(string $input): string
    {
        return sha1($input);
    }

    public static function digestSha256(string $input): string
    {
        return hash('sha256', $input);
    }

    public static function digestSha512(string $input): string
    {
        return hash('sha512', $input);
    }
}
