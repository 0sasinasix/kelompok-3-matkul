# Ekstraksi teks ? SRS Sistem Antrean Poliklinik dan Farmasi Klinik UNISA

<!-- Halaman 1 -->

Kelompok 7
ANALISIS KEBUTUHAN DAN PERANCANGAN SISTEM INFORMASI
MANAJEMEN KLINIK UNISA
Sistem Antrean Pasien dan Antrean Pengambilan Obat
Dosen Pengampu:
Zahra Arwananingtyas, S.Kom., M.Cs.
Dr. Arizona Firdonsyah, S.Kom., M.Kom.
Disusun oleh:
Panji Kurniawan Lidjo 2511501004
Brilliana Candra Dewi Viola 2511501011
Ananda Dwi Ditya Sahputra 2511501020
Dinda Shafa Nalaratih 2511501028
Moh. Haedir Alimuddin 2511501035
Hanif Nur Faiz 2511501043
Andre Galang 2511501051
Roni Setiawan 2511507001
Program Studi Teknologi Informasi
Universitas ‘Aisyiyah Yogyakarta
2026/2027
1

<!-- Halaman 2 -->

DAFTAR ISI
BAB I PENDAHULUAN..................................................................................................................................3
1.1. Tujuan Penulisan Dokumen...................................................................................................................3
1.2. Daftar Istilah..........................................................................................................................................3
1.3. Referensi................................................................................................................................................4
1.4. Team Charter......................................................................................................................................... 4
1.5. Project Plan............................................................................................................................................5
1.6. Komunikasi dan Tools Project.............................................................................................................. 5
1.7. Deskripsi Umum Dokumen...................................................................................................................5
BAB II ANALISIS KEBUTUHAN UMUM SISTEM...................................................................................6
2.1. Deskripsi Umum Sistem........................................................................................................................6
2.2. Ruang Lingkup Masalah........................................................................................................................6
2.3. Karakteristik Pengguna..........................................................................................................................6
2.4. User Stories............................................................................................................................................7
2.5. Kebutuhan Data..................................................................................................................................... 8
2.6. Kebutuhan Fungsional Sistem...............................................................................................................9
2.7. Kebutuhan Non-Fungsional Sistem.....................................................................................................15
2.8. Asumsi.................................................................................................................................................16
2.9. Batasan Sistem.....................................................................................................................................16
BAB III PERMODELAN DATA DAN ANALISIS SISTEM.....................................................................18
3.1. Use Case Diagram & Keterangan Use Case........................................................................................18
3.2. Activity Diagram & Deskripsi Alur Proses.........................................................................................19
3.3. Sequence Diagram...............................................................................................................................20
3.4. Class Diagram & Deskripsi Kelas.......................................................................................................22
3.5. Entity Relationship Diagram (ERD) & Deskripsi Entitas...................................................................23
BAB IV RANCANGAN ANTARMUKA DAN PROTOTIPE....................................................................25
4.1. Spesifikasi Antarmuka & Rancangan Layar.......................................................................................25
4.2. Prototipe...............................................................................................................................................25
BAB V EVALUASI DAN MITIGASI RISIKO IMPLEMENTASI...........................................................26
5.1. Evaluasi Kesiapan Teknis....................................................................................................................26
5.2. Mitigasi Risiko Operasional................................................................................................................ 26
5.3. Matriks Skenario UAT........................................................................................................................26
2

<!-- Halaman 3 -->

BAB I PENDAHULUAN
1.1. Tujuan Penulisan Dokumen
Dokumen Software Requirement Specification (SRS) ini bertujuan untuk mendefinisikan kebutuhan perangkat 
lunak Sistem Manajemen Antrean Pasien Poliklinik dan Pengambilan Obat secara terperinci, sistematis, dan 
terukur.  Dokumen  ini  mengatur  ruang  lingkup  sistem,  arsitektur  transisi  status  antrean  digital  tunggal, 
kebutuhan fungsional maupun non-fungsional, pemodelan data, serta batasan sistem yang dijadikan dasar 
utama dalam pengembangan perangkat lunak. Dokumen ini digunakan sebagai acuan bersama bagi tim 
pengembang (developer), analis sistem, pemangku kepentingan manajemen Klinik UNISA / DSM, serta 
pengguna operasional (petugas registrasi, perawat TTV, dokter poliklinik, apoteker farmasi, dan admin klinik) 
dalam proses perancangan, implementasi, pengujian (User Acceptance Testing), dan evaluasi sistem guna 
meminimalkan risiko kesalahan interpretasi selama siklus pengembangan.
1.2. Daftar Istilah
Tabel berikut mendefinisikan istilah teknis dan domain operasional klinis yang digunakan dalam dokumen 
SRS ini:
Istilah & Singkatan Keterangan
SRS Software Requirements Specification, dokumen spesifikasi daftar kebutuhan perangkat 
lunak secara terstruktur dan terukur.
Nomor Antrean Tunggal Satu nomor antrean digital unik yang diterbitkan setelah TTV tersimpan dan dipakai 
pasien secara berkelanjutan hingga kunjungan selesai. Nomor tidak diterbitkan ulang di 
tahap layanan berikutnya.
Kode Status Numerik Variabel numerik (1 hingga 9) pada basis data yang mengendalikan posisi tahap 
layanan dan status antrean pasien secara real-time.
Kunjungan tanpa nomor Data kunjungan yang sudah diterima sistem tetapi TTV belum tersimpan. Belum 
memiliki nomor dan kode status, tidak tampil di dashboard maupun layar TV, dan tidak 
dapat dipanggil.
TTV Tanda-Tanda Vital, pemeriksaan klinis awal (tekanan darah, suhu tubuh, denyut nadi, 
dsb.) yang berfungsi sebagai indikator validasi kehadiran pasien sebelum dapat 
dipanggil dokter.
Sesi Periode praktik satu dokter pada satu hari. Sesi dibuka otomatis sesuai jam mulai 
praktik dan ditutup otomatis pada jam selesai praktik ditambah tenggang 30 menit.
Penghitung panggilan Jumlah panggilan untuk satu episode status 7, termasuk panggilan pertama. Batas 
maksimal tiga.
Antrean audio Satu antrean global yang menampung seluruh pengumuman audio dari semua poli dan 
farmasi, diputar satu per satu dengan jeda minimal 3 detik.
Masukan Lagi Tombol pada Dashboard Pendaftaran untuk memasukkan kembali pasien berstatus 8 ke 
antrean aktif setelah pasien melapor dan struknya dicocokkan.
Penutupan paksa Penutupan seluruh sesi yang masih terbuka pada pukul 23.59 WIB, yang juga 
mengubah pasien berstatus 7 menjadi status 9.
E-Resep Resep obat elektronik yang diinput oleh dokter pada Dashboard Dokter dan diteruskan 
ke antrean farmasi sebagai kunjungan berresep.
Dynamic Display Layar TV ruang tunggu terpadu berformat split-screen (display-only) yang 
menampilkan antrean seluruh poliklinik aktif dan status penyiapan obat farmasi secara 
real-time.
Role-based Access Mekanisme pembatasan hak akses dan otoritas aksi antarmuka berdasarkan peran 
pengguna (Registrasi, Dokter, Farmasi, Kasir, dan Admin).
ERD Entity Relationship Diagram, diagram yang menggambarkan relasi antar entitas dan 
atribut pada basis data sistem.
3

<!-- Halaman 4 -->

Istilah & Singkatan Keterangan
Use Case Diagram Diagram yang menggambarkan aktor, fungsionalitas sistem, serta interaksi antara 
keduanya.
Activity Diagram Diagram yang menggambarkan alur kerja (workflow) dan logika percabangan aktivitas 
dari awal hingga akhir proses bisnis.
Sequence Diagram Diagram yang menggambarkan urutan pesan antara aktor dan komponen sistem dalam 
satu skenario.
Class Diagram Diagram struktur berorientasi objek yang menampilkan kelas, atribut, metode, dan 
hubungan antar kelas.
User Stories Deskripsi singkat kebutuhan fungsional yang dituliskan dari sudut pandang masing-
masing peran pengguna sistem.
1.3. Referensi
Dokumen-dokumen yang digunakan sebagai referensi dalam penyusunan SRS ini adalah sebagai berikut:
1. IEEE Std 830-1993, IEEE Recommended Practice for Software Requirements Specifications.
2. Panduan Penggunaan dan Pengisian Spesifikasi Kebutuhan Perangkat Lunak (SKPL/SRS), Jurusan Teknik 
Informatika, ITS Surabaya.
3.  Dokumen  Software  Requirement  Specification  Platform  Mentorship  Alumni-Mahasiswa  (Mentorize), 
Program Studi Teknologi Informasi, Universitas 'Aisyiyah Yogyakarta (Januari 2025), sebagai acuan 
struktur dokumen.
4. Dokumen Spesifikasi Kebutuhan Fungsional (FR-ID) Sistem Antrean Poliklinik dan Pengambilan Obat 
Klinik UNISA / DSM, sebagai acuan awal aturan fungsional dan skema kode status. Rincian fungsional 
pada bagian 2.6 dokumen ini merupakan hasil revisi yang menggantikan rincian FR-ID yang berbeda.
1.4. Team Charter
Tim  proyek  terdiri  dari  beberapa  fungsi  kunci  yang  bekerja  secara  kolaboratif  untuk  memastikan 
pengembangan sistem berjalan efektif sesuai standar kualitas klinik:
Nama Anggota & NIM Peran Utama Tanggung Jawab Kunci
Dinda Shafa Nalaratih 
(2511501028)
Project Manager Mengarahkan jalannya proyek, menyusun jadwal kerja, 
menjaga koordinasi antar anggota tim, serta memimpin 
komunikasi validasi kebutuhan bersama pihak Klinik 
UNISA.
Brilliana Candra Dewi Viola 
(2511501011)
Requirements/Business 
Analyst
Mengidentifikasi stakeholder, masalah, proses bisnis, 
kebutuhan, dan prioritas.
Hanif Nur Faiz (2511501043); 
Roni Setiawan (2511507001)
System Analyst Merancang struktur data dan memodelkan perilaku sistem ke 
dalam Use Case Diagram, Activity Diagram, Sequence 
Diagram, Class Diagram, dan skenario sistem.
Panji Kurniawan Lidjo 
(2511501004); Andre Galang 
(2511501051)
Data/Integration Analyst Merancang entitas, aliran data, skema integrasi, dan analisis 
risiko privasi serta ERD yang konsisten dengan kebutuhan 
fungsional.
Ananda Dwi Ditya Sahputra 
(2511501020); Moh. Haedir 
Alimuddin (2511501035)
UI/UX Designer Merancang antarmuka Antrean, layar TV Farmasi, serta 
layar Dynamic Display ruang tunggu yang ringkas dan 
berkontras tinggi.
Brilliana Candra Dewi Viola 
(2511501011)
Evaluator/Quality 
Reviewer
Mengelola dokumentasi formal proyek (Team Charter, 
Project Plan, Laporan Wawancara, dan SRS) agar tersusun 
rapi, konsisten, dan sesuai standar penulisan.
4

<!-- Halaman 5 -->

