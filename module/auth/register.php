<?php
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??'');
 $pw=$_POST['password']??''; $kon=$_POST['konfirmasi']??'';
 if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) $msg='Nama dan email yang valid wajib diisi.';
 elseif(strlen($pw)<8) $msg='Password minimal 8 karakter.';
 elseif($pw!==$kon) $msg='Konfirmasi password tidak sama.';
 else try {
  $db=new Database();
  if($db->findUserByEmail($email)) $msg='Email sudah terdaftar.';
  else $msg=$db->registerUser($nama,$email,password_hash($pw,PASSWORD_DEFAULT))?'Registrasi berhasil. Silakan login.':'Registrasi gagal.';
 } catch(Throwable $e){ error_log($e->getMessage()); $msg='Terjadi kesalahan pada proses registrasi.'; }
}
?>
<section class="panel form-card"><h2>Registrasi Pengguna</h2>
<?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg,ENT_QUOTES,'UTF-8') ?></div><?php endif; ?>
<form method="post">
<div class="field"><label>Nama</label><input name="nama" required maxlength="100"></div>
<div class="field"><label>Email</label><input name="email" type="email" required></div>
<div class="field"><label>Password</label><input name="password" type="password" minlength="8" required></div>
<div class="field"><label>Konfirmasi Password</label><input name="konfirmasi" type="password" minlength="8" required></div>
<button class="btn">Daftar</button></form>
<p><a href="<?= htmlspecialchars(Auth::url("auth/login"),ENT_QUOTES,"UTF-8") ?>">Sudah punya akun? Login</a></p></section>
