<?php
session_start();
require_once __DIR__.'/class/Database.php';
require_once __DIR__.'/class/Form.php';
require_once __DIR__.'/class/Auth.php';
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)??'/';
$base=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'')),'/');
if($base!==''&&$base!=='/'&&str_starts_with($path,$base)) $path=substr($path,strlen($base));
$seg=array_values(array_filter(explode('/',trim($path,'/'))));
$m=$seg[0]??'artikel'; $p=$seg[1]??'index'; $key=$m.'/'.$p;
$routes=[
'artikel/index'=>__DIR__.'/module/artikel/index.php',
'artikel/tambah'=>__DIR__.'/module/artikel/tambah.php',
'artikel/ubah'=>__DIR__.'/module/artikel/ubah.php',
'artikel/hapus'=>__DIR__.'/module/artikel/hapus.php',
'auth/register'=>__DIR__.'/module/auth/register.php',
'auth/login'=>__DIR__.'/module/auth/login.php',
'auth/logout'=>__DIR__.'/module/auth/logout.php',
'dashboard/index'=>__DIR__.'/module/dashboard/index.php',
'profile/index'=>__DIR__.'/module/profile/index.php',
'admin/kelola'=>__DIR__.'/module/admin/kelola.php'];
if(in_array($key,['artikel/tambah','artikel/ubah','artikel/hapus','dashboard/index','profile/index'],true)) Auth::requireLogin();
if($key==='admin/kelola') Auth::requireRole('admin');
require __DIR__.'/template/header.php';
if(isset($routes[$key])) require $routes[$key];
else { http_response_code(404); echo '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2></section>'; }
require __DIR__.'/template/footer.php';