1.5. Project Plan
Rencana pelaksanaan analisis, perancangan, hingga finalisasi spesifikasi sistem dibagi ke dalam lima tahapan 
utama:
Tahapan Target Waktu Output Utama
Tahap 1: Inisiasi Proyek & 
Observasi Alur Klinik
Minggu ke-1 Team Charter, Project Plan, dan pemetaan alur layanan Klinik 
UNISA/DSM.
Tahap 2: Rekayasa Kebutuhan 
(Requirement Engineering)
Minggu ke-2 Daftar User Stories, tabel Functional Requirements (FR-01 s.d. 
FR-13), dan aturan State Machine status 1–9.
Tahap 3: Pemodelan Analisis & 
Basis Data
Minggu ke-3 Diagram UML (Use Case, Activity, Sequence, Class) dan Entity 
Relationship Diagram (ERD) yang tervalidasi.
Tahap 4: Perancangan Antarmuka & 
Prototipe
Minggu ke-4 Wireframe, desain UI multi-dashboard, Dynamic Display, serta 
laporan User Acceptance Testing (UAT).
Tahap 5: Finalisasi Spesifikasi & 
Evaluasi
Minggu ke-5 Dokumen SRS final yang siap diserahkan kepada tim 
pengembangan dan manajemen klinik.
1.6. Komunikasi dan Tools Project
Kebutuhan Alat / Platform
Dokumentasi & Spesifikasi Microsoft Word (.docx), Google Docs & Google Drive
Desain UI/UX & Prototipe Figma
Pemodelan Diagram (UML & ERD) Draw.io / PlantUML
Komunikasi Tim WhatsApp & tatap muka
1.7. Deskripsi Umum Dokumen
Dokumen SRS ini disusun secara sistematis dalam lima bab utama dengan perincian sebagai berikut:
•  Bab 1 Pendahuluan: memuat tujuan penulisan dokumen, daftar istilah teknis dan operasional klinis, 
referensi standar, struktur tim, rencana kerja, serta perangkat pengembangan.
•  Bab 2 Analisis Kebutuhan Umum Sistem: menguraikan deskripsi sistem, ruang lingkup masalah, 
karakteristik pengguna berbasis peran, user stories, kebutuhan data, kebutuhan fungsional (FR-01 s.d. FR-
13) beserta skema kode status numerik (1–9), kebutuhan non-fungsional, asumsi, dan batasan sistem.
•  Bab 3 Permodelan Data dan Analisis Sistem: menyajikan pemodelan perilaku dan struktur sistem melalui 
Use Case, Activity, Sequence, Class Diagram, dan Entity Relationship Diagram (ERD), yang dirinci dalam 
bentuk tabel.
•  Bab 4 Rancangan Antarmuka dan Prototipe: menjabarkan rancangan tampilan setiap dashboard, struk 
antrean, dan layar TV Dynamic Display.
•  Bab 5 Evaluasi dan Mitigasi Risiko Implementasi: berisi evaluasi kesiapan teknis, mitigasi risiko 
operasional, dan matriks skenario pengujian UAT di lingkungan klinik.
5

<!-- Halaman 6 -->

BAB II ANALISIS KEBUTUHAN UMUM SISTEM
2.1. Deskripsi Umum Sistem
Sistem Manajemen Antrean Pasien Poliklinik dan Pengambilan Obat merupakan perangkat lunak terintegrasi 
berbasis web yang dirancang untuk mengatur antrean pelayanan rawat jalan di Klinik UNISA / DSM. Sistem 
ini menerapkan konsep Satu Nomor Antrean Digital Tunggal (Single Queue Number) yang berlaku sejak 
nomor terbit setelah TTV tersimpan hingga kunjungan selesai, tanpa penerbitan nomor baru di setiap tahap 
layanan. Setiap perpindahan tahap pelayanan dikendalikan melalui pembaruan Kode Status Numerik (1 sampai 
9) pada basis data terpusat.
Ketika TTV pasien tersimpan pada proses pendaftaran, sistem menerbitkan nomor, membuat data struk untuk 
dicetak petugas registrasi, dan memasukkan pasien ke daftar aktif Dashboard Dokter sesuai urutan waktu TTV. 
Dokter memanggil pasien paling depan melalui tombol Panggil, yang dapat ditekan hingga tiga kali. Jika 
pasien tetap tidak hadir setelah tiga panggilan, dokter menekan Lewati. Petugas registrasi dapat memasukkan 
kembali pasien terlewat satu kali per kunjungan. Setelah pemeriksaan selesai, kunjungan diteruskan ke tahap 
pembayaran. Pasien berresep masuk ke antrean farmasi setelah pembayaran lunas, dan apoteker memanggil 
pasien ke loket obat untuk penyerahan yang sekaligus menutup kunjungan.
Seluruh  progres  ditampilkan  secara  real-time  pada  layar  TV  ruang  tunggu  terpadu  (Dynamic  Display) 
berformat split-screen. Setiap pengumuman audio diputar satu per satu dengan jeda minimal tiga detik.
2.2. Ruang Lingkup Masalah
Sistem ini mencakup lima domain fungsional utama dalam operasional pelayanan rawat jalan klinik:
1. Penerbitan Nomor Antrean Tunggal dan Struk: menerbitkan satu nomor unik setelah TTV tersimpan, 
membuat data struk, serta mendukung cetak dan cetak ulang struk oleh petugas registrasi.
2. Pengelolaan Antrean Poliklinik: mengatur sesi dokter, pemanggilan dengan batas tiga panggilan, pasien 
terlewat, pemasukan kembali pasien terlewat, dan penutupan sesi.
3. Pengelolaan Antrean Pengambilan Obat: mengatur jalur pasien setelah pembayaran lunas, status obat siap, 
pemanggilan ke loket farmasi, dan verifikasi penyerahan obat yang menutup kunjungan.
4. Layar TV dan Antrean Audio: menyajikan antrean seluruh poliklinik aktif dan panel farmasi pada satu layar 
display-only, serta mengatur pengumuman audio secara berurutan.
5. Riwayat Status dan Panggilan: mencatat setiap perubahan status, panggilan, pemasukan kembali pasien, 
cetak ulang struk, dan penutupan sesi dalam log yang tidak dapat diubah.
Di luar lingkup sistem ini adalah proses penjadwalan dokter, pencatatan rekam medis dan pemeriksaan klinis, 
penyiapan obat, serta pembayaran dan verifikasi jaminan. Sistem hanya menerima data dan sinyal yang 
diperlukan dari proses tersebut sebagai pemicu perubahan status, dan tidak memproses atau mengubah data 
proses tersebut.
2.3. Karakteristik Pengguna
Sistem  menerapkan  kontrol  akses  berbasis  peran  (Role-Based  Access  Control)  untuk  enam  kelompok 
pengguna operasional:
Kategori Pengguna Tugas Operasional Hak Akses Sistem
Petugas Pendaftaran / 
Registrasi & Perawat TTV
Mendaftarkan kunjungan pasien, memilih poli 
dan dokter sesuai jadwal aktif, menginput jenis 
jaminan dan hasil pemeriksaan TTV, mencetak 
dan mencetak ulang struk, serta memantau 
antrean.
Akses Dashboard Pendaftaran secara view-
only untuk antrean aktif (status 1 dan 7) dan 
daftar terlewat (status 8). Dapat mencetak 
dan mencetak ulang struk, serta menekan 
Masukan Lagi pada pasien terlewat. Tidak 
memiliki tombol pemanggilan.
6

<!-- Halaman 7 -->

Kategori Pengguna Tugas Operasional Hak Akses Sistem
Dokter Poliklinik Memantau daftar pasien yang telah bernomor, 
memanggil pasien dan memanggil ulang, 
melewati pasien yang tidak hadir, menginput e-
resep, dan menyelesaikan pemeriksaan.
Akses penuh Dashboard Dokter pada sesi 
dan poli aktif: tombol Panggil dengan 
penghitung 1/3, 2/3, dan 3/3, tombol 
Lewati, serta Selesai / Simpan. Tidak dapat 
memasukkan kembali pasien terlewat.
Apoteker / Petugas 
Farmasi
Memantau antrean obat (status 3, 4, dan 5), 
memanggil pasien ke loket obat, dan 
memverifikasi struk saat penyerahan obat.
Akses Dashboard Farmasi: tombol Panggil 
ke Loket untuk status 4 dan konfirmasi 
penyerahan untuk status 5.
Petugas Kasir Memproses pembayaran dan verifikasi jaminan 
di luar lingkup sistem ini.
Tidak memiliki akses ke Sistem Antrean. 
Status lunas diterima sistem sebagai sinyal.
Admin Klinik Mengelola parameter konfigurasi antrean, yaitu 
kapasitas nomor per poli per hari, jeda audio, 
dan tenggang penutupan sesi.
Akses menu konfigurasi. Tidak memiliki 
hak pemanggilan pasien.
Pasien / Pengunjung 
Ruang Tunggu
Menerima struk nomor antrean, memantau 
urutan panggilan dan status obat melalui layar 
TV, serta menunjukkan struk saat pembayaran 
dan pengambilan obat.
Akses informasi publik display-only pada 
layar TV Dynamic Display ruang tunggu, 
tanpa interaksi input.
2.4. User Stories
2.4.1. Petugas Registrasi & Perawat TTV
•  Penerbitan Nomor dan Struk (FR-01): Sebagai petugas registrasi, saya ingin sistem menerbitkan satu 
nomor antrean dan membuat struk setelah TTV pasien tersimpan, sehingga pasien memakai nomor yang 
sama sampai kunjungan selesai.
•  Cetak Ulang Struk (FR-01, FR-13): Sebagai petugas registrasi, saya ingin mencetak ulang struk dengan 
nomor yang sama jika struk rusak atau hilang, sehingga pasien tidak kehilangan nomornya.
•  Masukan Lagi Pasien Terlewat (FR-05): Sebagai petugas registrasi, saya ingin memasukkan kembali 
pasien terlewat setelah ia melapor dan struknya cocok, sehingga pasien tetap dilayani tanpa nomor baru.
•  Pemantauan Antrean (FR-04, FR-05): Sebagai petugas registrasi, saya ingin melihat daftar antrean aktif 
dan daftar terlewat secara view-only, sehingga saya dapat menjawab pertanyaan pasien tanpa mengganggu 
pemanggilan dokter.
•  Pendaftaran Ulang Status 9 (FR-06): Sebagai petugas registrasi, saya ingin mendaftarkan ulang pasien 
berstatus 9 sebagai kunjungan baru dengan TTV dan nomor baru, sehingga pasien yang tidak sempat 
dilayani tetap dapat berobat.
2.4.2. Dokter Poliklinik
•  Pemantauan Antrean dan TTV (FR-02): Sebagai dokter, saya ingin melihat daftar pasien berstatus 1 dan 
rincian TTV pada sesi saya, sehingga saya dapat memahami kondisi pasien sebelum memanggil.
•  Pemanggilan Pasien (FR-02): Sebagai dokter, saya ingin menekan Panggil untuk pasien paling depan, 
sehingga nomor, nama dokter, dan poli terdengar serta tampil di ruang tunggu.
•  Panggilan Ulang (FR-03): Sebagai dokter, saya ingin menekan Panggil hingga tiga kali, sehingga pasien 
mendapat kesempatan hadir secara tertib.
•  Melewati Pasien (FR-04): Sebagai dokter, saya ingin menekan Lewati setelah tiga panggilan, sehingga 
antrean tidak tertahan oleh pasien yang tidak hadir.
•  Penyelesaian Pemeriksaan (FR-07): Sebagai dokter, saya ingin menekan Selesai / Simpan setelah rekam 
pemeriksaan tersimpan, sehingga pasien langsung masuk tahap pembayaran tanpa nomor baru.
7

<!-- Halaman 8 -->

