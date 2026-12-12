<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use Throwable;

final class RateLimiter
{
    private const WINDOW = 15 * 60;
    private const LIMIT = 5;

    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Run one credential check while holding a lock for this IP.
     * A result with retry_after > 0 represents a locked login.
     */
    public function attempt(string $ip, callable $verify): array
    {
        $address = @inet_pton($ip);
        if ($address !== false && str_starts_with($address, str_repeat("\0", 10) . "\xff\xff")) {
            $address = substr($address, 12);
        }
        $ipKey = hash('sha256', $address === false ? 'unknown' : $address);
        if (random_int(1, 100) === 1) {
            $this->pdo->prepare(
                'DELETE FROM login_rate_limits WHERE updated_at <= :cutoff ORDER BY updated_at LIMIT 200'
            )->execute(['cutoff' => time() - self::WINDOW]);
        }

        $this->pdo->beginTransaction();

        try {
            $this->pdo->prepare(
                'INSERT INTO login_rate_limits (ip_key, updated_at) VALUES (:ip_key, :now)
                 ON DUPLICATE KEY UPDATE ip_key = ip_key'
            )->execute(['ip_key' => $ipKey, 'now' => time()]);

            $statement = $this->pdo->prepare('SELECT failures FROM login_rate_limits WHERE ip_key = :ip_key FOR UPDATE');
            $statement->execute(['ip_key' => $ipKey]);
            $saved = json_decode($statement->fetchColumn(), true, 512, JSON_THROW_ON_ERROR);
            $now = time();
            $failures = array_values(array_filter(
                $saved,
                static fn (int $at): bool => $at > $now - self::WINDOW
            ));

            if (count($failures) >= self::LIMIT) {
                $this->pdo->commit();
                return ['user' => null, 'retry_after' => $failures[0] + self::WINDOW - $now];
            }

            $user = $verify();
            if ($user !== null) {
                $this->pdo->prepare('DELETE FROM login_rate_limits WHERE ip_key = :ip_key')
                    ->execute(['ip_key' => $ipKey]);
                $this->pdo->commit();
                return ['user' => $user, 'retry_after' => 0];
            }

            $failedAt = time();
            $failures[] = $failedAt;
            $this->pdo->prepare(
                'UPDATE login_rate_limits SET failures = :failures, updated_at = :now WHERE ip_key = :ip_key'
            )->execute(['failures' => json_encode($failures, JSON_THROW_ON_ERROR), 'now' => $failedAt, 'ip_key' => $ipKey]);
            $this->pdo->commit();
            $retryAfter = count($failures) >= self::LIMIT ? $failures[0] + self::WINDOW - $failedAt : 0;
            return ['user' => null, 'retry_after' => max(0, $retryAfter)];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $error;
        }
    }
}
