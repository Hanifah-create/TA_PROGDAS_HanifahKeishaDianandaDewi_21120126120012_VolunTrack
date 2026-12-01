<?php
require_once __DIR__ . '/Struktur.php';

class Kegiatan
{
    private string $judul;
    private string $lokasi;
    private int $kuota;
    private int $durasi;
    private array $peserta = [];
    private Queue $antrean;

    public function __construct(string $judul, string $lokasi, int $kuota, int $durasi)
    {
        $this->judul   = $judul;
        $this->lokasi  = $lokasi;
        $this->kuota   = $kuota;
        $this->durasi  = $durasi;
        $this->antrean = new Queue();
    }

    public function getJudul(): string  { return $this->judul; }
    public function getLokasi(): string { return $this->lokasi; }
    public function getKuota(): int     { return $this->kuota; }
    public function getDurasi(): int    { return $this->durasi; }
    public function getPeserta(): array { return $this->peserta; }
    public function getAntrean(): array { return $this->antrean->toArray(); }
    public function sisa(): int         { return $this->kuota - count($this->peserta); }

    /** null = belum terdaftar, 'terdaftar', atau 'antri' */
    public function status(string $nama): ?string
    {
        if (in_array($nama, $this->peserta, true)) return 'terdaftar';
        if ($this->antrean->contains($nama))       return 'antri';
        return null;
    }

    /** Kuota ada -> masuk peserta. Kuota penuh -> masuk Queue. */
    public function daftar(string $nama): string
    {
        if ($this->status($nama) !== null) return 'sudah';

        if ($this->sisa() > 0) {
            $this->peserta[] = $nama;
            return 'terdaftar';
        }
        $this->antrean->enqueue($nama);
        return 'antri';
    }

    /** Batal. Jika ada yang antre, orang paling depan otomatis jadi peserta. Return nama yang naik. */
    public function batal(string $nama): ?string
    {
        if ($this->status($nama) === 'antri') {
            $this->antrean->remove($nama);
            return null;
        }
        $this->peserta = array_values(array_diff($this->peserta, [$nama]));

        if (!$this->antrean->isEmpty()) {
            $naik = $this->antrean->dequeue();   // FIFO
            $this->peserta[] = $naik;
            return $naik;
        }
        return null;
    }
}