•  Sesi Otomatis (FR-06): Sebagai dokter, saya ingin sesi saya dibuka dan ditutup sesuai jadwal praktik, 
sehingga saya tidak perlu mengoperasikan penutupan sesi.
2.4.3. Apoteker / Petugas Farmasi
•  Pemantauan Antrean Obat (FR-08, FR-09): Sebagai apoteker, saya ingin melihat pasien berresep yang 
sedang disiapkan dan yang siap diambil, sehingga tim farmasi dapat mengatur penyiapan obat.
•  Panggil ke Loket (FR-10): Sebagai apoteker, saya ingin menekan Panggil ke Loket untuk pasien berstatus 
4, sehingga pasien dipanggil ke loket farmasi melalui pengumuman audio.
•  Verifikasi Penyerahan (FR-11): Sebagai apoteker, saya ingin mencocokkan nomor pada struk sebelum 
menyerahkan obat, sehingga kunjungan tertutup dengan benar.
2.4.4. Petugas Kasir & Admin Klinik
•  Status Pembayaran (FR-08): Sebagai petugas kasir, saya ingin pembayaran lunas tercatat pada nomor 
antrean yang tepat, sehingga pasien berresep dapat melanjutkan ke farmasi.
•  Konfigurasi Antrean (NFR-09, NFR-10): Sebagai admin klinik, saya ingin mengubah kapasitas nomor 
per poli, jeda audio, dan tenggang penutupan sesi, sehingga parameter sesuai kebijakan klinik tanpa 
perubahan kode program.
2.4.5. Pasien / Pengunjung Ruang Tunggu
•  Informasi Antrean (FR-12): Sebagai pasien, saya ingin melihat di layar TV nomor yang sedang dipanggil 
beserta dokter dan poli, antrean berikutnya per poli, serta status obat, sehingga saya tahu giliran saya dan 
tidak keliru saat ada panggilan paralel.
2.4.6. Sistem (Komponen Otomatis)
•  Sinkronisasi Layar dan Audio (FR-12): Sebagai sistem, saya ingin memperbarui layar dan memutar 
pengumuman sesuai urutan waktu tekan, sehingga nomor di layar selalu sama dengan nomor yang 
terdengar.
•   Riwayat  Status  (FR-13): Sebagai  sistem,  saya  ingin  mencatat  setiap  perubahan  status,  panggilan, 
pemasukan kembali, cetak ulang struk, dan penutupan sesi beserta waktu dan aktornya, sehingga jejak 
audit kunjungan lengkap.
2.5. Kebutuhan Data
Untuk mendukung integritas siklus nomor antrean tunggal, sistem menyimpan dan mengelola tujuh kelompok 
entitas data utama:
1. Data Pengguna, Otoritas, & Konfigurasi: ID pengguna, nama lengkap, inisial (khusus dokter), kredensial 
login terenkripsi, peran (Registrasi, Dokter, Farmasi, Kasir, Admin), status aktif akun, serta parameter 
konfigurasi antrean (kapasitas nomor per poli per hari, jeda audio, dan tenggang penutupan sesi).
2. Data Poliklinik, Dokter, & Sesi: kode poli (Poli Umum, Fisioterapi, Poli Gigi, dan poli tambahan), ID dokter, 
nama lengkap dan inisial dokter, tanggal praktik, jam mulai dan selesai praktik dari jadwal dokter aktif, 
status sesi (terbuka, tertunda, atau ditutup), dan waktu penutupan terjadwal.
3. Data Kunjungan & Nomor Antrean Tunggal: ID kunjungan, nomor rekam medis atau identitas pasien, 
nomor antrean tunggal harian (kosong bila belum terbit), poli tujuan, dokter tujuan, jenis jaminan (Umum, 
BPJS, Civitas UNISA), waktu pendaftaran, waktu TTV tersimpan, kode status terkini (1–9), penghitung 
panggilan (0–3), jumlah cetak struk, dan penanda pemasukan kembali.
4. Data TTV: keterkaitan dengan ID kunjungan, tekanan darah, denyut nadi, suhu tubuh, laju pernapasan, berat 
dan tinggi badan, keluhan awal, petugas penginput, dan timestamp validasi kehadiran. Data ini hanya 
dibaca untuk ditampilkan di Dashboard Dokter.
8

<!-- Halaman 9 -->

5. Indikator Pemeriksaan & Resep: ID kunjungan, indikator ada atau tidaknya resep, dan status rekam 
pemeriksaan tersimpan. Catatan klinis dokter tidak disimpan oleh sistem ini.
6. Sinyal Pembayaran & Farmasi: ID kunjungan, status pembayaran lunas beserta waktu sinyal diterima, dan 
status obat siap beserta waktu sinyal diterima. Rincian biaya dan transaksi tidak disimpan oleh sistem ini.
7. Data Log Transisi dan Panggilan (Audit Trail): riwayat setiap perubahan kode status (1–9), setiap panggilan 
beserta penghitungnya, setiap cetak ulang struk, setiap pemasukan kembali, setiap penutupan sesi, dan 
setiap kegagalan audio, beserta waktu, pemicu, dan aktor yang mengeksekusi aksi.
2.6. Kebutuhan Fungsional Sistem
Bagian ini memuat kebutuhan fungsional Sistem Antrean. Sinyal dari luar sistem hanya dijadikan pemicu, dan 
datanya tidak diproses atau diubah oleh Sistem Antrean. Istilah yang digunakan dijelaskan pada Daftar Istilah 
(1.2). Pasien aktif adalah pasien berstatus 1 atau 7 pada sesi yang sedang terbuka.
2.6.1. Sinyal Masuk dan Keluaran Sistem Antrean
Tabel berikut mencatat data dan sinyal yang diterima sebagai pemicu serta keluaran yang disediakan Sistem 
Antrean.
Arah Sinyal atau Keluaran Kondisi dan Keterangan Dipakai pada
Masuk ID kunjungan dan data kunjungan (poli, 
dokter tujuan, jenis jaminan)
Disimpan sebagai kunjungan tanpa nomor 
antrean. Belum menerbitkan nomor.
FR-01
Masuk TTV tersimpan untuk ID kunjungan Diterima sebagai sinyal terpisah, selalu setelah 
data kunjungan.
FR-01
Masuk Rekam pemeriksaan tersimpan beserta 
indikator ada atau tidaknya resep
Per ID kunjungan. Dibutuhkan untuk tombol 
Selesai / Simpan.
FR-07, FR-08
Masuk Rincian TTV per ID kunjungan Hanya dibaca untuk ditampilkan di Dashboard 
Dokter.
Tampilan (4.1)
Masuk Jadwal dokter aktif harian, termasuk 
jam mulai dan jam selesai praktik
Dibaca untuk membuka dan menutup sesi 
otomatis. Tidak diubah oleh Sistem Antrean.
FR-06
Masuk Sinyal obat selesai disiapkan Per ID kunjungan. FR-09
Masuk Sinyal pembayaran lunas Per ID kunjungan. FR-08
Keluar Data struk antrean Dibuat Sistem Antrean setelah nomor terbit. 
Memuat nomor, poli, dokter tujuan, ID 
kunjungan, dan waktu terbit. Dicetak oleh 
petugas registrasi, dapat dicetak ulang dengan 
nomor yang sama.
FR-01
Keluar Daftar kunjungan berstatus 2 Tersedia untuk dibaca. FR-07
Keluar Daftar kunjungan berstatus 3 Tersedia untuk dibaca. FR-08
2.6.2. Skema Nomor Antrean Tunggal dan Pemetaan Kode Status (1–9)
Seluruh perpindahan tahapan pelayanan dikendalikan oleh state machine kode status numerik pada basis data. 
Kode 0 tidak digunakan karena nomor hanya terbit setelah TTV tersimpan. Kunjungan tanpa TTV tidak 
memiliki nomor dan tidak masuk antrean.
Kode Nama Status Tahap Layanan Pemicu Transisi dan Keterangan Operasional
1 Menunggu Poli (TTV 
Terisi)
Poliklinik TTV tersimpan dan nomor terbit. Data struk dibuat untuk 
dicetak. Masuk daftar aktif Dashboard Dokter sesuai waktu 
TTV tersimpan.
2 Menunggu Pembayaran Kasir Dokter menekan Selesai / Simpan dari status 7. Berlaku untuk 
pasien berresep maupun pasien tanpa obat.
9

<!-- Halaman 10 -->

Kode Nama Status Tahap Layanan Pemicu Transisi dan Keterangan Operasional
3 Lunas, Menunggu 
Penyiapan Obat
Farmasi Sinyal pembayaran lunas diterima untuk pasien berresep. 
Belum dapat dipanggil ke loket.
4 Obat Siap Diambil Farmasi Sinyal obat selesai disiapkan diterima untuk ID kunjungan 
tersebut.
5 Dipanggil ke Loket Obat Farmasi Apoteker menekan Panggil ke Loket sekali. Tidak ada 
panggilan ulang. Nomor tetap berstatus 5 sampai obat 
diserahkan.
6 Selesai Penutupan Obat diserahkan (dari status 5), atau pembayaran lunas untuk 
pasien tanpa obat (dari status 2).
7 Sedang Dipanggil 
Dokter
Poliklinik Dokter menekan Panggil untuk pasien paling depan berstatus 1. 
Penghitung panggilan naik sampai 3/3. Hanya satu pasien 
berstatus 7 per poli pada satu waktu.
8 Terlewat Poliklinik Setelah penghitung mencapai 3/3, tombol Lewati aktif dan 
dokter menekannya. Tampil di daftar terlewat dan 
disembunyikan dari layar TV.
9 Ditutup, Tidak Dilayani Poliklinik Status 1 atau 8 yang masih ada saat sesi ditutup, atau status 7 
yang ditutup paksa. Nomor tidak dipakai lagi. Pasien harus 
didaftarkan ulang sebagai kunjungan baru.
Urutan transisi yang berlaku:
Pasien tanpa obat: 1 → 7 → 2 → 6.
Pasien berresep: 1 → 7 → 2 → 3 → 4 → 5 → 6.
Pasien terlewat: 7 → 8. Dari status 8, pasien dapat kembali ke status 1 melalui tombol Masukan Lagi, 
paling banyak sekali per kunjungan, lalu mengulang siklus dari status 7. Jika sesi ditutup sebelum pasien 
dimasukkan lagi, status 8 menjadi 9.
Penutupan sesi: status 1 dan 8 menjadi 9. Status 2 sampai 5 tidak terpengaruh penutupan sesi, karena 
pasien tersebut sudah diperiksa dan berada dalam alur pembayaran atau farmasi.
Status akhir: status 6 dan 9 tidak memiliki transisi keluar.
2.6.3. Matriks Otoritas Aksi
Matriks ini menentukan siapa yang boleh memicu setiap aksi. Kolom sistem menunjukkan perubahan status 
yang terjadi otomatis dari sinyal masuk pada 2.6.1 atau dari aturan waktu.
Aksi Dokter Petugas Registrasi Apoteker Sistem 
Otomatis
Menyimpan kunjungan dan 
TTV (memicu penerbitan 
nomor)
Tidak Ya, saat menyimpan 
kunjungan dan TTV
Tidak Ya, nomor 
terbit setelah 
TTV tersimpan
Membuka sesi Tidak Tidak Tidak Ya, otomatis 
pada jam mulai 
praktik (FR-
06)
Melihat daftar antrean Status 1, 7, dan 8 pada 
sesi dan poli aktif, 
beserta rincian TTV
Status 1 dan 7 (baca saja), 
serta daftar status 8 
dengan tombol Masukan 
Lagi
Status 3, 4, dan 
5
Tidak berlaku
10

<!-- Halaman 11 -->

