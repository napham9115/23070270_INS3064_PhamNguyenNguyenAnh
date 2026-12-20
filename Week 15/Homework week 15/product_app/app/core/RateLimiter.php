<?php

namespace App\Core;

final class RateLimiter
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 900;
    private string $directory;

    public function __construct(?string $directory = null)
    {
        $this->directory = $directory ?? dirname(__DIR__, 2) . '/storage/ratelimit';
        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0700, true);
        }
    }

    public function remainingLockSeconds(): int
    {
        $now = time();
        $data = $this->read();
        $attempts = array_values(array_filter(
            $data['attempts'] ?? [],
            static fn($timestamp): bool => (int) $timestamp > $now - self::WINDOW_SECONDS
        ));
        if (count($attempts) >= self::MAX_ATTEMPTS) {
            $oldest = min($attempts);
            $until = $oldest + self::WINDOW_SECONDS;
            if ($until > $now) return $until - $now;
        }
        return 0;
    }

    public function isLocked(): bool
    {
        return $this->remainingLockSeconds() > 0;
    }

    public function registerFailure(): void
    {
        $now = time();
        $data = $this->read();
        $attempts = array_values(array_filter(
            $data['attempts'] ?? [],
            static fn($timestamp): bool => (int) $timestamp > $now - self::WINDOW_SECONDS
        ));
        $attempts[] = $now;
        $this->write(['attempts' => $attempts]);
    }

    public function reset(): void
    {
        @unlink($this->path());
    }

    private function ip(): string
    {
        return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }

    private function path(): string
    {
        $safeIp = preg_replace('/[^a-zA-Z0-9_.:-]/', '_', $this->ip());
        return rtrim($this->directory, '/\\') . DIRECTORY_SEPARATOR . hash('sha256', $safeIp) . '.json';
    }

    private function read(): array
    {
        $path = $this->path();
        if (!is_file($path)) return ['attempts' => []];
        $data = json_decode((string) file_get_contents($path), true);
        return is_array($data) ? $data : ['attempts' => []];
    }

    private function write(array $data): void
    {
        file_put_contents($this->path(), json_encode($data), LOCK_EX);
    }
}
