<?php
namespace Src\Helpers;

class JwtHelper
{
    // Encode base64 URL safe
    public static function base64url($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Membuat JWT (header.payload.signature)
    public static function sign(array $payload, string $secret, string $algo = 'HS256')
    {
        $header = ['typ' => 'JWT', 'alg' => $algo];
        $segments = [];

        $segments[] = self::base64url(json_encode($header));
        $segments[] = self::base64url(json_encode($payload));

        $signing_input = implode('.', $segments);
        $signature = hash_hmac('sha256', $signing_input, $secret, true);
        $segments[] = self::base64url($signature);

        return implode('.', $segments);
    }

    // Verifikasi JWT dan decode payload
    public static function verify(string $jwt, string $secret)
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return null;
        }

        [$header64, $payload64, $signature64] = $parts;

        $verifySig = self::base64url(hash_hmac('sha256', "$header64.$payload64", $secret, true));

        // Cek signature
        if (!hash_equals($verifySig, $signature64)) {
            return null;
        }

        // Decode payload
        $payload = json_decode(base64_decode(strtr($payload64, '-_', '+/')), true);

        // Cek expired
        if (isset($payload['exp']) && time() > $payload['exp']) {
            return null;
        }

        return $payload;
    }
}