Aksi Dokter Petugas Registrasi Apoteker Sistem 
Otomatis
Panggil (1 → 7) Ya, pasien paling depan, 
dan tidak ada status 7 di 
poli tersebut
Tidak Tidak Tidak
Panggil ulang (tombol Panggil 
sampai penghitung 3/3)
Ya Tidak Tidak Tidak
Lewati (7 → 8) Ya, hanya setelah 
penghitung 3/3
Tidak Tidak Tidak
Masukan Lagi (8 → 1) Tidak Ya, sekali per kunjungan, 
setelah verifikasi struk, 
saat sesi terbuka
Tidak Tidak
Selesai / Simpan (7 → 2) Ya, hanya setelah rekam 
pemeriksaan tersimpan
Tidak Tidak Tidak
Penutupan sesi (1 atau 8 → 9) Tidak Tidak Tidak Ya, pada jam 
selesai praktik 
ditambah 30 
menit, ditunda 
jika ada status 
7 (FR-06)
Penutupan paksa (7 → 9) Tidak Tidak Tidak Ya, pada pukul 
23.59 WIB 
(FR-06)
Jalur setelah lunas (2 → 3 atau 
6)
Tidak Tidak Tidak Ya, saat sinyal 
pembayaran 
lunas diterima
Obat siap (3 → 4) Tidak Tidak Tidak Ya, saat sinyal 
obat selesai 
disiapkan 
diterima
Panggil ke Loket (4 → 5) Tidak Tidak Ya, sekali Tidak
Konfirmasi penyerahan (5 → 6) Tidak Tidak Ya Tidak
Daftar ulang pasien berstatus 9 Tidak Ya, sebagai kunjungan 
baru dengan TTV baru
Tidak Ya, nomor 
baru 
diterbitkan
Membuat data struk Tidak Tidak Tidak Ya, setelah 
nomor terbit
Mencetak dan mencetak ulang 
struk
Tidak Ya, dengan nomor yang 
sama, dicatat dalam log
Tidak Ya, mencatat 
setiap cetak 
ulang
Tombol Masukan Lagi ditempatkan pada daftar status 8 di Dashboard Pendaftaran. Logikanya berada di Sistem 
Antrean dan tidak memicu pengumuman audio. Setelah berhasil, pasien tampil di daftar antrean aktif pada 
Dashboard Dokter dan Dashboard Pendaftaran.
11

<!-- Halaman 12 -->

2.6.4. Tabel Ringkasan Kebutuhan Fungsional
FR-ID Nama Kebutuhan (FR) Ringkasan Kebutuhan Fungsional
FR-01 Penerbitan Nomor Antrean, Struk, 
dan Cetak Ulang
Menyimpan ID kunjungan sebagai kunjungan tanpa nomor antrean, lalu 
menerbitkan satu nomor unik berstatus 1 setelah sinyal TTV tersimpan 
diterima. Membuat data struk yang dapat dicetak dan dicetak ulang 
dengan nomor yang sama. Format PU-001, direset setiap hari per poli, 
maksimal 100 nomor.
FR-02 Pemanggilan Pasien oleh Dokter Dokter menekan Panggil untuk pasien paling depan berstatus 1 
sehingga status menjadi 7, dengan pengumuman audio. Satu pasien 
berstatus 7 per poli.
FR-03 Panggilan Ulang Pasien Poliklinik Tombol Panggil dipakai ulang untuk pasien berstatus 7 hingga 
penghitung mencapai 3/3, termasuk panggilan pertama.
FR-04 Penanganan Pasien Terlewat Setelah penghitung mencapai 3/3, dokter menekan Lewati sehingga 
status 7 menjadi 8.
FR-05 Masukan Lagi ke Antrean Aktif oleh 
Petugas Registrasi
Status 8 menjadi 1 setelah tombol Masukan Lagi ditekan, pasien 
melapor, dan identitasnya dicocokkan dengan struk. Sekali per 
kunjungan. Tanpa audio.
FR-06 Pembukaan Otomatis dan Penutupan 
Sesi
Sesi dibuka otomatis pada jam mulai praktik dan hanya satu sesi 
terbuka per poli. Sesi ditutup otomatis pada jam selesai praktik 
ditambah 30 menit. Penutupan ditunda jika masih ada status 7, dan 
paling lambat pukul 23.59 WIB.
FR-07 Penyelesaian Pemeriksaan Dokter menekan Selesai / Simpan sehingga status 7 menjadi 2, tanpa 
nomor baru.
FR-08 Penentuan Jalur setelah Pembayaran 
Lunas
Status 2 menjadi 3 (pasien berresep) atau 6 (pasien tanpa obat) 
berdasarkan sinyal pembayaran lunas.
FR-09 Penerimaan Status Obat Siap Status 3 menjadi 4 berdasarkan sinyal obat selesai disiapkan.
FR-10 Pemanggilan Pengambilan Obat ke 
Loket Farmasi
Apoteker menekan Panggil ke Loket sehingga status 4 menjadi 5, 
dengan pengumuman loket farmasi. Sekali, tanpa panggilan ulang.
FR-11 Verifikasi Penyerahan dan 
Penutupan Kunjungan
Status 5 menjadi 6 setelah nomor pada struk dicocokkan dengan data 
kunjungan.
FR-12 Tampilan Layar TV dan Antrean 
Audio
Layar split-screen display-only. Semua pengumuman diputar satu per 
satu dengan jeda minimal 3 detik. Jaminan tidak ditampilkan.
FR-13 Pencatatan Riwayat dan Penolakan 
Sinyal
Log yang hanya bisa ditambah (append-only) untuk setiap perubahan 
status, panggilan, tindakan Masukan Lagi, cetak ulang struk, penutupan 
sesi, penolakan nomor, kegagalan audio, dan sinyal yang ditolak.
2.6.5. Penjabaran Rinci Kebutuhan Fungsional
FR-01 — Penerbitan Nomor Antrean, Struk, dan Cetak Ulang
Sistem Antrean harus menerima ID kunjungan beserta data kunjungan (poli, dokter tujuan, dan jenis jaminan) 
dan menyimpannya sebagai kunjungan tanpa nomor antrean. Kunjungan tersebut tidak memiliki kode status, 
tidak tampil di dashboard maupun layar TV, dan tidak dapat dipanggil sampai nomor terbit. Sistem Antrean 
kemudian menerbitkan satu nomor antrean tunggal berstatus 1 dalam kondisi sinyal TTV tersimpan untuk ID 
kunjungan tersebut sudah diterima. Nomor dibentuk dari kode poli dan nomor urut tiga digit per poli per 
tanggal, misalnya PU-001, dan direset setiap hari. Urutan dihitung per poli, bukan per dokter, sehingga 
pergantian dokter dalam satu poli tidak mereset atau memulai ulang urutan pada hari yang sama (asumsi 8). 
Pasien  berstatus  1  diurutkan  berdasarkan  waktu  TTV  tersimpan.  Setelah  nomor  terbit,  Sistem  Antrean 
membuat  data  struk  yang  memuat  nomor,  poli,  dokter  tujuan,  ID  kunjungan,  dan  waktu  terbit,  lalu 
menyediakannya untuk dicetak oleh petugas registrasi. Sistem Antrean tidak mencetak struk secara langsung. 
Petugas registrasi dapat mencetak ulang struk dengan nomor yang sama kapan pun diperlukan, dan setiap cetak 
12

<!-- Halaman 13 -->

ulang dicatat dalam log beserta ID petugas dan waktunya. Nomor tidak pernah diterbitkan ulang. Nomor yang 
sama dipakai sampai kunjungan mencapai status 6 atau 9, termasuk saat pasien berpindah ke kasir atau farmasi. 
Sinyal TTV untuk ID kunjungan yang belum tercatat, atau untuk kunjungan yang sudah bernomor, ditolak dan 
dicatat sesuai FR-13. Koreksi TTV setelah nomor terbit tidak mengubah nomor. Jika kapasitas 100 nomor per 
poli per hari sudah habis, penerbitan ditolak dan penolakan dicatat dalam log (asumsi 6, NFR-09).
FR-02 — Pemanggilan Pasien oleh Dokter
Sistem Antrean harus mengubah status pasien dari 1 menjadi 7 dan menambahkan pengumuman ke antrean 
audio (FR-12) dalam kondisi sesi poli terbuka, dokter sebagai satu-satunya pihak berwenang menekan Panggil 
untuk pasien berstatus 1 yang paling depan pada sesi tersebut, dan tidak ada pasien berstatus 7 pada poli 
tersebut (asumsi 7). Pengumuman memuat nomor antrean, nama atau inisial dokter, dan nama poliklinik. 
Penghitung panggilan menjadi 1 dan ditampilkan sebagai 1/3. Penekanan Panggil untuk pasien baru ditolak 
selama masih ada pasien berstatus 7 pada poli tersebut. Penekanan Panggil pada pasien berstatus 7 berfungsi 
sebagai panggilan ulang sesuai FR-03. Penolakan tidak bergantung pada apakah audio sedang diputar, karena 
pengumuman cukup masuk ke antrean audio.
FR-03 — Panggilan Ulang Pasien Poliklinik
Sistem Antrean harus menambahkan pengumuman ulang untuk nomor yang sama ke antrean audio dalam 
kondisi pasien berstatus 7 dan dokter menekan Panggil untuk pasien tersebut, selama penghitung panggilan 
kurang dari 3. Setiap penekanan menambah penghitung satu, menampilkannya sebagai 2/3 atau 3/3, dan 
memuat data yang sama seperti FR-02. Batas total adalah tiga panggilan, termasuk panggilan pertama. Ketika 
penghitung mencapai 3/3, tombol Panggil nonaktif dan tombol Lewati aktif. Pengumuman ulang tidak 
mendahului  pengumuman  lain  dalam  antrean  audio.  Sistem  tidak  memanggil  ulang  secara  otomatis. 
Penghitung hanya direset saat pasien dimasukkan lagi sesuai FR-05.
FR-04 — Penanganan Pasien Terlewat
Sistem Antrean harus mengubah status 7 menjadi 8 dalam kondisi penghitung panggilan sudah mencapai 3/3 
dan dokter menekan Lewati. Tombol Lewati tidak aktif sebelum penghitung mencapai 3/3. Hasilnya, pasien 
masuk daftar terlewat pada Dashboard Dokter dan Dashboard Pendaftaran, disembunyikan dari layar TV, 
tanpa pengumuman audio, dan dengan nomor yang tidak berubah. Sistem tidak menyisipkan pasien kembali ke 
antrean aktif secara otomatis.
FR-05 — Masukan Lagi ke Antrean Aktif oleh Petugas Registrasi
Sistem Antrean harus mengubah status 8 menjadi 1 dalam kondisi petugas registrasi menekan tombol Masukan 
Lagi pada daftar status 8 di Dashboard Pendaftaran, dan empat syarat berikut terpenuhi: pasien datang dan 
melapor langsung kepada petugas registrasi; petugas mencocokkan identitas pasien dengan struk (nomor dan 
ID kunjungan); kunjungan belum pernah dimasukkan lagi (batas satu kali per kunjungan); dan sesi dokter 
masih terbuka. Pasien yang tidak membawa struk dapat mencetak ulang struk terlebih dahulu sesuai FR-01. 
Setelah  berhasil,  pasien  kembali  tampil  pada  daftar  antrean  aktif  di  Dashboard  Dokter  dan  Dashboard 
Pendaftaran. Nomor tetap sama dan tidak dicetak ulang, penghitung panggilan direset ke 0, dan pasien 
ditempatkan sebagai urutan keempat dalam daftar status 1 pada saat tombol ditekan, yaitu setelah tiga pasien 
yang sudah ada di depannya. Jika jumlah pasien berstatus 1 kurang dari tiga, pasien ditempatkan di urutan 
terakhir. Tombol Masukan Lagi tidak memicu pengumuman audio. Log mencatat ID petugas registrasi dan 
waktu penekanan tombol. Dokter tidak memiliki tombol ini.
FR-06 — Pembukaan Otomatis dan Penutupan Sesi
Sistem Antrean harus membuka sesi dokter secara otomatis pada jam mulai praktik dari jadwal dokter aktif, 
dalam kondisi tidak ada sesi lain yang masih terbuka pada poli yang sama (asumsi 7). Pasien yang sudah 
memiliki nomor sebelum sesi dibuka tetap berstatus 1 dan menunggu. Jika sesi sebelumnya di poli yang sama 
belum ditutup saat jam mulai sesi berikutnya, sesi berikutnya tertunda sampai sesi sebelumnya ditutup, dan 
Dashboard Dokter menampilkan status sesi tertunda.
13

<!-- Halaman 14 -->

