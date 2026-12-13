<?php
$editor = ($argv[1] ?? '') === 'editor';
require_once __DIR__ . ($editor ? '/editor/Praktikum.php' : '/src/Lab10.php');

function cek(bool $sesuai, string $label): void
{
    if (!$sesuai) {
        throw new RuntimeException($label);
    }
    echo "OK - $label", PHP_EOL;
}

$kelas = new Kelas('X A');
cek($kelas->jumlahSiswa() === 0 && $kelas->daftarNama() === [], 'Kelas kosong');
$metode = new ReflectionMethod(Kelas::class, 'tambahSiswa');
cek((string) $metode->getParameters()[0]->getType() === 'Siswa', 'Parameter bertipe Siswa');
$andi = new Siswa('001', 'Andi');
$kelas->tambahSiswa($andi);
cek($kelas->daftarNama() === ['Andi'], 'Nama siswa pertama');
$kelas->tambahSiswa(new Siswa('002', 'Siti'));
cek($kelas->jumlahSiswa() === 2, 'Jumlah dua siswa');
if ($editor) {
    cek($kelas->daftarNama() === ['Andi', 'Siti'], 'Daftar sesuai urutan');
} else {
    $wali = new WaliKelas('Bu Rina');
    cek($wali instanceof Pengajar && $wali->rekap($kelas) === ['Andi', 'Siti'], 'Rekap sesuai urutan');
}
unset($kelas);
cek($andi->getNama() === 'Andi', 'Siswa tetap ada setelah objek kelas dilepas');
