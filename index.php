<?php
require 'includes/auth.php'; require 'config/koneksi.php'; require 'includes/functions.php';
$pageTitle='Dashboard';
$masuk=(float)$pdo->query("SELECT COALESCE(SUM(nominal),0) FROM pembayaran")->fetchColumn();
$keluar=(float)$pdo->query("SELECT COALESCE(SUM(nominal),0) FROM pengeluaran")->fetchColumn();
$saldo=$masuk-$keluar;
$transaksi=$pdo->query("SELECT tanggal, CONCAT('Pembayaran - ',s.nama) AS keterangan, nominal, 'Masuk' AS jenis FROM pembayaran p JOIN siswa s ON p.id_siswa=s.id_siswa UNION ALL SELECT tanggal,keterangan,nominal,'Keluar' FROM pengeluaran ORDER BY tanggal DESC LIMIT 8")->fetchAll();
require 'includes/header.php';
?>
<div class="app"><?php require 'includes/sidebar.php'; ?><main class="main"><div class="topbar"><small>Dashboard</small><span class="user-pill"><?= e($_SESSION['user']['nama']) ?></span></div><h1 class="page-heading">Dashboard</h1><p class="subheading">Ringkasan kas kelas hari ini</p>
<div class="cards"><div class="stat"><small>Saldo Kas</small><strong><?= rupiah($saldo) ?></strong></div><div class="stat"><small>Total Pemasukan</small><strong class="green"><?= rupiah($masuk) ?></strong></div><div class="stat"><small>Total Pengeluaran</small><strong class="red"><?= rupiah($keluar) ?></strong></div></div>
<div class="panel"><h3>Transaksi Terbaru</h3><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Nama / Keterangan</th><th>Jenis</th><th>Jumlah</th></tr></thead><tbody><?php foreach($transaksi as $t): ?><tr><td><?= e(date('d M Y',strtotime($t['tanggal']))) ?></td><td><?= e($t['keterangan']) ?></td><td><span class="badge" style="<?= $t['jenis']==='Keluar'?'background:#fee2e2;color:#b91c1c':'' ?>"><?= e($t['jenis']) ?></span></td><td class="<?= $t['jenis']==='Masuk'?'green':'red' ?>"><?= $t['jenis']==='Masuk'?'+ ':'- ' ?><?= rupiah($t['nominal']) ?></td></tr><?php endforeach; if(!$transaksi): ?><tr><td colspan="4" class="empty">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></div>
</main></div></body></html>