Sistem Antrean harus menutup sesi secara otomatis pada jam selesai praktik ditambah 30 menit dari jadwal 
dokter aktif (asumsi 9). Jika pada saat itu masih ada pasien berstatus 7, penutupan ditunda sampai pasien 
tersebut diselesaikan (status 2) atau dilewati (status 8). Penundaan tidak melewati pukul 23.59 WIB. Pada 
pukul 23.59 WIB, sistem menutup seluruh sesi yang masih terbuka, dan pasien berstatus 7 ikut menjadi status 9 
sebagai penutupan paksa.
Saat sesi ditutup, seluruh pasien berstatus 1 dan 8 pada sesi itu menjadi status 9 tanpa pengumuman audio. 
Status 9 tidak tampil pada daftar aktif mana pun, tidak masuk ke alur farmasi maupun pembayaran, dan 
nomornya tidak dipakai ulang. Pasien berstatus 9 yang datang kembali wajib didaftarkan ulang sebagai 
kunjungan baru dengan TTV baru, ID kunjungan baru, dan nomor baru sesuai urutan harian per poli. Status 9 
tidak dapat dimasukkan lagi. Setiap penutupan, baik normal maupun paksa, dicatat dalam log beserta jumlah 
pasien yang berpindah ke status 9.
FR-07 — Penyelesaian Pemeriksaan
Sistem Antrean harus mengubah status 7 menjadi 2 dalam kondisi dokter menekan Selesai / Simpan dan sinyal 
rekam pemeriksaan tersimpan untuk ID kunjungan tersebut sudah diterima, menghasilkan kunjungan masuk 
antrean pembayaran tanpa nomor baru. Aturan ini sama untuk pasien berresep dan pasien tanpa obat. Sistem 
membaca  indikator  ada  atau  tidaknya  resep  dari  rekam  pemeriksaan  tersebut  dan  menyimpannya  pada 
kunjungan sebagai dasar penentuan jalur pada FR-08. Tombol Selesai / Simpan nonaktif selama rekam 
pemeriksaan belum tersimpan.
FR-08 — Penentuan Jalur setelah Pembayaran Lunas
Sistem Antrean harus mengubah status 2 menjadi 3 (pasien berresep) atau 6 (pasien tanpa obat) dalam kondisi 
sinyal  pembayaran  lunas  diterima  untuk  ID  kunjungan  tersebut.  Jalur  farmasi  hanya  terbuka  setelah 
pembayaran lunas, sehingga pasien berresep tidak dapat masuk status 3 tanpa sinyal lunas. Daftar kunjungan 
berstatus 3 tersedia untuk dibaca. Sistem Antrean tidak memproses pembayaran, tagihan, maupun verifikasi 
jaminan.
FR-09 — Penerimaan Status Obat Siap
Sistem Antrean harus mengubah status 3 menjadi 4 dalam kondisi sinyal obat selesai disiapkan diterima untuk 
ID kunjungan tersebut. Hasilnya, nomor masuk daftar siap diambil dan tampil sebagai Siap Diambil pada panel 
farmasi. Sinyal untuk kunjungan yang tidak berstatus 3 ditolak dan dicatat sebagai kesalahan urutan dalam log.
FR-10 — Pemanggilan Pengambilan Obat ke Loket Farmasi
Sistem Antrean harus mengubah status 4 menjadi 5 dan menambahkan pengumuman loket farmasi ke antrean 
audio (FR-12) dalam kondisi apoteker menekan Panggil ke Loket untuk nomor berstatus 4. Pengumuman 
memuat nomor antrean dan loket farmasi tanpa nama dokter. Pemanggilan ke loket hanya dilakukan sekali dan 
tidak memiliki panggilan ulang, karena pasien masih berada di lokasi setelah pemeriksaan dan pembayaran. 
Nomor berstatus 5 tetap aktif sampai diserahkan sesuai FR-11.
FR-11 — Verifikasi Penyerahan dan Penutupan Kunjungan
Sistem Antrean harus mengubah status 5 menjadi 6 dalam kondisi apoteker mencocokkan nomor antrean pada 
struk pasien dengan data kunjungan dan menyerahkan obat. Hasilnya, kunjungan ditutup, nomor dihapus dari 
panel farmasi, dan log dicatat. Jika nomor pada struk tidak cocok, status tidak berubah. Perpindahan langsung 
dari status 4 ke status 6 tidak diizinkan.
FR-12 — Tampilan Layar TV dan Antrean Audio
Sistem Antrean harus menampilkan layar TV yang bersifat display-only, dengan satu panel untuk setiap 
poliklinik aktif dan satu panel farmasi. Seluruh pengumuman audio dari semua poli dan farmasi masuk ke satu 
antrean audio sesuai urutan waktu tekan. Setiap pengumuman diputar sampai selesai, lalu diberi jeda minimal 3 
detik sebelum pengumuman berikutnya. Dua pengumuman tidak pernah diputar bersamaan. Perubahan status 
yang tidak disertai audio, yaitu status 1, 3, 4, dan 6, memperbarui panel segera. Perubahan status yang disertai 
audio, yaitu status 5 dan 7 termasuk panggilan ulang, memperbarui panel saat pengumuman yang bersangkutan 
14

<!-- Halaman 15 -->

mulai diputar, sehingga nomor di layar selalu sama dengan nomor yang sedang terdengar. Panel poliklinik 
menampilkan nomor berstatus 7 beserta nama dokter dan poliklinik, serta paling banyak tiga nomor berikutnya 
berstatus 1 secara berurutan (asumsi 7). Panel farmasi menampilkan nomor berstatus 3 sebagai Sedang 
Disiapkan, berstatus 4 sebagai Siap Diambil, dan berstatus 5 sebagai Dipanggil ke Loket dengan penyorotan. 
Nomor berstatus 2, 8, dan 9 tidak ditampilkan. Jaminan pasien tidak ditampilkan. Latensi kurang dari 2 detik 
diukur dari perubahan status sampai pengumuman mulai diputar. Pengumuman yang menunggu di antrean 
audio dikecualikan dari batas ini. Jika pemutaran audio gagal, panel tetap diperbarui dan kegagalan dicatat 
dalam log.
FR-13 — Pencatatan Riwayat dan Penolakan Sinyal
Sistem Antrean harus mencatat setiap perubahan status (1 sampai 9), setiap pemanggilan dan panggilan ulang 
beserta nomor penghitungnya, setiap tindakan Masukan Lagi, setiap cetak ulang struk, setiap penutupan sesi 
(normal maupun paksa), setiap penolakan penerbitan nomor, setiap kegagalan audio, dan setiap sinyal yang 
ditolak. Setiap catatan memuat nomor antrean, ID kunjungan, waktu, pemicu, dan identitas aktor (dokter, 
apoteker, petugas registrasi, atau sistem). Log bersifat append-only dan tidak dapat diubah atau dihapus oleh 
pengguna mana pun.
2.7. Kebutuhan Non-Fungsional Sistem
Kebutuhan non-fungsional berikut berlaku untuk seluruh Sistem Antrean. NFR-09 sampai NFR-13 merupakan 
kebutuhan khusus antrean yang melengkapi NFR-01 sampai NFR-08.
NFR-ID Parameter Requirement
NFR-01 Usability Antarmuka setiap dashboard (Registrasi, Dokter, Farmasi) harus intuitif, minim klik 
untuk aksi berulang (seperti tombol Panggil dan Selesai / Simpan), serta memiliki 
tipografi dan kontras tinggi pada Dynamic Display agar terbaca jelas dari jarak 
ruang tunggu klinik.
NFR-02 Compatibility Sistem harus berjalan optimal pada peramban modern (Google Chrome, Microsoft 
Edge, Mozilla Firefox, Safari), mendukung perangkat TV pintar atau mini-PC ruang 
tunggu untuk tampilan split-screen, serta kompatibel dengan printer termal 80 mm 
untuk struk antrean dan perangkat pengeras suara (audio output).
NFR-03 Reliability Sistem harus menjaga konsistensi nomor antrean tunggal dan kode status saat terjadi 
gangguan jaringan lokal sementara, dilengkapi pencadangan (backup) basis data 
harian otomatis dan mekanisme penguncian transaksi (concurrency control) agar 
tidak terjadi duplikasi nomor antrean.
NFR-04 Auditability Setiap transisi kode status (1 hingga 9), setiap pemanggilan dan panggilan ulang 
dokter beserta penghitungnya, setiap pemasukan kembali pasien terlewat, setiap 
cetak ulang struk, penutupan sesi, serta konfirmasi penyerahan obat harus tercatat 
lengkap beserta stempel waktu (timestamp) dan identitas petugas untuk keperluan 
audit pelayanan klinik.
NFR-05 Portability Aplikasi dirancang modular dengan dukungan kontainerisasi (Docker) sehingga 
mudah dideploy baik pada server lokal klinik (on-premise) maupun server cloud 
tanpa perubahan konfigurasi kode inti.
NFR-06 Availability Sistem harus memiliki tingkat ketersediaan (uptime) minimal 99,5% selama jam 
operasional klinik agar pelayanan poliklinik, farmasi, dan kasir tidak terhambat.
NFR-07 Scalability Arsitektur panel split-screen pada Dynamic Display dan basis data harus mampu 
mengakomodasi penambahan poliklinik baru atau penambahan dokter praktik tanpa 
memerlukan perombakan struktur sistem.
NFR-08 Performance Sinkronisasi perubahan kode status antarkomponen, pembaruan layar Dynamic 
Display, serta pemicuan audio panggilan harus berlangsung secara real-time dengan 
latensi kurang dari 2 detik. Pengumuman yang menunggu di antrean audio 
dikecualikan dari batas ini.
15

<!-- Halaman 16 -->

NFR-ID Parameter Requirement
NFR-09 Scalability (Kapasitas 
Nomor)
Sistem harus menerbitkan paling banyak 100 nomor per poli per hari. Batas ini 
merupakan parameter konfigurasi yang dapat diubah Admin Klinik tanpa perubahan 
kode program. Penerbitan nomor di luar batas ditolak dan penolakan tercatat dalam 
log.
NFR-10 Performance (Antrean 
Audio)
Pengumuman audio diputar satu per satu dengan jeda minimal 3 detik 
antarpengumuman. Jeda ini merupakan parameter konfigurasi. Tidak ada dua 
pengumuman yang tumpang tindih, termasuk pengumuman dari poli yang berbeda. 
Pengumuman yang masuk saat antrean audio sedang berjalan diputar sesuai urutan 
waktu tekan.
NFR-11 Reliability 
(Konsistensi Status 
dan Penghitung)
Status pasien, penghitung panggilan, dan status sesi tidak berubah ganda atau hilang 
saat tombol ditekan berulang atau saat terjadi gangguan jaringan lokal sementara. 
Penghitung panggilan untuk satu episode status 7 tidak melebihi 3 dalam kondisi apa 
pun.
NFR-12 Compatibility 
(Perangkat Cetak)
Data struk harus dapat dicetak langsung pada printer termal 80 mm di loket 
pendaftaran tanpa konversi manual. Printer tersebut harus terhubung pada saat 
nomor terbit (asumsi 2).
NFR-13 Auditability (Riwayat 
Status)
Log bersifat append-only dan dapat ditelusuri per nomor antrean, per ID kunjungan, 
dan per tanggal. Setiap catatan memuat waktu, identitas aktor, dan pemicu.
2.8. Asumsi
Perancangan sistem ini didasarkan pada asumsi operasional berikut di lingkungan Klinik UNISA / DSM:
1. Jaringan lokal (LAN/Wi-Fi) klinik memiliki koneksi stabil yang menghubungkan loket pendaftaran, ruang 
pemeriksaan, seluruh ruang poliklinik, instalasi farmasi, dan perangkat layar TV Dynamic Display.
2. Printer termal di loket pendaftaran serta sistem pengeras suara (speaker) ruang tunggu tersedia dan 
terhubung dengan terminal operasional yang sesuai.
3. Pasien menyimpan struk antrean yang diterima saat pendaftaran. Jika struk rusak atau hilang, pasien dapat 
meminta cetak ulang di loket pendaftaran dengan nomor yang sama.
4. Petugas registrasi mengisi TTV pada proses pendaftaran yang sama dengan data kunjungan, sehingga nomor 
terbit pada saat TTV tersimpan.
5. Jadwal dokter aktif harian diperbarui sebelum jam praktik dimulai.
6. Kapasitas nomor antrean adalah 100 per poli per hari.
7. Dalam satu poli hanya ada satu sesi terbuka pada satu waktu. Sesi dokter berikutnya di poli tersebut dibuka 
setelah sesi sebelumnya ditutup. Poli yang berbeda tetap dapat memiliki sesi terbuka bersamaan.
8. Pergantian dokter di poli yang sama tidak mereset nomor pada hari yang sama. Pasien dari sesi sebelumnya 
yang belum dilayani menjadi status 9.
9. Sesi ditutup otomatis pada jam selesai praktik ditambah tenggang 30 menit. Sebagai pengaman, seluruh sesi 
ditutup paksa pada pukul 23.59 WIB, karena nomor direset setiap hari.
2.9. Batasan Sistem
Batasan lingkup pengembangan perangkat lunak ditetapkan sebagai berikut:
1. Satu Nomor Antrean Tunggal: sistem tidak menerbitkan nomor baru saat pasien berpindah dari poliklinik ke 
farmasi maupun kasir. Nomor hanya dapat dicetak ulang oleh petugas registrasi dengan nomor yang sama.
16

