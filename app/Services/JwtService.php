<?php

namespace App\Services;

use App\Models\User;
use RuntimeException;

class JwtService
{
    private const ALGO = 'HS256';
    private const TTL_SECONDS = 3600;

    /**
     * Membuat JWT (Header.Payload.Signature) untuk user yang terautentikasi.
     */
    public function generateToken(User $user): string
    {
        $now = time();

        $header = [
            'alg' => self::ALGO,
            'typ' => 'JWT',
        ];

        $payload = [
            'sub' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'iat' => $now,
            'exp' => $now + self::TTL_SECONDS,
        ];

        $encodedHeader = $this->base64UrlEncode((string) json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode((string) json_encode($payload, JSON_THROW_ON_ERROR));

        $signingInput = $encodedHeader . '.' . $encodedPayload;
        $signature = hash_hmac('sha256', $signingInput, $this->secret(), true);

        return $signingInput . '.' . $this->base64UrlEncode($signature);
    }

    /**
     * Memverifikasi signature dan masa berlaku JWT lalu mengembalikan payload.
     *
     * @return array<string, mixed>
     */
    public function decodeToken(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new RuntimeException('Malformed JWT.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $header = json_decode($this->base64UrlDecode($encodedHeader), true);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);

        if (!is_array($header) || !is_array($payload) || ($header['alg'] ?? null) !== self::ALGO) {
            throw new RuntimeException('Invalid JWT header or payload.');
        }

        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $this->secret(), true)
        );

        if (!hash_equals($expectedSignature, $encodedSignature)) {
            throw new RuntimeException('Invalid JWT signature.');
        }

        if (!isset($payload['exp']) || time() >= (int) $payload['exp']) {
            throw new RuntimeException('JWT has expired.');
        }

        return $payload;
    }

    public function getTtl(): int
    {
        return self::TTL_SECONDS;
    }

    private function secret(): string
    {
        return (string) (config('app.key') ?: 'tapeat-jwt-secret');
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder > 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($data, '-_', '+/'), true);
        if ($decoded === false) {
            throw new RuntimeException('Invalid base64url encoding.');
        }

        return $decoded;
    }
}
