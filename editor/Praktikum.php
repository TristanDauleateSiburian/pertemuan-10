<?php

class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    private string $nama;
    private array $siswa = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->siswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->siswa);
    }

    public function daftarNama(): array
    {
        $nama = [];
        foreach ($this->siswa as $s) {
            $nama[] = $s->getNama();
        }
        return $nama;
    }
}
