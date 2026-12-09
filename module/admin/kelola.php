<?php Auth::requireRole('admin'); $db=new Database(); $users=$db->getAllUsers(); ?>
<section class="panel"><h2>Pengelolaan Pengguna</h2><table><tr><th>Nama</th><th>Email</th><th>Role</th></tr>
<?php foreach($users as $u): ?><tr><td><?= htmlspecialchars($u['nama'],ENT_QUOTES,'UTF-8') ?></td><td><?= htmlspecialchars($u['email'],ENT_QUOTES,'UTF-8') ?></td><td><?= htmlspecialchars($u['role'],ENT_QUOTES,'UTF-8') ?></td></tr><?php endforeach; ?></table></section>
