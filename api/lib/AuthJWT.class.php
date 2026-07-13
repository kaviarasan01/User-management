<?php
class JWTException extends Exception {}

class AuthJWT{
    public static function encode(array $payload, string $secret, string $alg = 'HS256'): string {
        $header = json_encode(['typ' => 'JWT', 'alg' => $alg]);
        
        $segments=[
            AuthJWT::b64url(json_encode($header)),
            AuthJWT::b64url(json_encode($payload)),
        ];
        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, $secret, true);
        $segments[] = AuthJWT::b64url($signature);
        return implode('.', $segments);
        }

    private static function b64url(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $data .= str_repeat('=', $padlen);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function decode(string $token, string $secret): array{
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new JWTException('Invalid token format');
            }
            list($headerB64, $payloadB64, $signatureB64) = $parts;
            $expectedSig = hash_hmac('sha256', "$headerB64.$payloadB64", $secret, true);
            $providedSig = self::base64UrlDecode($signatureB64);

            if (!hash_equals($expectedSig, $providedSig)) {
                throw new JWTException('Invalid signature');
            }

            $payload = json_decode(self::base64UrlDecode($payloadB64), true);
            if (!is_array($payload)) {
                throw new JWTException('Invalid payload');
            }

            if (isset($payload['exp']) && time() >= $payload['exp']) {
                throw new JWTException('Expired token');
            }

            return $payload;
    }

}