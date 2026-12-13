<?php

abstract class Orang
{
    private string $nama;

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Siswa extends Orang
{
    private string $nis;

    public function __construct(string $nis, string $nama)
    {
        parent::__construct($nama);
        $this->nis = $nis;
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

interface Pengajar
{
    public function ajar(Kelas $kelas): string;
}

class Guru extends Orang implements Pengajar
{
    public function ajar(Kelas $kelas): string
    {
        return $this->getNama() . ' mengajar ' . $kelas->jumlahSiswa() . ' siswa.';
    }
}

class WaliKelas extends Guru
{
    public function rekap(Kelas $kelas): array
    {
        return $kelas->daftarNama();
    }
}
