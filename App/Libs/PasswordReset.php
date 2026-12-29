<?php
declare(strict_types=1);
namespace App\Libs;

use PDO;

final class PasswordReset
{
    public static function request(string $email): void
    {
        $email=trim($email);
        $user=DB::fetch("SELECT id,email,display_name FROM users WHERE email=? AND status='active' LIMIT 1",[$email]);
        if($user===null)return;
        $recent=DB::fetch(
            'SELECT COUNT(*) AS total FROM password_reset_tokens WHERE user_id=? AND created_at>=DATE_SUB(UTC_TIMESTAMP(),INTERVAL 1 HOUR)',
            [(int)$user['id']]
        );
        if((int)($recent['total']??0)>=3)return;

        $token=rtrim(strtr(base64_encode(random_bytes(32)),'+/','-_'),'=');
        DB::run("UPDATE password_reset_tokens SET used_at=UTC_TIMESTAMP() WHERE user_id=? AND used_at IS NULL",[(int)$user['id']]);
        DB::run(
            'INSERT INTO password_reset_tokens (user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(UTC_TIMESTAMP(),INTERVAL 30 MINUTE))',
            [(int)$user['id'],hash('sha256',$token)]
        );

        $from=trim((string)(getenv('MAIL_FROM')?:''));
        if($from===''||!filter_var($from,FILTER_VALIDATE_EMAIL)){
            error_log('Password reset email is not configured: set MAIL_FROM and configure PHP mail delivery.');
            return;
        }
        $link=url('auth/reset/'.$token);
        $subject='Password reset request';
        $message="Hello ".$user['display_name'].",\n\nA password reset was requested for your staff account. Use the link below within 30 minutes:\n\n".$link."\n\nIf you did not request this, you can ignore this email.\n";
        $headers="From: ".$from."\r\nContent-Type: text/plain; charset=UTF-8";
        if(!mail((string)$user['email'],$subject,$message,$headers)){
            error_log('Password reset email could not be sent for staff user ID '.(int)$user['id'].'.');
        }
    }

    public static function reset(string $token,string $password): bool
    {
        if(strlen($password)<12||!preg_match('/^[A-Za-z0-9_-]{40,50}$/',$token))return false;
        return DB::transaction(function(PDO $pdo)use($token,$password):bool{
            $q=$pdo->prepare('SELECT id,user_id FROM password_reset_tokens WHERE token_hash=? AND used_at IS NULL AND expires_at>UTC_TIMESTAMP() LIMIT 1 FOR UPDATE');
            $q->execute([hash('sha256',$token)]);
            $row=$q->fetch();
            if(!is_array($row))return false;

            $q=$pdo->prepare('UPDATE users SET password_hash=? WHERE id=? AND status="active"');
            $q->execute([password_hash($password,PASSWORD_DEFAULT),(int)$row['user_id']]);
            if($q->rowCount()!==1)return false;

            $q=$pdo->prepare('UPDATE password_reset_tokens SET used_at=UTC_TIMESTAMP() WHERE user_id=? AND used_at IS NULL');
            $q->execute([(int)$row['user_id']]);
            AuditLog::write((int)$row['user_id'],'auth.password_reset','user',(int)$row['user_id']);
            return true;
        });
    }
}
