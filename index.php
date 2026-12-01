<?php
require_once __DIR__ . '/classes/Orang.php';
require_once __DIR__ . '/classes/Kegiatan.php';
require_once __DIR__ . '/functions.php';
session_start();   // setelah class dimuat, supaya objek di session bisa dibaca

if (!isset($_SESSION['kegiatan'])) $_SESSION['kegiatan'] = dataAwal();
if (!isset($_SESSION['undo']))     $_SESSION['undo'] = new Stack();

$kegiatan = $_SESSION['kegiatan'];
$undo     = $_SESSION['undo'];
$nama     = $_SESSION['nama'] ?? '';

function selesai(string $pesan = ''): void { $_SESSION['pesan'] = $pesan; header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int) ($_POST['id'] ?? -1);

    if ($aksi === 'nama') {
        $_SESSION['nama'] = trim($_POST['nama'] ?? '');
        selesai();
    }
    if ($aksi === 'reset') { session_destroy(); header('Location: index.php'); exit; }

    if ($nama === '') selesai('Isi nama relawan dulu.');

    if ($aksi === 'daftar' && isset($kegiatan[$id])) {
        $hasil = $kegiatan[$id]->daftar($nama);
        if ($hasil === 'terdaftar')   selesai("Berhasil daftar di {$kegiatan[$id]->getJudul()}.");
        elseif ($hasil === 'antri')   selesai('Kuota penuh, kamu masuk antrean.');
        else                          selesai('Kamu sudah terdaftar di kegiatan ini.');
    }
    if ($aksi === 'batal' && isset($kegiatan[$id])) {
        $naik = $kegiatan[$id]->batal($nama);
        $undo->push(['nama' => $nama, 'id' => $id]);       // simpan ke Stack
        selesai($naik ? "Dibatalkan. $naik dari antrean otomatis terdaftar." : 'Pendaftaran dibatalkan.');
    }
    if ($aksi === 'undo') {
        $terakhir = $undo->pop();                           // ambil dari Stack
        if ($terakhir) {
            $kegiatan[$terakhir['id']]->daftar($terakhir['nama']);
            selesai('Pembatalan terakhir diurungkan.');
        }
        selesai('Tidak ada yang bisa diurungkan.');
    }
}

$pesan = $_SESSION['pesan'] ?? ''; unset($_SESSION['pesan']);

$relawan = new Relawan($nama, hitungJam($kegiatan, $nama));
$bisaUndo = !$undo->isEmpty();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VolunTrack</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
  <h1>Volun<b>Track</b></h1>
  <p class="sub">Daftar kegiatan relawan. Kalau kuota penuh, kamu masuk antrean dan otomatis naik saat ada yang batal.</p>

  <?php if ($pesan !== ''): ?><div class="pesan"><?= e($pesan) ?></div><?php endif; ?>

  <form method="post" class="nama">
    <input type="hidden" name="aksi" value="nama">
    <label>Nama relawan
      <input name="nama" value="<?= e($nama) ?>" placeholder="Contoh: Sari" required>
    </label>
    <button>Simpan nama</button>
  </form>

  <?php if ($nama !== ''): ?>
  <div class="profil">
    <div><b><?= e($relawan->getNama()) ?></b><span><?= e($relawan->peran()) ?></span></div>
    <div><b><?= $relawan->getJam() ?></b><span>jam terjadwal</span></div>
    <div><b><?= e($relawan->getLevel()) ?></b><span>level</span></div>
  </div>
  <?php endif; ?>

  <h2>Kegiatan</h2>
  <?php foreach ($kegiatan as $i => $k):
      $status = $nama !== '' ? $k->status($nama) : null; ?>
  <section class="kartu">
    <h3><?= e($k->getJudul()) ?></h3>
    <p class="meta"><?= e($k->getLokasi()) ?> &middot; <?= $k->getDurasi() ?> jam</p>
    <p>Kursi: <b><?= count($k->getPeserta()) ?>/<?= $k->getKuota() ?></b>
       <?= $k->sisa() === 0 ? '(penuh)' : '(sisa ' . $k->sisa() . ')' ?></p>

    <?php if ($k->getPeserta()): ?>
      <p class="meta">Peserta: <?= e(implode(', ', $k->getPeserta())) ?></p>
    <?php endif; ?>
    <?php if ($k->getAntrean()): ?>
      <p class="meta">Antrean: <?php foreach ($k->getAntrean() as $n => $a): ?><?= $n + 1 ?>. <?= e($a) ?> <?php endforeach; ?></p>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="id" value="<?= $i ?>">
      <?php if ($status === null): ?>
        <button name="aksi" value="daftar"><?= $k->sisa() > 0 ? 'Daftar' : 'Masuk antrean' ?></button>
      <?php else: ?>
        <span class="badge"><?= $status === 'terdaftar' ? 'Kamu terdaftar' : 'Kamu di antrean' ?></span>
        <button name="aksi" value="batal" class="merah">Batalkan</button>
      <?php endif; ?>
    </form>
  </section>
  <?php endforeach; ?>

  <div class="bawah">
    <form method="post"><button name="aksi" value="undo" <?= $bisaUndo ? '' : 'disabled' ?>>Urungkan pembatalan terakhir</button></form>
    <form method="post"><button name="aksi" value="reset" class="abu">Reset data</button></form>
  </div>
  <p class="meta">Tips demo: ganti nama untuk berperan sebagai relawan lain.</p>
</main>
</body>
</html>
