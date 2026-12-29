<?php
declare(strict_types=1);
namespace App\Libs;

final class Auth
{
    private const SESSION_USER = 'auth_user_id';
    private const WINDOW_MINUTES = 15;
    private const MAX_ATTEMPTS = 8;

    public static function user(): ?array
    {
        $id = Session::get(self::SESSION_USER);
        if (!is_numeric($id) || (int)$id < 1) return null;
        $user = DB::fetch("SELECT id, username, email, display_name, status, last_login_at FROM users WHERE id = ? AND status = 'active' LIMIT 1", [(int)$id]);
        if ($user === null) Session::remove(self::SESSION_USER);
        return $user;
    }

    public static function check(): bool { return self::user() !== null; }

    public static function can(string $permission): bool
    {
        $user = self::user();
        if ($user === null) return false;
        return DB::fetch(
            'SELECT 1 AS allowed FROM user_roles ur
             INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
             INNER JOIN permissions p ON p.id = rp.permission_id
             WHERE ur.user_id = ? AND p.permission_key = ? LIMIT 1',
            [(int)$user['id'], $permission]
        ) !== null;
    }

    public static function login(string $identity, string $password): bool
    {
        $identity = trim($identity);
        if ($identity === '' || $password === '') {
            self::recordAttempt($identity, false);
            return false;
        }

        $hash = self::identityHash($identity);
        $recent = DB::fetch(
            'SELECT COUNT(*) AS attempts FROM login_attempts WHERE identity_hash = ?
             AND succeeded = 0 AND attempted_at >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 15 MINUTE)',
            [$hash]
        );
        if ((int)($recent['attempts'] ?? 0) >= self::MAX_ATTEMPTS) {
            self::recordAttempt($identity, false);
            return false;
        }

        $user = DB::fetch(
            'SELECT id, password_hash, status FROM users WHERE username = ? OR email = ? LIMIT 1',
            [$identity, $identity]
        );
        if ($user === null || $user['status'] !== 'active' || !password_verify($password, (string)$user['password_hash'])) {
            self::recordAttempt($identity, false);
            return false;
        }

        if (password_needs_rehash((string)$user['password_hash'], PASSWORD_DEFAULT)) {
            DB::run('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), (int)$user['id']]);
        }

        Session::regenerate();
        Session::set(self::SESSION_USER, (int)$user['id']);
        Csrf::regenerate();
        DB::run('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = ?', [(int)$user['id']]);
        self::recordAttempt($identity, true);
        AuditLog::write((int)$user['id'], 'auth.login', 'user', (int)$user['id']);
        return true;
    }

    public static function logout(): void
    {
        $user = self::user();
        if ($user !== null) AuditLog::write((int)$user['id'], 'auth.logout', 'user', (int)$user['id']);
        Session::destroy();
    }

    public static function requireLogin(): array
    {
        $user = self::user();
        if ($user === null) {
            Session::flash('error', 'Please sign in to continue.');
            redirect('auth/login');
        }
        return $user;
    }

    public static function requirePermission(string $permission): array
    {
        $user = self::requireLogin();
        if (!self::can($permission)) {
            http_response_code(403);
            view('Errors/403', ['pageTitle' => 'Access denied'], null);
            exit;
        }
        return $user;
    }

    private static function identityHash(string $identity): string
    {
        return hash('sha256', mb_strtolower(trim($identity)) . '|' . (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    }

    private static function recordAttempt(string $identity, bool $success): void
    {
        DB::run('INSERT INTO login_attempts (identity_hash, succeeded) VALUES (?, ?)', [
            self::identityHash($identity !== '' ? $identity : 'empty'),
            $success ? 1 : 0
        ]);
        DB::run('DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL 30 DAY)');
    }
}
