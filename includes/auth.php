<?php
require_once __DIR__.'/functions.php';
verify_csrf();
// Cookie-backed login is deliberately token-hashed in storage; token is rotated on use.
if(empty($_SESSION['user'])&&!empty($_COOKIE['medilab_remember'])){[$uid,$token]=array_pad(explode(':',$_COOKIE['medilab_remember'],2),2,'');if(ctype_digit($uid)&&$token){$q=$pdo->prepare('SELECT id,name,email,role,remember_hash FROM users WHERE id=?');$q->execute([$uid]);$u=$q->fetch();if($u&&$u['remember_hash']&&hash_equals($u['remember_hash'],hash('sha256',$token))){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];$new=bin2hex(random_bytes(32));$pdo->prepare('UPDATE users SET remember_hash=? WHERE id=?')->execute([hash('sha256',$new),$uid]);setcookie('medilab_remember',$uid.':'.$new,['expires'=>time()+2592000,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);}}}
