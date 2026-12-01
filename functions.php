<?php
/* Function bantu */
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

/** Data awal kegiatan (array) -> objek Kegiatan */
function dataAwal(): array
{
    $data = [
        ['Bersih Pantai Marina', 'Pantai Marina, Semarang', 10, 4],
        ['Mengajar Anak Panti',  'Panti Asuhan Harapan',    10, 3],
        ['Donor Darah Bersama',  'Aula Kecamatan',          10, 5],
    ];
    $hasil = [];
    foreach ($data as $d) {
        $hasil[] = new Kegiatan($d[0], $d[1], $d[2], $d[3]);
    }
    return $hasil;
}

/** Total jam relawan = jumlah durasi kegiatan yang dia ikuti */
function hitungJam(array $kegiatan, string $nama): int
{
    $total = 0;
    foreach ($kegiatan as $k) {
        if ($k->status($nama) === 'terdaftar') {
            $total += $k->getDurasi();
        }
    }
    return $total;
}
