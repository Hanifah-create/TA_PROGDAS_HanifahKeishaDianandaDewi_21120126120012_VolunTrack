# VolunTrack Mini

Tanpa database. Data disimpan di session PHP.

## Menjalankan
- Taruh folder ini di `htdocs` (XAMPP) atau `www` (Laragon), buka `http://localhost/volun-mini/`
- ATAU jika PHP sudah terpasang: `php -S localhost:8000` di dalam folder, lalu buka `http://localhost:8000`

## Pemetaan modul
| Modul | Di mana |
|---|---|
| 1 Variabel, tipe data, array | `dataAwal()` di functions.php, array peserta di Kegiatan |
| 2 Pengkondisian | `Relawan::getLevel()`, cek kuota di `Kegiatan::daftar()` |
| 3 Perulangan | `foreach` di index.php dan functions.php |
| 4 Function & method | `e()`, `dataAwal()`, `hitungJam()` |
| 5 OOP I | class `Kegiatan` |
| 6 OOP II | `Orang` -> `Relawan` (inheritance, override, encapsulation) |
| 7 Stack & Queue | Queue = antrean kegiatan, Stack = urungkan pembatalan |
| 8 GUI | index.php + assets/style.css |

## Demo
1. Nama "Sari", daftar "Mengajar Anak Panti" (kuota 2). Ganti nama jadi "Budi", daftar. Ganti "Cici", daftar -> masuk antrean.
2. Ganti nama ke "Sari", Batalkan -> Cici otomatis terdaftar (Queue).
3. Klik "Urungkan pembatalan terakhir" -> Sari daftar lagi (Stack).
