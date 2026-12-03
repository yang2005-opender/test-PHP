<?php

declare(strict_types=1);

namespace CryptoScanTest\Asymmetric;

use OpenSSLAsymmetricKey;

final class RsaAndEc
{
    public static function generateRsaKey(int $bits = 2048): ?OpenSSLAsymmetricKey
    {
        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
            'private_key_bits' => $bits,
        ]);

        return $key instanceof OpenSSLAsymmetricKey ? $key : null;
    }

    public static function generateEcKey(string $curveName = 'prime256v1'): ?OpenSSLAsymmetricKey
    {
        $key = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => $curveName,
        ]);

        return $key instanceof OpenSSLAsymmetricKey ? $key : null;
    }

    public static function signWithSha256(string $data, OpenSSLAsymmetricKey $privateKey): string
    {
        $signature = '';
        $ok = openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return $ok ? base64_encode($signature) : '';
    }
}
