<?php
if($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); echo '<section class="panel">Logout harus melalui formulir.</section>'; return; }
$_SESSION=[];
if(ini_get('session.use_cookies')){ $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); }
session_destroy(); header('Location: '.Auth::url('auth/login')); exit;
