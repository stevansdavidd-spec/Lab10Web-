<aside class="sidebar"><nav>
<a href="<?= htmlspecialchars(Auth::url('artikel/index'),ENT_QUOTES,'UTF-8') ?>">Daftar Artikel</a>
<?php if(Auth::check()): ?>
<a href="<?= htmlspecialchars(Auth::url('artikel/tambah'),ENT_QUOTES,'UTF-8') ?>">Tambah Artikel</a>
<a href="<?= htmlspecialchars(Auth::url('dashboard/index'),ENT_QUOTES,'UTF-8') ?>">Dashboard</a>
<a href="<?= htmlspecialchars(Auth::url('profile/index'),ENT_QUOTES,'UTF-8') ?>">Profil Saya</a>
<?php if(($_SESSION['user']['role']??'')==='admin'): ?>
<a href="<?= htmlspecialchars(Auth::url('admin/kelola'),ENT_QUOTES,'UTF-8') ?>">Kelola Pengguna</a>
<?php endif; ?>
<form method="post" action="<?= htmlspecialchars(Auth::url('auth/logout'),ENT_QUOTES,'UTF-8') ?>"><button class="link-danger">Logout</button></form>
<?php else: ?>
<a href="<?= htmlspecialchars(Auth::url('auth/login'),ENT_QUOTES,'UTF-8') ?>">Login</a>
<a href="<?= htmlspecialchars(Auth::url('auth/register'),ENT_QUOTES,'UTF-8') ?>">Registrasi</a>
<?php endif; ?>
</nav></aside>
