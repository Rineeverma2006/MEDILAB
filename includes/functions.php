<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']); session_start(); }
require_once __DIR__.'/../config/db.php';
// Replace the SQL seed's known temporary bcrypt hash with unique runtime hashes for the advertised demo credentials. This runs only while the seed hash is present.
$seedHash='$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy';
foreach(['admin@medilab.com'=>'Admin@123','aarav@example.com'=>'User@123','ananya@example.com'=>'User@123'] as $demoEmail=>$demoPassword){$seedCheck=$pdo->prepare('SELECT password_hash FROM users WHERE email=?');$seedCheck->execute([$demoEmail]);if($seedCheck->fetchColumn()===$seedHash){$pdo->prepare('UPDATE users SET password_hash=? WHERE email=?')->execute([password_hash($demoPassword,PASSWORD_DEFAULT),$demoEmail]);}}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url($path=''){return rtrim(dirname($_SERVER['SCRIPT_NAME']),'/').'/'.ltrim($path,'/');}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf_field(){echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function verify_csrf(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Invalid security token. Reload the page and try again.');}}
function flash($message=null,$type='success'){if($message!==null){$_SESSION['flash']=['message'=>$message,'type'=>$type];return;} $f=$_SESSION['flash']??null;unset($_SESSION['flash']);return $f;}
function go($to){header('Location: '.$to);exit;}
function log_activity($action){$dir=__DIR__.'/../logs';if(!is_dir($dir))mkdir($dir,0755,true);$f=fopen($dir.'/activity.log','ab');if($f){fwrite($f,date('c').' | user='.(isset($_SESSION['user']['id'])?$_SESSION['user']['id']:'guest').' | '.$action.PHP_EOL);fclose($f);}}
function require_login(){if(empty($_SESSION['user'])){flash('Please sign in to continue.','error');go('login.php');}}
function require_admin(){require_login();if(($_SESSION['user']['role']??'')!=='admin'){http_response_code(403);exit('Administrator access required.');}}
function money($n){return '₹'.number_format((float)$n,0);}
function booking_code(){return 'ML-'.date('Y').'-'.strtoupper(bin2hex(random_bytes(3)));}
function valid_phone($p){return (bool)preg_match('/^[6-9][0-9]{9}$/',$p);}
function post_str($key,$max=5000){return mb_substr(trim((string)($_POST[$key]??'')),0,$max);}