<!-- Halaman 17 -->

2. Otoritas Tunggal Pemanggilan Poliklinik: fitur pemanggilan dan panggilan ulang pasien poliklinik hanya 
tersedia pada Dashboard Dokter. Petugas registrasi memiliki akses view-only terhadap antrean poli dan 
hanya dapat memasukkan kembali pasien terlewat.
3. Visibilitas Pasien Terlewat (Status 8): pasien berstatus 8 disembunyikan sepenuhnya dari layar Dynamic 
Display dan hanya ditampilkan pada Dashboard Dokter serta Dashboard Pendaftaran.
4. Sifat Layar Dynamic Display: layar TV bersifat satu arah (display-only) tanpa antarmuka sentuh atau tombol 
kendali apa pun.
5. Batas Panggilan Poliklinik: pemanggilan pasien dibatasi maksimal tiga kali, termasuk panggilan pertama. 
Tombol Lewati baru aktif setelah batas tersebut tercapai.
6. Kapasitas Nomor: penerbitan nomor dibatasi 100 per poli per hari sesuai NFR-09.
7. Batas Pemrosesan: sistem tidak memproses pembayaran, tagihan, verifikasi jaminan, penjadwalan dokter, 
maupun pemeriksaan klinis. Sistem hanya menerima sinyal dan data yang diperlukan.
8. Jaminan Tidak Ditampilkan: jenis jaminan pasien tidak ditampilkan pada layar TV.
9. Pasien Tidak Dilayani: pasien yang belum dilayani sampai sesi ditutup berstatus 9 dan wajib didaftarkan 
ulang sebagai kunjungan baru dengan nomor baru.
17

<!-- Halaman 18 -->

BAB III PERMODELAN DATA DAN ANALISIS SISTEM
3.1. Use Case Diagram & Keterangan Use Case
Use Case Diagram menggambarkan interaksi fungsional antara aktor pengguna, sumber sinyal, dan perangkat 
di dalam batas Sistem Antrean berdasarkan kebutuhan fungsional FR-01 sampai FR-13 serta skema Kode 
Status 1 sampai 9.
[Gambar Use Case Diagram belum tersedia. Gambar perlu dibuat ulang berdasarkan tabel aktor dan use case 
berikut.]
Aktor yang terlibat dalam sistem ini adalah sebagai berikut:
Aktor Jenis Peran dalam Sistem
Petugas Registrasi Utama Mencetak dan mencetak ulang struk, serta memasukkan kembali 
pasien terlewat.
Dokter Utama Memanggil, memanggil ulang, melewati pasien, dan menyelesaikan 
pemeriksaan. Sesi dibuka dan ditutup otomatis.
Apoteker Utama Memanggil pasien ke loket farmasi dan mengonfirmasi penyerahan 
obat.
Pasien / Pengunjung Utama (pasif) Melihat nomor, urutan panggilan, dan status obat pada layar TV.
Admin Klinik Utama Mengubah parameter konfigurasi antrean.
Sumber jadwal dokter Sekunder Menyediakan jadwal praktik harian (baca saja).
Sumber data kunjungan dan 
TTV
Sekunder Menyediakan data kunjungan dan sinyal TTV tersimpan.
Sumber sinyal pemeriksaan Sekunder Menyediakan sinyal rekam pemeriksaan tersimpan dan indikator 
resep.
Sumber sinyal pembayaran 
dan farmasi
Sekunder Menyediakan sinyal pembayaran lunas dan sinyal obat selesai 
disiapkan.
Printer termal Perangkat Mencetak struk antrean.
Sistem audio ruang tunggu Perangkat Memutar pengumuman audio secara berurutan.
Layar TV Dynamic Display Perangkat Menampilkan antrean dan status obat.
Daftar use case beserta aktor dan kebutuhan fungsional yang dipenuhi adalah sebagai berikut:
Kode Use Case Aktor FR Keterangan
UC-01 Terbitkan Nomor Antrean dan Data 
Struk
Sistem, Petugas 
Registrasi
FR-01 Nomor terbit setelah 
TTV tersimpan. Data 
struk dibuat oleh sistem.
UC-02 Cetak dan Cetak Ulang Struk Petugas Registrasi FR-01, FR-
13
Cetak ulang 
menggunakan nomor 
yang sama dan dicatat 
dalam log.
UC-03 Pantau Daftar Antrean (View-Only) Petugas Registrasi, 
Dokter
2.6.3 Daftar sesuai matriks 
otoritas.
UC-04 Panggil Pasien Poliklinik Dokter FR-02 Status 1 menjadi 7 
dengan pengumuman 
audio.
UC-05 Panggilan Ulang Pasien Dokter FR-03 Tombol Panggil sampai 
penghitung 3/3. 
Diperluas dari UC-04.
18

<!-- Halaman 19 -->

Kode Use Case Aktor FR Keterangan
UC-06 Lewati Pasien Tidak Hadir Dokter FR-04 Status 7 menjadi 8. 
Diperluas dari UC-05.
UC-07 Masukan Lagi Pasien Terlewat Petugas Registrasi FR-05 Status 8 menjadi 1, sekali 
per kunjungan. Diperluas 
dari UC-06.
UC-08 Pembukaan dan Penutupan Sesi Secara 
Otomatis
Sistem FR-06 Sesi dibuka pada jam 
mulai dan ditutup pada 
jam selesai ditambah 30 
menit.
UC-09 Selesaikan Pemeriksaan Dokter FR-07 Status 7 menjadi 2.
UC-10 Tentukan Jalur Setelah Pembayaran 
Lunas
Sistem FR-08 Status 2 menjadi 3 atau 6.
UC-11 Terima Status Obat Siap Sistem FR-09 Status 3 menjadi 4.
UC-12 Panggil ke Loket Farmasi Apoteker FR-10 Status 4 menjadi 5, 
sekali.
UC-13 Verifikasi Penyerahan Obat Apoteker FR-11 Status 5 menjadi 6. 
Diperluas dari UC-12.
UC-14 Tampilkan Layar TV dan Audio Sistem, Pasien FR-12 Display-only dan antrean 
audio.
UC-15 Catat Riwayat dan Log Sistem FR-13 Append-only.
UC-16 Ubah Konfigurasi Antrean Admin Klinik NFR-09, 
NFR-10
Kapasitas, jeda audio, 
dan tenggang penutupan 
sesi.
Relasi antar use case adalah sebagai berikut. Relasi «include» mewajibkan UC-01 memproses sinyal TTV 
tersimpan,  serta  mewajibkan  UC-04,  UC-09,  dan  UC-12  memicu  UC-14  dan  UC-15.  Relasi  «extend» 
memodelkan  kondisi  opsional,  yaitu  UC-05  memperluas  UC-04,  UC-06  memperluas  UC-05,  UC-07 
memperluas UC-06, dan UC-13 memperluas UC-12.
3.2. Activity Diagram & Deskripsi Alur Proses
Alur aktivitas sistem dibagi ke dalam dua bagian untuk menggambarkan koordinasi lintas peran secara end-to-
end.
[Gambar Activity Diagram belum tersedia. Gambar perlu dibuat ulang berdasarkan tabel alur berikut.]
A. Alur Pendaftaran, Validasi TTV, dan Pelayanan Poliklinik (FR-01 s.d. FR-07)
Langk
ah
Pelaku Aktivitas Hasil Status FR
1 Sistem Menerima ID kunjungan dan data kunjungan, lalu 
menyimpannya tanpa nomor.
Tanpa kode status FR-01
2 Petugas Registrasi Mengisi TTV pada proses pendaftaran. Tanpa perubahan FR-01
3 Sistem Memeriksa sinyal TTV tersimpan. Jika ID kunjungan 
belum tercatat atau sudah bernomor, sinyal ditolak.
Tetap tanpa nomor FR-01, FR-13
4 Sistem Menerbitkan nomor, membuat data struk, dan 
memasukkan pasien ke daftar sesi.
1 FR-01
5 Petugas Registrasi Mencetak struk. Dapat mencetak ulang kapan saja 
dengan nomor yang sama.
1 FR-01
19

<!-- Halaman 20 -->

Langk
ah
Pelaku Aktivitas Hasil Status FR
6 Sistem Membuka sesi pada jam mulai praktik. Sesi tertunda 
jika sesi sebelumnya di poli yang sama belum ditutup.
Sesi terbuka FR-06
7 Dokter Menekan Panggil untuk pasien paling depan. 1 → 7 (penghitung 
1/3)
FR-02
8 Sistem Mengumumkan nomor, dokter, dan poli melalui 
antrean audio, lalu memperbarui layar TV saat 
pengumuman diputar.
7 FR-02, FR-12
9 Dokter Memeriksa kehadiran pasien. Jika belum hadir, 
menekan Panggil lagi hingga penghitung 3/3.
7 FR-03
10 Dokter Setelah penghitung 3/3 dan pasien tetap tidak hadir, 
menekan Lewati.
7 → 8 FR-04
11 Petugas Registrasi Menerima pasien terlewat yang melapor, 
mencocokkan struk, lalu menekan Masukan Lagi.
8 → 1 FR-05
12 Dokter Setelah pemeriksaan dan rekam pemeriksaan 
tersimpan, menekan Selesai / Simpan.
7 → 2 FR-07
13 Sistem Menutup sesi pada jam selesai ditambah 30 menit. 
Penutupan ditunda jika ada status 7.
1 dan 8 → 9 saat 
ditutup
FR-06
Pada langkah 9, jika pasien hadir di ruang periksa, dokter langsung melanjutkan ke pemeriksaan dan langkah 
12. Jika setelah penghitung 3/3 pasien tidak hadir, langkah 10 dilakukan.
B. Alur Farmasi, Pembayaran, dan Penyerahan Obat (FR-07 s.d. FR-11)
Langk
ah
Pelaku Aktivitas Hasil Status FR
1 Sistem Menyimpan indikator resep dari sinyal rekam 
pemeriksaan sebagai dasar penentuan jalur.
2 FR-07
2 Sistem Menerima sinyal pembayaran lunas untuk kunjungan. 2 → 3 (berresep) 
atau 2 → 6 (tanpa 
obat)
FR-08
3 Sistem Menampilkan nomor status 3 sebagai Sedang 
Disiapkan pada panel farmasi.
3 FR-08, FR-12
4 Sistem Menerima sinyal obat selesai disiapkan. 3 → 4 FR-09
5 Apoteker Menekan Panggil ke Loket untuk nomor status 4. 
Hanya sekali.
4 → 5 FR-10
6 Sistem Mengumumkan nomor dan loket farmasi melalui 
antrean audio.
5 FR-10, FR-12
7 Apoteker Mencocokkan nomor pada struk dengan data 
kunjungan, lalu menyerahkan obat dan 
mengonfirmasi penyerahan.
5 → 6 FR-11
8 Sistem Menutup kunjungan, menghapus nomor dari panel 
farmasi, dan mencatat log.
6 FR-11, FR-13
3.3. Sequence Diagram
Sequence Diagram menggambarkan urutan pesan antara aktor dan komponen sistem (Dashboard, Sistem 
Antrean, Basis Data, Antrean Audio, dan Layar TV) pada tiga skenario utama.
[Gambar Sequence Diagram belum tersedia. Gambar perlu dibuat ulang berdasarkan tabel pesan berikut.]
20

