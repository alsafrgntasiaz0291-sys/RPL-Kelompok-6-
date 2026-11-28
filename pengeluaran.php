<?php
require 'includes/auth.php'; require 'config/koneksi.php'; require 'includes/functions.php';
$pageTitle='Pengeluaran Kas';
if($_SERVER['REQUEST_METHOD']==='POST'){$pdo->prepare("INSERT INTO pengeluaran(tanggal,keterangan,nominal) VALUES(?,?,?)")->execute([$_POST['tanggal'],trim($_POST['keterangan']),(float)$_POST['nominal']]);set_flash('Pengeluaran kas berhasil disimpan.');header('Location: pengeluaran.php');exit;}
$rows=$pdo->query("SELECT * FROM pengeluaran ORDER BY tanggal DESC,id_pengeluaran DESC")->fetchAll();
require 'includes/header.php';
?>
<div class="app"><?php require 'includes/sidebar.php'; ?><main class="main"><div class="topbar"><small>Pengeluaran Kas</small><span class="user-pill"><?= e($_SESSION['user']['nama']) ?></span></div><h1 class="page-heading">Pengeluaran Kas</h1><p class="subheading">Catat uang yang digunakan untuk keperluan kelas</p><?php show_flash(); ?>
<div class="content-grid"><section class="panel"><h3>Input Pengeluaran</h3><form method="post" class="form-grid"><div class="field"><label>Tanggal</label><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required></div><div class="field"><label>Keperluan</label><input name="keterangan" required placeholder="Contoh: Beli spidol"></div><div class="field"><label>Jumlah</label><input type="number" name="nominal" min="1" required placeholder="Contoh: 25000"></div><button class="btn red-btn">Simpan Pengeluaran</button></form></section>
<section class="panel"><h3>Riwayat Pengeluaran</h3><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Keperluan</th><th>Jumlah</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= date('d M Y',strtotime($r['tanggal'])) ?></td><td><?= e($r['keterangan']) ?></td><td class="red"><?= rupiah($r['nominal']) ?></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="3" class="empty">Belum ada pengeluaran.</td></tr><?php endif; ?></tbody></table></div></section></div>
</main></div></body></html>
