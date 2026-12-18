<?php
require_once __DIR__.'/helpers.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=$_POST['action']??'';
 if($action==='create'){
  $name=trim($_POST['name']??'');$username=trim($_POST['username']??'');$password=$_POST['password']??'';
  if(strlen($password)<8){flash('Password minimal 8 karakter.','error');}
  else {try{$q=$pdo->prepare("INSERT INTO users(name,username,password,role) VALUES(?,?,?,'karyawan')");$q->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);flash('Akun karyawan berhasil dibuat.');}catch(Throwable $e){flash('Username sudah digunakan atau data tidak valid.','error');}}
 }
 if($action==='toggle' && (int)$_POST['id']!==(int)user()['id']){$q=$pdo->prepare("UPDATE users SET is_active=1-is_active WHERE id=? AND role='karyawan'");$q->execute([(int)$_POST['id']]);flash('Status akun diperbarui.');}
 header('Location: index.php?page=users');exit;
}
$users=$pdo->query("SELECT id,name,username,role,is_active,created_at FROM users ORDER BY role,id")->fetchAll();
?>
<div class="panel"><h3>Tambah akun karyawan</h3><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="create"><div class="form-grid three"><label>Nama lengkap<input name="name" required></label><label>Username<input name="username" required></label><label>Password awal<input type="password" name="password" minlength="8" required></label></div><div class="actions"><button class="btn primary">Buat akun karyawan</button></div></form></div>
<div class="panel"><h3>Daftar pengguna</h3><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><?=e($u['name'])?></td><td><?=e($u['username'])?></td><td><?=e($u['role'])?></td><td><span class="pill <?=$u['is_active']?'':'off'?>"><?=$u['is_active']?'Aktif':'Nonaktif'?></span></td><td><?php if($u['role']==='karyawan'): ?><form method="post" class="inline"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?=$u['id']?>"><button class="btn tiny-btn"><?=$u['is_active']?'Nonaktifkan':'Aktifkan'?></button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
