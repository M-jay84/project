<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit("Not found.\n");}
require_once dirname(__DIR__).'/App/Libs/DB.php';
try{
 $username=trim((string)($argv[1]??''));$email=trim((string)($argv[2]??''));$display=trim((string)($argv[3]??''));$password=(string)getenv('ADMIN_PASSWORD');
 if(!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/',$username))throw new RuntimeException('Usage: php bin/create-admin.php username email "Display Name" (set ADMIN_PASSWORD in the environment).');
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$display===''||strlen($password)<12)throw new RuntimeException('Provide a valid email, display name and ADMIN_PASSWORD of at least 12 characters.');
 $existing=\App\Libs\DB::fetch("SELECT u.id FROM users u INNER JOIN user_roles ur ON ur.user_id=u.id INNER JOIN roles r ON r.id=ur.role_id WHERE r.name='administrator' LIMIT 1");
 if($existing!==null)throw new RuntimeException('An administrator already exists. Create additional staff in the admin area.');
 $role=\App\Libs\DB::fetch("SELECT id FROM roles WHERE name='administrator'");
 if($role===null)throw new RuntimeException('Default roles are missing. Run the migrations first.');
 $id=\App\Libs\DB::transaction(function(PDO $pdo)use($username,$email,$display,$password,$role):int{
  $q=$pdo->prepare("INSERT INTO users(username,email,password_hash,display_name,status) VALUES(?,?,?,?,'active')");
  $q->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$display]);$id=(int)$pdo->lastInsertId();
  $pdo->prepare('INSERT INTO user_roles(user_id,role_id) VALUES(?,?)')->execute([$id,(int)$role['id']]);return $id;
 });
 putenv('ADMIN_PASSWORD');echo 'Administrator account created (user ID '.$id.').'.PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,'Could not create administrator: '.$e->getMessage().PHP_EOL);exit(1);}