<!-- Halaman 21 -->

A. Pendaftaran, Penerbitan Nomor, dan Pemanggilan (FR-01, FR-02)
Pesan Pengirim Penerima Isi Pesan
1 Petugas Registrasi Sistem Antrean Simpan kunjungan (ID kunjungan, poli, dokter, jenis 
jaminan)
2 Sistem Antrean Basis Data Simpan kunjungan tanpa nomor
3 Petugas Registrasi Sistem Antrean Simpan TTV untuk ID kunjungan
4 Sistem Antrean Basis Data Terbitkan nomor, ubah status menjadi 1, catat waktu TTV
5 Sistem Antrean Printer termal Kirim data struk untuk dicetak
6 Sistem Antrean Dashboard Dokter, 
Dashboard Pendaftaran
Perbarui daftar status 1
7 Dokter Sistem Antrean Tekan Panggil untuk pasien paling depan
8 Sistem Antrean Basis Data Ubah status 1 menjadi 7, penghitung menjadi 1
9 Sistem Antrean Antrean Audio Tambahkan pengumuman nomor, dokter, dan poli
10 Antrean Audio Sistem Audio dan Layar 
TV
Putar pengumuman, lalu perbarui panel saat diputar
B. Panggilan Ulang, Lewati, dan Masukan Lagi (FR-03 s.d. FR-05)
Pesan Pengirim Penerima Isi Pesan
1 Dokter Sistem Antrean Tekan Panggil untuk pasien status 7 (penghitung 2/3 atau 
3/3)
2 Sistem Antrean Basis Data Tambahkan penghitung. Tolak jika sudah 3/3
3 Sistem Antrean Antrean Audio Tambahkan pengumuman ulang dengan nomor yang sama
4 Sistem Antrean Dashboard Dokter Aktifkan tombol Lewati jika penghitung 3/3
5 Dokter Sistem Antrean Tekan Lewati
6 Sistem Antrean Basis Data Ubah status 7 menjadi 8, catat log
7 Sistem Antrean Layar TV Sembunyikan nomor status 8
8 Petugas Registrasi Sistem Antrean Tekan Masukan Lagi setelah verifikasi struk
9 Sistem Antrean Basis Data Ubah status 8 menjadi 1, reset penghitung, tempatkan 
urutan keempat, catat ID petugas
C. Pasca-Pemeriksaan, Farmasi, dan Penutupan Sesi (FR-06 s.d. FR-11)
Pesan Pengirim Penerima Isi Pesan
1 Dokter Sistem Antrean Tekan Selesai / Simpan setelah rekam pemeriksaan 
tersimpan
2 Sistem Antrean Basis Data Ubah status 7 menjadi 2, simpan indikator resep
3 Sumber pembayaran Sistem Antrean Kirim sinyal pembayaran lunas untuk ID kunjungan
4 Sistem Antrean Basis Data Ubah status 2 menjadi 3 (berresep) atau 6 (tanpa obat)
5 Sumber farmasi Sistem Antrean Kirim sinyal obat selesai disiapkan
6 Sistem Antrean Basis Data Ubah status 3 menjadi 4
7 Apoteker Sistem Antrean Tekan Panggil ke Loket
8 Sistem Antrean Basis Data dan Antrean 
Audio
Ubah status 4 menjadi 5, tambahkan pengumuman loket
9 Apoteker Sistem Antrean Konfirmasi penyerahan setelah mencocokkan struk
21

<!-- Halaman 22 -->

Pesan Pengirim Penerima Isi Pesan
10 Sistem Antrean Basis Data Ubah status 5 menjadi 6, catat log
11 Sistem Antrean 
(terjadwal)
Basis Data Pada jam selesai ditambah 30 menit, tutup sesi: status 1 
dan 8 menjadi 9
3.4. Class Diagram & Deskripsi Kelas
Class Diagram mendefinisikan struktur statis perangkat lunak yang terdiri atas sepuluh kelas domain dan 
layanan beserta atribut, metode, dan keterangan.
[Gambar Class Diagram belum tersedia. Gambar perlu dibuat ulang berdasarkan tabel kelas berikut.]
Kelas Atribut Utama Metode Utama Keterangan
PenggunaSistem idPengguna, username, 
namaLengkap, peran (DOKTER, 
REGISTRASI, FARMASI, 
KASIR, ADMIN), statusAktif
cekPeran(), nonaktifkan() Pengguna dan peran akses.
JadwalDokterSalinan idJadwal, idDokter, kodePoli, 
tanggalPraktik, jamMulai, 
jamSelesai, statusKehadiran
ambilJadwalAktif() Salinan baca saja dari 
jadwal dokter aktif.
SesiDokter idSesi, idJadwal, idDokter, 
kodePoli, tanggal, statusSesi 
(TERBUKA, TERTUNDA, 
DITUTUP), 
waktuTutupTerjadwal
bukaSesi(), tutupSesi(), 
cekSatuSesiPerPoli()
Satu sesi terbuka per poli. 
Ditutup otomatis.
AntreanKunjungan idKunjungan, nomorAntrean, 
kodePoli, idSesi, jenisJaminan, 
kodeStatus (1–9), 
jumlahPanggilan (0–3), adaResep, 
penandaSisip, jumlahCetak
terbitNomor(), panggil(), 
lewati(), masukanLagi(), 
selesaiPeriksa(), tentukanJalur(), 
tandaiObatSiap(), 
panggilKeLoket(), 
tutupKunjungan()
Inti antrean. Setiap 
perubahan status melalui 
metode ini.
StrukAntrean idStruk, idKunjungan, 
nomorAntrean, namaKlinik, 
waktuTerbit, jumlahCetak
buatStruk(), catatCetakUlang() Data struk yang dibuat 
sistem dan dicetak 
petugas.
MasterStatusAntrean kodeStatus (1–9), namaStatus, 
tahapLayanan, tampilDisplay, 
keteranganOperasional
isTransisiValid(asal, tujuan), 
tampilDiLayar()
Referensi kode status dan 
transisi yang sah.
LogPanggilan idPanggilan, idKunjungan, 
nomorPenghitung (1–3), 
waktuPanggil, statusAudio 
(BERHASIL, GAGAL)
catatPanggilan(), 
hitungPanggilanEpisode()
Setiap panggilan dan 
penghitungnya.
RiwayatTransisiStatus idRiwayat, idKunjungan, 
statusAsal, statusTujuan, pemicu, 
idAktor, waktu
catatTransisi() Bersifat append-only.
AntreanAudio idPengumuman, jenis (PANGGIL, 
PANGGIL_ULANG, LOKET), 
nomorAntrean, 
urutanWaktuTekan, status 
(MENUNGGU, DIPUTAR, 
SELESAI, GAGAL)
tambahPengumuman(), 
putarBerikutnya()
Satu antrean global dengan 
jeda minimal 3 detik.
22

<!-- Halaman 23 -->

Kelas Atribut Utama Metode Utama Keterangan
KonfigurasiAntrean kapasitasNomorPerPoli (100), 
jedaAudioDetik (3), 
tenggangTutupSesiMenit (30), 
waktuPengamanTutup (23:59)
ubahParameter() Hanya dapat diubah oleh 
Admin Klinik.
Relasi  antar  kelas  adalah  sebagai  berikut.  PenggunaSistem  tercatat  pada  RiwayatTransisiStatus. 
JadwalDokterSalinan  menghasilkan  satu  atau  lebih  SesiDokter.  SesiDokter  memuat  banyak 
AntreanKunjungan. AntreanKunjungan memiliki paling banyak satu StrukAntrean, banyak LogPanggilan, dan 
minimal  satu  RiwayatTransisiStatus.  MasterStatusAntrean  menjadi  acuan  kode  status  setiap 
AntreanKunjungan. AntreanAudio dan AntreanKunjungan memakai parameter dari KonfigurasiAntrean.
3.5. Entity Relationship Diagram (ERD) & Deskripsi Entitas
Entity Relationship Diagram (ERD) menggambarkan struktur tabel basis data relasional beserta Primary Key 
(PK), Foreign Key (FK), dan kardinalitas antar entitas.
[Gambar ERD belum tersedia. Gambar perlu dibuat ulang berdasarkan tabel entitas berikut.]
Entitas Atribut Utama (PK, FK) Keterangan
PENGGUNA id_pengguna (PK), username, nama_lengkap, 
inisial, peran, status_aktif
Akun dan peran pengguna.
JADWAL_DOKTER_S
ALINAN
id_jadwal (PK), id_dokter, kode_poli, 
tanggal_praktik, jam_mulai, jam_selesai, 
status_kehadiran
Salinan baca saja dari jadwal dokter aktif.
SESI_DOKTER id_sesi (PK), id_jadwal (FK), id_dokter, 
kode_poli, tanggal, status_sesi, 
waktu_tutup_terjadwal
Satu sesi per dokter per hari.
MASTER_STATUS kode_status (PK, 1–9), nama_status, 
tahap_layanan, tampil_display, 
keterangan_operasional
Referensi kode status.
KUNJUNGAN id_kunjungan (PK), nomor_antrean (unik per poli 
per tanggal, boleh kosong), kode_poli, id_dokter, 
id_sesi (FK), kode_status (FK), jenis_jaminan, 
ada_resep, jumlah_panggilan (0–3), 
penanda_sisip, waktu_ttv, waktu_terbit
Satu kunjungan memiliki satu siklus nomor.
STRUK_ANTREAN id_struk (PK), id_kunjungan (FK), 
nomor_antrean, nama_klinik, waktu_terbit, 
jumlah_cetak
Data struk yang dibuat sistem.
LOG_PANGGILAN id_panggilan (PK), id_kunjungan (FK), id_dokter, 
nomor_penghitung (1–3), waktu_panggil, 
status_audio
Setiap panggilan dan penghitungnya.
RIWAYAT_STATUS id_riwayat (PK), id_kunjungan (FK), status_asal, 
status_tujuan, pemicu, id_aktor, waktu
Bersifat append-only.
KONFIGURASI_ANTR
EAN
id_konfigurasi (PK), kapasitas_nomor_per_poli, 
jeda_audio_detik, tenggang_tutup_sesi_menit, 
waktu_pengaman_tutup
Parameter yang dapat diubah Admin Klinik.
Kardinalitas antar entitas adalah sebagai berikut: PENGGUNA 1 terhadap banyak RIWAYAT_STATUS; 
JADWAL_DOKTER_SALINAN 1 terhadap banyak SESI_DOKTER; SESI_DOKTER 1 terhadap banyak 
KUNJUNGAN; MASTER_STATUS 1 terhadap banyak KUNJUNGAN; KUNJUNGAN 1 terhadap paling 
23

