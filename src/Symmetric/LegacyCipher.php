<?php

declare(strict_types=1);

namespace CryptoScanTest\Symmetric;

final class LegacyCipher
{
    public static function encryptAes128Ecb(string $plaintext, string $key16): string
    {
        $cipher = openssl_encrypt($plaintext, 'AES-128-ECB', $key16, OPENSSL_RAW_DATA);
        return $cipher === false ? '' : base64_encode($cipher);
    }

    public static function encryptDesEbc(string $plaintext, string $key8): string
    {
        $cipher = openssl_encrypt($plaintext, 'DES-ECB', $key8, OPENSSL_RAW_DATA);
        return $cipher === false ? '' : base64_encode($cipher);
    }

    public static function encryptRc4(string $plaintext, string $key): string
    {
        $cipher = openssl_encrypt($plaintext, 'RC4', $key, OPENSSL_RAW_DATA);
        return $cipher === false ? '' : base64_encode($cipher);
    }
}
