<?php $u=Auth::user(); ?>
<section class="panel"><h2>Dashboard</h2><p>Selamat datang, <b><?= htmlspecialchars($u['nama'],ENT_QUOTES,'UTF-8') ?></b>.</p>
<p>Email: <?= htmlspecialchars($u['email'],ENT_QUOTES,'UTF-8') ?></p><p>Role: <?= htmlspecialchars($u['role'],ENT_QUOTES,'UTF-8') ?></p></section>