<!-- Halaman 24 -->

banyak  1  STRUK_ANTREAN;  KUNJUNGAN  1  terhadap  banyak  LOG_PANGGILAN  dan  banyak 
RIWAYAT_STATUS. KONFIGURASI_ANTREAN berdiri sendiri dan dibaca oleh proses antrean.
Pemetaan kebutuhan fungsional ke entitas adalah sebagai berikut:
FR Entitas yang Dipakai
FR-01 KUNJUNGAN, STRUK_ANTREAN, RIWAYAT_STATUS
FR-02 KUNJUNGAN, LOG_PANGGILAN
FR-03 KUNJUNGAN, LOG_PANGGILAN
FR-04 KUNJUNGAN, RIWAYAT_STATUS
FR-05 KUNJUNGAN, PENGGUNA, RIWAYAT_STATUS
FR-06 SESI_DOKTER, JADWAL_DOKTER_SALINAN, KUNJUNGAN, KONFIGURASI_ANTREAN
FR-07 KUNJUNGAN, RIWAYAT_STATUS
FR-08 KUNJUNGAN, RIWAYAT_STATUS
FR-09 KUNJUNGAN, RIWAYAT_STATUS
FR-10 KUNJUNGAN, LOG_PANGGILAN
FR-11 KUNJUNGAN, RIWAYAT_STATUS
FR-12 KUNJUNGAN, MASTER_STATUS, KONFIGURASI_ANTREAN
FR-13 RIWAYAT_STATUS, LOG_PANGGILAN, STRUK_ANTREAN
24

<!-- Halaman 25 -->

BAB IV RANCANGAN ANTARMUKA DAN PROTOTIPE
4.1. Spesifikasi Antarmuka & Rancangan Layar
Rancangan antarmuka sistem dibagi menjadi empat tampilan utama, satu struk antrean, dan satu halaman 
konfigurasi, yang disesuaikan dengan ergonomi kerja masing-masing unit layanan Klinik UNISA / DSM.
Tampilan Pengguna Elemen Utama Aturan Tampilan
Dashboard 
Pendaftaran
Petugas Registrasi Daftar antrean aktif (status 1 dan 7) view-
only. Daftar terlewat (status 8) dengan 
tombol Masukan Lagi. Tombol cetak dan 
cetak ulang struk.
Tanpa tombol Panggil. 
Masukan Lagi hanya pada 
daftar status 8 dan hanya saat 
sesi terbuka.
Dashboard Dokter Dokter Kartu pasien sedang dipanggil (status 7) 
dengan nomor, ringkasan TTV, dan 
penghitung 1/3, 2/3, 3/3. Tombol Panggil, 
Lewati, dan Selesai / Simpan. Daftar status 1 
berurutan dan daftar status 8. Indikator status 
sesi (terbuka atau tertunda).
Panggil nonaktif saat 3/3 atau 
saat ada status 7 lain di poli. 
Lewati aktif hanya saat 3/3. 
Selesai / Simpan nonaktif 
sebelum rekam pemeriksaan 
tersimpan. Tidak ada tombol 
Tutup Sesi.
Dashboard Farmasi Apoteker Daftar nomor status 3 (Sedang Disiapkan), 
status 4 (Siap Diambil), dan status 5 
(Dipanggil ke Loket). Tombol Panggil ke 
Loket dan konfirmasi penyerahan.
Panggil ke Loket hanya untuk 
status 4 dan hanya sekali. 
Konfirmasi penyerahan untuk 
status 5 setelah struk 
dicocokkan.
Layar TV Dynamic 
Display
Pasien / 
Pengunjung
Panel tiap poliklinik aktif (nomor status 7 
beserta dokter dan poli, serta tiga nomor 
berikutnya status 1). Panel farmasi.
Display-only tanpa kontrol. 
Nomor status 2, 8, dan 9 tidak 
ditampilkan. Jaminan tidak 
ditampilkan.
Struk Antrean Pasien (dicetak 
Petugas 
Registrasi)
Nomor antrean, nama klinik, poli, dokter 
tujuan, ID kunjungan, tanggal dan waktu 
terbit, serta keterangan agar nomor yang 
sama digunakan hingga pembayaran dan 
pengambilan obat selesai.
Dibuat sistem. Dicetak 
petugas. Dapat dicetak ulang 
dengan nomor yang sama.
Konfigurasi Antrean Admin Klinik Kapasitas nomor per poli per hari, jeda 
audio, dan tenggang penutupan sesi.
Hanya dapat diakses Admin 
Klinik.
[Gambar wireframe dan mockup belum tersedia dalam revisi ini. Gambar perlu dibuat ulang berdasarkan tabel di 
atas, dengan format nomor antrean tiga digit.]
4.2. Prototipe
Seluruh rancangan wireframe dan komponen antarmuka interaktif disusun dari tabel 4.1 dan dikembangkan 
dalam bentuk prototipe high-fidelity menggunakan Figma sebagai panduan visual tim frontend developer. 
Prototipe yang sudah ada perlu diperbarui agar sesuai dengan Bab 2 sebelum tahap pengkodean dan pengujian 
UAT.
25

<!-- Halaman 26 -->

BAB V EVALUASI DAN MITIGASI RISIKO IMPLEMENTASI
5.1. Evaluasi Kesiapan Teknis
Aspek Kondisi Saat Ini Tindak Lanjut
Jaringan lokal Diasumsikan stabil (asumsi 1). Uji saat jaringan lokal terputus sebentar (UAT-
16).
Perangkat cetak Printer termal di loket pendaftaran (asumsi 2, 
NFR-12).
Pastikan driver printer 80 mm terpasang dan uji 
cetak ulang.
Audio ruang tunggu Satu sistem pengeras suara dengan antrean 
audio global (NFR-10).
Uji jeda 3 detik di ruang tunggu sebenarnya 
(UAT-14).
Konsistensi nomor Penerbitan nomor dengan kontrol konkurensi 
(NFR-03, NFR-11).
Uji dua petugas menyimpan kunjungan secara 
bersamaan.
Sesi dan jadwal Sesi dibuka dan ditutup dari jadwal dokter 
(asumsi 5, 9).
Pastikan jadwal tersedia sebelum jam praktik 
dimulai.
Parameter konfigurasi Kapasitas, jeda, dan tenggang disimpan 
sebagai konfigurasi (NFR-09).
Admin Klinik perlu mendapat pelatihan singkat.
Cadangan data Backup harian otomatis (NFR-03). Uji pemulihan dari backup.
Dokumen desain Gambar UML, ERD, wireframe, dan mockup 
perlu dibuat ulang (Bab 3 dan Bab 4).
Diselesaikan sebelum tahap pengembangan.
5.2. Mitigasi Risiko Operasional
Risiko Dampak Mitigasi
Printer struk rusak atau kertas 
habis
Pasien belum memiliki struk Petugas dapat mencetak ulang dengan nomor yang 
sama. Nomor tidak berubah (FR-01).
Struk hilang Pasien tidak dapat dimasukkan 
kembali setelah terlewat
Cetak ulang di loket pendaftaran. Setiap cetak ulang 
dicatat (FR-01, FR-13).
Dokter lupa menyelesaikan pasien 
berstatus 7
Sesi berikutnya di poli yang 
sama tertunda
Penutupan sesi ditunda sampai status 7 selesai. 
Pengaman pukul 23.59 WIB (FR-06).
Pasien terlewat tidak kembali Pasien tidak dilayani Status 9 dan wajib didaftarkan ulang sebagai 
kunjungan baru (FR-06).
Kapasitas nomor per poli habis Pasien baru tidak mendapat 
nomor
Penolakan tercatat dan Admin Klinik dapat 
menyesuaikan kapasitas (NFR-09).
Pengumuman audio tumpang 
tindih
Pasien keliru mengenali giliran Antrean audio global dengan jeda minimal 3 detik 
(FR-12, NFR-10).
Jaringan lokal terputus sebentar Layar dan status tidak sinkron Status tersimpan di basis data. Layar diperbarui 
setelah koneksi pulih (NFR-03, NFR-11).
Dokter salah memilih pasien Pasien yang keliru dipanggil Tombol Panggil hanya berlaku untuk pasien paling 
depan (FR-02).
5.3. Matriks Skenario UAT
ID UAT Skenario Langkah Uji Hasil yang Diharapkan FR
UAT-01 Terbit nomor setelah TTV Simpan kunjungan tanpa TTV, 
lalu simpan TTV.
Nomor terbit hanya setelah 
TTV tersimpan. Struk dibuat.
FR-01
UAT-02 Kunjungan tanpa TTV Simpan kunjungan tanpa TTV, 
lalu coba panggil pasien.
Tidak ada nomor. Tidak tampil 
di layar TV maupun dashboard.
FR-01
26

<!-- Halaman 27 -->

ID UAT Skenario Langkah Uji Hasil yang Diharapkan FR
UAT-03 Batas kapasitas Terbitkan 100 nomor pada satu 
poli, lalu coba nomor ke-101.
Nomor ke-101 ditolak. 
Penolakan tercatat.
FR-01, 
NFR-09
UAT-04 Cetak ulang struk Cetak ulang struk yang sama. Nomor sama. Log mencatat ID 
petugas dan waktu.
FR-01, 
FR-13
UAT-05 Tiga kali panggilan Tekan Panggil tiga kali pada 
pasien status 7.
Penghitung 1/3, 2/3, 3/3. 
Panggil nonaktif setelah 3/3. 
Lewati aktif.
FR-02, 
FR-03, 
FR-04
UAT-06 Lewati sebelum 3/3 Coba tekan Lewati saat 
penghitung 1/3 atau 2/3.
Tombol Lewati tidak aktif. FR-04
UAT-07 Masukan Lagi Pasien status 8 melapor, struk 
cocok, lalu tekan Masukan Lagi.
Status 1 di urutan keempat. 
Penghitung 0. Tampil di dua 
dashboard. Tanpa audio.
FR-05
UAT-08 Masukan Lagi kedua kali Coba memasukkan kembali 
kunjungan yang sama untuk kedua 
kalinya.
Tombol tidak tersedia dan 
sistem menolak.
FR-05
UAT-09 Satu sesi per poli Buka sesi kedua di poli yang sama 
saat sesi pertama masih terbuka.
Sesi kedua tertunda sampai sesi 
pertama ditutup.
FR-06
UAT-10 Penutupan otomatis Pasien status 1 dan 8 masih ada 
pada jam selesai ditambah 30 
menit.
Status menjadi 9. Log tercatat. FR-06
UAT-11 Penundaan karena status 7 Pasien status 7 masih ada pada 
jam selesai ditambah 30 menit.
Penutupan ditunda sampai 
status 7 selesai, atau dilakukan 
pukul 23.59 WIB.
FR-06
UAT-12 Jalur setelah pembayaran Kirim sinyal lunas untuk pasien 
berresep dan pasien tanpa obat.
Berresep masuk status 3. Tanpa 
obat masuk status 6.
FR-08
UAT-13 Panggil ke Loket Apoteker menekan Panggil ke 
Loket dua kali untuk nomor yang 
sama.
Hanya diproses sekali. Status 5. 
Pengumuman loket farmasi.
FR-10
UAT-14 Pengumuman bersamaan Tiga poli memanggil hampir 
bersamaan.
Pengumuman diputar satu per 
satu dengan jeda 3 detik. Layar 
sesuai dengan audio.
FR-12
UAT-15 Log append-only Coba mengubah atau menghapus 
catatan log.
Ditolak oleh sistem. FR-13
UAT-16 Gangguan jaringan lokal 
sementara
Putuskan jaringan lokal sebentar 
saat pemanggilan berlangsung, 
lalu pulihkan.
Status dan penghitung tetap 
konsisten. Layar diperbarui 
setelah koneksi pulih.
FR-12, 
NFR-
03, 
NFR-11
27
