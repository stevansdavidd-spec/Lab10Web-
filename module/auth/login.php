<?php
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??''); $pw=$_POST['password']??'';
 try {
  $db=new Database(); $u=$db->findUserByEmail($email);
  if($u&&password_verify($pw,$u['password_hash'])){
   session_regenerate_id(true);
   $_SESSION['user']=['id'=>(int)$u['id'],'nama'=>$u['nama'],'email'=>$u['email'],'role'=>$u['role']];
   header('Location: '.Auth::url('dashboard/index')); exit;
  } else $msg='Email atau password tidak sesuai.';
 } catch(Throwable $e){ error_log($e->getMessage()); $msg='Terjadi kesalahan saat login.'; }
}
?>
<section class="panel form-card"><h2>Login</h2>
<?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?>
<form method="post"><div class="field"><label>Email</label><input name="email" type="email" required></div>
<div class="field"><label>Password</label><input name="password" type="password" required></div>
<button class="btn">Login</button></form><p><a href="<?= htmlspecialchars(Auth::url("auth/register"),ENT_QUOTES,"UTF-8") ?>">Belum punya akun? Registrasi</a></p></section>
