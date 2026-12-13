# Pertemuan 10 • Pengelolaan kelas sekolah

## Narasi kebutuhan

Pada awal semester, bagian administrasi sekolah menerima daftar siswa baru dan membagi mereka ke dalam kelas. Selama ini, wali kelas menyalin nama siswa dari beberapa lembar kerja. Ketika seorang siswa pindah kelas, jumlah siswa yang tercatat kadang berbeda dari jumlah nama pada daftar hadir. Sekolah membutuhkan aplikasi sederhana agar kedua informasi tersebut berasal dari daftar yang sama.

Petugas dapat membuat kelas meskipun belum ada siswa yang terdaftar. Setiap kelas memiliki nama, sedangkan setiap siswa memiliki nomor induk siswa (NIS) dan nama. Petugas menambahkan siswa yang sudah tercatat ke kelas tujuan. Dalam satu semester, setiap siswa terdaftar di satu kelas. Data siswa tetap dapat digunakan saat kelas lama dibubarkan.

Sebelum mengajar, guru dapat mengetahui jumlah siswa di kelas. Wali kelas juga dapat melihat rekap nama sesuai urutan pendaftaran. Sebagai contoh, ketika Andi dan Siti ditambahkan ke kelas X A, sistem menampilkan dua siswa dengan urutan Andi lalu Siti.

## Analisis kata benda (noun analysis)

| Kata benda dalam narasi | Keputusan | Alasan |
|---|---|---|
| Siswa | Kelas Siswa | Menyimpan NIS dan mewarisi nama. |
| Guru | Kelas Guru | Menggunakan jumlah siswa saat mengajar. |
| Wali kelas | Kelas WaliKelas | Guru dengan tugas tambahan membuat rekap. |
| Kelas | Kelas Kelas | Menampung objek siswa dan menghitung jumlahnya. |
| Siswa dan guru | Kelas abstrak Orang | Keduanya mempunyai nama dan operasi getNama(). |
| Pengajar | Interface Pengajar | Kontrak ajar() diturunkan dari kegiatan mengajar. |
| Nama, NIS | Atribut | Nilai yang menjelaskan identitas. NIS bertipe string agar nol di depan tetap tersimpan. |
| Jumlah siswa, rekap nama | Hasil operasi | Dihitung dari daftar siswa agar tidak ada data rangkap. |
| Petugas administrasi | Aktor | Mengoperasikan aplikasi. Akun petugas belum diperlukan. |
| Semester, sekolah, lembar kerja | Konteks | Tidak dikelola sebagai objek pada versi awal. |

