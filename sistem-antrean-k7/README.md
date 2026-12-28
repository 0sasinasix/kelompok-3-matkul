# Sistem Antrean Klinik UNISA

Modul Kelompok 7 untuk antrean pasien poli dan pengambilan obat. Tahap 3 menyediakan simulasi SSO, kontrol role, dan layout Bootstrap. Tahap 4 menambahkan penerbitan nomor setelah sinyal TTV, struk antrean, serta operasi antrean poli.

## Menjalankan secara lokal

Pastikan MySQL berjalan dan konfigurasi database lokal pada `.env` sudah benar. Dari folder proyek:

```powershell
npm.cmd install
php artisan migrate --seed
npm.cmd run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Perintah migrasi di atas bersifat inkremental; jangan gunakan `migrate:fresh` pada database berisi data.

## Simulasi SSO lokal

Akun demo dibuat oleh `MockSsoSeeder`. Jalankan `php artisan db:seed --class=MockSsoSeeder` jika akun belum tersedia.

| Role | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@unisa.local` | `AdminDemo123!` |
| Registrasi | `registrasi@unisa.local` | `DaftarDemo123!` |
| Dokter | `dokter@unisa.local` | `DokterDemo123!` |
| Farmasi | `farmasi@unisa.local` | `FarmasiDemo123!` |

Akun dan kata sandi tersebut hanya untuk localhost, bukan untuk lingkungan produksi. Halaman publik `/display` tidak memerlukan login.

Autentikasi diisolasi melalui `SsoIdentityProvider` dan `SsoAuthService`; `MockSsoIdentityProvider` dapat diganti dengan adapter SSO pusat tanpa memindahkan logika role ke modul antrean. Role yang dikenali adalah `admin`, `registration`, `doctor`, dan `pharmacy`. Identitas lokal menggunakan `sso_subject`; akun Dokter demo dipetakan ke `dokter_ref` `DOKTER-DEMO-01`. Data antrean tetap terpisah pada tabel berprefix `antrean_`.

## Alur antrean poli (Tahap 4)

1. Masuk sebagai Registrasi. Form simulasi localhost hanya menerima referensi kunjungan/pasien dan sesi dari sumber eksternal; form ini bukan modul pendaftaran atau input data klinis.
2. Catat kunjungan, lalu pilih **Simulasikan TTV tersimpan** untuk menerbitkan nomor harian per poli dan membuka struk cetak.
3. Masuk sebagai Dokter untuk memanggil antrean terdepan, mengulang panggilan sampai maksimal 3 kali, atau melewati pasien setelah panggilan ketiga.
4. Data pemeriksaan/resep hanya diterima sebagai sinyal referensi. Form simulasinya tersedia khusus pada `APP_ENV=local`; tombol **Selesai / Simpan** aktif setelah sinyal tersebut.
5. Registrasi dapat memasukkan kembali pasien terlewat satu kali setelah ID kunjungan dan nomor struk dicocokkan. Nomor tidak berubah dan pasien ditempatkan setelah tiga pasien yang menunggu.

SRS tidak mendefinisikan status atau tombol **Mulai** terpisah: pasien berstatus 7 merupakan panggilan aktif. Dashboard saat ini menampilkan waktu TTV tersimpan; nilai klinis TTV rinci tetap dibaca dari modul sumber dan belum disimulasikan atau disalin ke tabel antrean.

## Pemeriksaan

```powershell
php artisan test
npm.cmd run build
```

Dashboard dan layar display pada tahap ini masih berupa kerangka. Jangan menganggapnya sebagai fitur operasional antrean.
