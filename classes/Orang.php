<?php
/** Class induk */
class Orang
{
    protected string $nama;   // protected = encapsulation

    public function __construct(string $nama) { $this->nama = $nama; }
    public function getNama(): string { return $this->nama; }
    public function peran(): string   { return 'Pengunjung'; }
}

/** Class anak: mewarisi Orang (inheritance) */
class Relawan extends Orang
{
    private int $jam;

    public function __construct(string $nama, int $jam = 0)
    {
        parent::__construct($nama);
        $this->jam = $jam;
    }

    public function getJam(): int { return $this->jam; }

    // override method induk
    public function peran(): string { return 'Relawan'; }

    // pengkondisian
    public function getLevel(): string
    {
        if ($this->jam > 50) return 'Inspiratif';
        if ($this->jam > 10) return 'Aktif';
        return 'Pemula';
    }
}
