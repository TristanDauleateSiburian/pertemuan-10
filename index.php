<?php
require_once __DIR__ . '/src/Lab10.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}
$kelas = new Kelas('X A');
$kelas->tambahSiswa(new Siswa('001', 'Andi'));
$kelas->tambahSiswa(new Siswa('002', 'Siti'));
$wali = new WaliKelas('Bu Rina');

echo "Kelas X A", PHP_EOL;
echo $wali->ajar($kelas), PHP_EOL;
echo 'Daftar nama: ', implode(', ', $wali->rekap($kelas)), PHP_EOL;
