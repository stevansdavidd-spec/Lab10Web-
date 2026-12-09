<?php
class Auth {
 public static function check(): bool { return isset($_SESSION['user']) && is_array($_SESSION['user']); }
 public static function user(): ?array { return self::check()?$_SESSION['user']:null; }
 public static function url(string $route): string {
  $base=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'')),'/');
  if($base==='/'||$base==='.') $base='';
  return $base.'/'.ltrim($route,'/');
 }
 public static function requireLogin(): void {
  if(!self::check()){ header('Location: '.self::url('auth/login')); exit; }
 }
 public static function requireRole(string $role): void {
  self::requireLogin();
  if(($_SESSION['user']['role']??'')!==$role){ http_response_code(403); exit('403 - Anda tidak memiliki hak akses.'); }
 }
}
