<?php
declare(strict_types=1);
namespace App\Libs;

final class AuditLog
{
    public static function write(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, array $details = []): void
    {
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
        DB::run(
            'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_hash, details) VALUES (?, ?, ?, ?, ?, ?)',
            [$userId, $action, $entityType, $entityId, $ip !== '' ? hash('sha256', $ip) : null,
             $details !== [] ? json_encode($details, JSON_THROW_ON_ERROR) : null]
        );
    }
}
