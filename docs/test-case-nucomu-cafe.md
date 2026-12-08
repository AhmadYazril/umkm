# Dokumen Test Case (QA & Automated Testing) — Nucomu Cafe

Dokumen ini berisi daftar **Test Case** yang disusun sesuai dengan arsitektur, rute (`routes/web.php`), pengontrol (*controllers*), model, dan aturan validasi pada proyek **Website & Sistem Pemesanan Nucomu Cafe**.

---

## Ringkasan Cakupan Modul

| Kode Modul | Nama Modul | Aktor | Jumlah Skenario |
| --- | --- | --- | --- |
| `PUB` | Halaman Publik, Navigasi & Tema | Customer / Publik | 9 |
| `CART` | Keranjang & Checkout Session | Customer / Publik | 10 |
| `ORD` | Pemesanan Kasir-less (`/pesan`) & Zendo | Customer / Publik | 8 |
| `RES` | Reservasi Tempat & Form Builder | Customer / Publik | 6 |
| `REV` | Ulasan Pelanggan | Customer / Publik | 5 |
| `KSR` | Workspace Kasir POS (`/kasir`) | Kasir / Admin | 12 |
| `ADM` | Admin CMS & Pengaturan (`/admin`) | Administrator | 18 |
| **Total** | | | **68 Skenario** |

---

## 1. Modul Halaman Publik, Navigasi & Tema (`PUB`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-PUB-01` | Akses halaman beranda (`/`) | Aplikasi berjalan normal | 1. Buka `GET /` | - | Status `200 OK`, tampil section *Our Story*, *Best Menu*, cara pemesanan, informasi lokasi/kontak, footer jam operasional, tanpa teks placeholder. |
| `TC-PUB-02` | Akses halaman katalog semua menu (`/menu` dan `/daftar-menu`) | Ada data kategori dan menu aktif | 1. Buka `GET /menu` dan `GET /daftar-menu` | - | Status `200 OK`, daftar menu tampil sesuai kategori aktif dan fitur filter/pencarian berfungsi. |
| `TC-PUB-03` | Akses detail menu beserta varian & addon (`/menu/{menu:slug}`) | Menu aktif memiliki relasi `MenuOption` (`variant` & `addon`) | 1. Buka `GET /menu/{slug}` | `slug = kopi-susu-nucomu` | Status `200 OK`, nama menu, harga, deskripsi, opsi varian, dan opsi addon tampil; slug tidak ditemukan mengembalikan `404`. |
| `TC-PUB-04` | Halaman Galeri menampilkan item DB aktif & fallback config (`/galeri`) | Kondisi A: ada `GalleryItem` aktif & nonaktif. Kondisi B: DB kosong | 1. Buka `GET /galeri` | `sort_order` 1 & 2 | Kondisi A: hanya item `is_active = true` yang tampil berurutan. Kondisi B: otomatis fallback ke `config('nucomu.gallery')`. |
| `TC-PUB-05` | Halaman Fasilitas hanya menampilkan fasilitas aktif (`/fasilitas`) | Ada data `Facility` aktif dan nonaktif | 1. Buka `GET /fasilitas` | `is_active = true/false` | Status `200 OK`, fasilitas nonaktif tidak tampil, fasilitas aktif urut berdasarkan `sort_order`. |
| `TC-PUB-06` | Halaman Event hanya menampilkan event aktif (`/event`) | Ada data `Event` aktif dan nonaktif | 1. Buka `GET /event` | `date` berbeda | Status `200 OK`, hanya event `is_active = true` tampil terurut berdasarkan kolom `date`. |
| `TC-PUB-07` | Halaman Kontak & Layanan (`/kontak`, `/layanan`) | Data kontak & jam operasional tersedia | 1. Buka `GET /kontak` dan `GET /layanan` | - | Status `200 OK`, informasi alamat, nomor WhatsApp, dan jadwal operasional tampil sesuai pengaturan. |
| `TC-PUB-08` | Sitemap XML SEO (`/sitemap.xml`, `/sitemap-nucomu.xml`) | Terdapat menu aktif | 1. Buka `GET /sitemap.xml` | - | Status `200 OK` dengan `Content-Type: application/xml`, memuat URL publik dan detail menu aktif. |
| `TC-PUB-09` | Endpoint tema situs publik (`GET /api/site-settings/theme`) | Tema diset `light` atau `dark` di `settings` | 1. Request `GET /api/site-settings/theme` | - | Mengembalikan JSON `{"theme": "light"|"dark"}` dengan header `Cache-Control: no-store, no-cache, must-revalidate, max-age=0`. |

---

## 2. Modul Keranjang & Checkout Session (`CART`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-CART-01` | Membuka halaman keranjang kosong (`GET /keranjang`) | Session `cart` kosong; ada meja aktif & nonaktif | 1. Buka `GET /keranjang` | - | Status `200 OK`, keranjang kosong (`total = 0`), hanya meja dengan `is_active = true` yang dimuat. |
| `TC-CART-02` | Menambah menu + opsi addon ke keranjang (`POST /keranjang/tambah/{menu:slug}`) | Menu harga Rp 25.000, addon Rp 6.000 | 1. Kirim `POST` dengan `qty = 2` dan `options = [addonId]` | `qty = 2`, `addon = 6000` | Redirect kembali dengan flash `success`; session `cart` menyimpan `unit_price = 31000`, `qty = 2`, `line_total = 62000`. |
| `TC-CART-03` | Menambah menu yang sama dengan opsi sama | Item sudah ada di session `cart` dengan `qty = 1` | 1. Kirim `POST /keranjang/tambah/{slug}` lagi dengan opsi identik & `qty = 3` | `qty = 3` | Tetap 1 baris di `cart`, `qty` terakumulasi menjadi `4` dan `line_total` terhitung ulang otomatis. |
| `TC-CART-04` | Menambah menu sama dengan opsi berbeda | Menu sudah ada tanpa opsi | 1. Kirim `POST /keranjang/tambah/{slug}` dengan `options = [addonId]` | `options = [id]` | Terbentuk 2 baris terpisah di `cart` karena key MD5 opsi berbeda. |
| `TC-CART-05` | Validasi jumlah (`qty`) tidak valid saat tambah keranjang | Menu aktif tersedia | 1. Kirim `qty = 0`, `-1`, `21`, atau `'abc'` | `qty ∈ {0, -1, 21, 'abc'}` | Gagal validasi (`qty`: `required|integer|min:1|max:20`), redirect kembali dengan session error pada `qty`, `cart` tidak berubah. |
| `TC-CART-06` | Menghapus satu item & mengosongkan keranjang (`POST /keranjang/hapus`, `/keranjang/kosongkan`) | Terdapat minimal 2 item di session `cart` | 1. Kirim `POST /keranjang/hapus` dengan `key` item 1.<br>2. Kirim `POST /keranjang/kosongkan`. | `key = '1_abc'` | Langkah 1: hanya item target yang terhapus. Langkah 2: seluruh session `cart` terhapus. |
| `TC-CART-07` | Akses `GET /checkout` saat keranjang kosong atau mode dine-in nonaktif | Kondisi A: `cart` kosong.<br>Kondisi B: `cart` terisi, `order_mode_dine_in = 0` | 1. Buka `GET /checkout` | - | Kondisi A: redirect ke `/keranjang` dengan error `'Keranjang Anda kosong.'`.<br>Kondisi B: redirect kembali dengan pesan layanan dinonaktifkan. |
| `TC-CART-08` | Validasi input wajib & enum saat checkout (`POST /checkout`) | Session `cart` terisi | 1. Kirim payload kosong.<br>2. Kirim `order_type = delivery` atau `payment_method = crypto`. | `order_type` / `payment_method` invalid | Gagal validasi (`customer_name`, `customer_phone`, `order_type`, `payment_method`), tidak ada data tersimpan di tabel `orders`. |
| `TC-CART-09` | Checkout valid membuat `Order` & `OrderItem` serta mengosongkan keranjang | `cart` terisi, `order_mode_dine_in = 1`, meja aktif tersedia | 1. Kirim `POST /checkout` dengan data valid (`dine_in`, `qris`, `table_id`) | `customer_name = 'Siti Aminah'`, `payment_method = 'qris'` | Record tersimpan di `orders` (kode `NCM-YYYYMMDD-NNN`, status `pending`, `payment_status = unpaid`) & `order_items`, session `cart` dihapus, redirect ke `/pesanan/konfirmasi/{code}`. |
| `TC-CART-10` | Halaman konfirmasi & lacak pesanan (`/pesanan/konfirmasi/{code}`, `/lacak-pesanan`) | Order valid tersedia, `cafe_whatsapp = 0859-3496-0910` | 1. Buka `/pesanan/konfirmasi/{code}` (valid & invalid).<br>2. Buka `/lacak-pesanan?code={code}`. | `code = NCM-...` | Konfirmasi valid menampilkan `waUrl` berawalan `https://wa.me/6285934960910?text=`; kode salah menghasilkan `404`. Lacak pesanan menampilkan status order atau `null` jika tidak ditemukan. |

---

## 3. Modul Pemesanan Kasir-less (`/pesan`) & Zendo (`ORD`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-ORD-01` | Membuka halaman pemesanan publik (`GET /pesan`) | Menu aktif dan pengaturan transaksi tersedia | 1. Buka `GET /pesan` | - | Status `200 OK`, menampilkan opsi channel aktif (Makan di Cafe / Zendo / GrabFood) sesuai pengaturan admin. |
| `TC-ORD-02` | Pemesanan mode `kasir` (Dine-in / Take-away) menghasilkan slip QR | `order_mode_dine_in = 1`, menu aktif & stok mencukupi | 1. Kirim `POST /pesan` (`process_method = 'kasir'`, `items` valid) | `order_channel = direct`, `service_type = dine_in` | Respon JSON `200` dengan `code` pesanan & URL `/pesan/slip/{code}`; order tersimpan dengan `order_channel = direct`, `barcode_type = qr`. |
| `TC-ORD-03` | Pemesanan mode `zendo` menghitung jarak & ongkir di server | `order_mode_zendo_chat = 1`, koordinat kafe & tarif Zendo terpasang | 1. Kirim `POST /pesan` (`process_method = 'zendo'`, `customer_lat`, `customer_lng`, `delivery_address`) | Koordinat tujuan valid | Ongkir dihitung server via Haversine + tarif tier; `order_channel = zendo`, URL WhatsApp Zendo digenerate sesuai template. |
| `TC-ORD-04` | Proteksi anti-tampering harga, ongkir, & qty | Menu Rp 25.000 di DB | 1. Kirim `POST /pesan` dengan `unit_price = 1`, `delivery_fee = 0`, atau `qty = 0` / `1.5` | Nilai manipulasi client | Harga/ongkir selalu dihitung ulang dari DB & tarif server; `qty` tidak bulat / < 1 atau menu tidak ada/habis ditolak dengan HTTP `422`. |
| `TC-ORD-05` | Pemblokiran pesanan saat mode transaksi dinonaktifkan admin | `order_mode_dine_in = 0` atau seluruh mode OFF | 1. Kirim `POST /pesan` untuk metode yang dimatikan | `process_method = 'kasir'` | Ditolak dengan HTTP `422` dan pesan layanan sedang dinonaktifkan sementara oleh admin. |
| `TC-ORD-06` | Halaman slip pesanan pelanggan (`GET /pesan/slip/{code}`) | Order `direct` sudah dibuat | 1. Buka `GET /pesan/slip/{code}` | `code` pesanan | Status `200 OK`, menampilkan kode pesanan, QR code / barcode untuk dipindai kasir, dan rincian total. |
| `TC-ORD-07` | Halaman QR detail pesanan untuk scan kasir (`GET /qr/pesanan/{code}`) | Order sudah dibuat | 1. Buka `GET /qr/pesanan/{code}` | `code` pesanan | Status `200 OK`, menampilkan detail item, catatan varian, dan status pembayaran pesanan. |
| `TC-ORD-08` | Pemesanan kanal `grab` melalui endpoint transaksi | `order_mode_grabfood = 1` | 1. Kirim `POST /pesan` dengan `process_method = 'grab'` | `process_method = 'grab'` | Order tersimpan atau diproses sesuai konfigurasi kanal GrabFood aktif; ditolak `422` bila `order_mode_grabfood = 0`. |

---

## 4. Modul Reservasi Tempat & Form Builder (`RES`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-RES-01` | Akses halaman reservasi publik (`GET /reservasi`) | `ReservationArea` & `ReservationField` aktif tersedia | 1. Buka `GET /reservasi` | - | Status `200 OK`, hanya area & field aktif yang ditampilkan beserta jam operasional kafe. |
| `TC-RES-02` | Pengajuan reservasi valid (`POST /reservasi` / `/reservasi/store`) | Nomor WhatsApp reservasi tersedia di `settings` | 1. Kirim payload reservasi lengkap (nama, telepon, tanggal, jam, jumlah tamu, area, catatan) | `fullName = 'Siti Aminah'`, `guestCount = '4 Orang'` | Respon JSON `200` (`success: true`), data tersimpan di tabel `reservations` (`status = pending`), mengembalikan `whatsapp_url`. |
| `TC-RES-03` | Validasi field wajib dinamis dari Form Builder | Field `ReservationField` bertanda `is_required = true` aktif | 1. Kirim form reservasi dengan field wajib kosong | Field wajib dikosongkan | Request ditolak dengan error validasi sesuai label field yang kosong; tidak ada record baru di `reservations`. |
| `TC-RES-04` | Validasi kapasitas tamu melebihi batas `max_guests` area | Area `"Indoor Lounge"` memiliki `max_guests = 10` | 1. Pilih `"Indoor Lounge"` dan isi jumlah tamu `15` | `guests = 15`, `max_guests = 10` | Ditolak dengan pesan error kapasitas terlampaui beserta rekomendasi area alternatif yang mencukupi. |
| `TC-RES-05` | Unggah foto referensi/dekorasi pada form reservasi | Ada `ReservationField` bertipe `photo` | 1. Unggah file valid (`JPG/PNG/WebP <= 2MB`).<br>2. Unggah file `.pdf` atau > 2MB. | File valid vs invalid | File valid tersimpan di `public/uploads/reservations` & URL-nya masuk ke `form_data`; file invalid ditolak dengan pesan error format/ukuran. |
| `TC-RES-06` | Pembuatan tautan WhatsApp reservasi | Pengaturan nomor WA admin terpasang | 1. Submit reservasi valid | - | `whatsapp_url` mengarah ke `wa.me/62...` dan berisi rangkuman seluruh isian form reservasi. |

---

## 5. Modul Ulasan Pelanggan (`REV`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-REV-01` | Pengiriman ulasan pelanggan valid tanpa foto (`POST /nucomu/ulasan`) | Halaman beranda/nucomu dapat diakses | 1. Kirim `name`, `content` (atau `comment`), `rating` (1–5), `handle`, `order_tag` | `rating = 5`, `name = 'Pelanggan Baru'` | Redirect ke `#reviews` dengan `review_success`, data tersimpan di `testimonials` (`source = 'website'`, `is_active = true`, `is_sample = false`). |
| `TC-REV-02` | Pengiriman ulasan pelanggan dengan unggahan foto | Direktori `public/uploads/reviews` dapat ditulis | 1. Kirim ulasan valid disertai `review_image` (`jpg/png/webp <= 5MB`) | File gambar < 5MB | Foto tersimpan di `public/uploads/reviews/`, kolom `review_image` terisi, dan tampil di daftar ulasan website. |
| `TC-REV-03` | Validasi input wajib & batas rating ulasan | - | 1. Kirim tanpa `name`, tanpa `content`, atau `rating = 6` / `0` | `rating ∈ {0, 6}` | Redirect ke `#reviews` dengan session error & flag `open_review_modal = true`, ulasan tidak tersimpan. |
| `TC-REV-04` | Validasi format & ukuran foto ulasan | - | 1. Unggah file non-gambar (`.txt`/`.pdf`) atau ukuran > 5MB pada `review_image` | File invalid | Gagal validasi dengan pesan Bahasa Indonesia (`Format foto ulasan harus JPG, PNG, atau WebP` / `maksimal 5 MB`). |
| `TC-REV-05` | Tampilan gabungan ulasan website & Google Maps | Ada ulasan internal DB (`is_active = true`) | 1. Buka `GET /` bagian ulasan | - | Ulasan aktif dari database tampil berdampingan dengan sumber ulasan yang dikonfigurasi. |

---

## 6. Modul Workspace Kasir POS (`/kasir`) (`KSR`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-KSR-01` | Akses `/kasir` tanpa login & proteksi middleware | Belum login | 1. Buka `GET /kasir` (HTML).<br>2. Request JSON `GET /kasir/sinkron`. | - | HTML redirect ke `/kasir/login`; JSON mengembalikan status `401 Unauthenticated`. |
| `TC-KSR-02` | Login kasir, role validation & persistent cookie | Akun `role = 'kasir'`, `role = 'admin'`, dan `role = 'user'` | 1. Login dengan akun `kasir` atau `admin`.<br>2. Login dengan akun `user`. | Email & password valid | `kasir` & `admin` masuk ke `/kasir` dengan cookie `nucomu_kasir_auth_v2`; `user` ditolak dengan error akses kasir. |
| `TC-KSR-03` | Logout kasir membatalkan token cookie lama | Kasir sedang login | 1. Kirim `POST /kasir/logout`.<br>2. Akses `/kasir` memakai cookie lama. | Cookie sebelum logout | `kasir_auth_token_version` bertambah di DB, cookie dihapus, dan cookie lama tidak bisa memulihkan sesi lagi. |
| `TC-KSR-04` | Pemblokiran transaksi baru saat kafe tutup & masa toleransi (*grace period*) 10 menit | Jadwal `OperatingHour` hari ini tutup atau lewat `close_time` | 1. Uji `POST /kasir/pesanan` saat di luar jam buka & dalam 10 menit setelah tutup.<br>2. Uji update status order aktif saat *grace period*. | Jam WIB diuji pada fase `grace_period` & `closed` | Transaksi baru (`POST /kasir/pesanan`) ditolak `422` (`code: CAFE_CLOSED`); update status pesanan yang sudah ada tetap diizinkan selama *grace period* 10 menit. |
| `TC-KSR-05` | Transaksi POS Tunai (`cash`) menghitung kembalian & mengurangi stok | Kafe buka, stok menu = 5 | 1. Kirim `POST /kasir/pesanan` (`payment_method = cash`, `cash_received = 50000`, total `25000`) | `qty = 2`, `cash_received = 50000` | HTTP `200`, order tersimpan (`change_amount` terhitung, `payment_status = paid`), stok menu berkurang dari 5 menjadi 3. |
| `TC-KSR-06` | Transaksi POS QRIS wajib verifikasi pembayaran masuk | Kafe buka | 1. Kirim `POST /kasir/pesanan` (`payment_method = qris`, `qris_verified = false`).<br>2. Ulangi dengan `qris_verified = true`. | `qris_verified = false/true` | Langkah 1: ditolak `422` (`Centang "Saya sudah cek pembayaran masuk" terlebih dahulu.`).<br>Langkah 2: berhasil `200`. |
| `TC-KSR-07` | Pilihan kanal transaksi kasir (`direct` vs `zendo`) & layanan (`dine_in` / `takeaway`) | Kafe buka | 1. Buat pesanan kasir kanal `direct` (`barcode` / `qr`) dan kanal `zendo`. | `order_channel ∈ {direct, zendo}` | Pesanan `direct` menyimpan `service_type` & `barcode_type`; pesanan `zendo` otomatis `order_type = take_away`, `barcode_type = null`. |
| `TC-KSR-08` | Pencarian pesanan slip QR (`GET /kasir/pesanan/cari`) | Ada order customer `NCM-...` | 1. Request `GET /kasir/pesanan/cari?code=NCM-...` | `code` valid & invalid | Kode valid mengembalikan detail pesanan & item untuk diproses kasir; kode tidak ada mengembalikan error `404`/pesan tidak ditemukan. |
| `TC-KSR-09` | Ubah item pesanan yang sudah ada (`PUT /kasir/pesanan/{order}/items`) | Ada pesanan aktif di antrean | 1. Kirim `PUT /kasir/pesanan/{order}/items` dengan item/qty baru | Array `items` baru | Subtotal, total pesanan, item pesanan, dan selisih stok diperbarui secara transaksional. |
| `TC-KSR-10` | Perubahan status pesanan & pengembalian stok saat dibatalkan (`POST /kasir/pesanan/{order}/status`) | Pesanan mengurangi stok menu | 1. Ubah status ke `processing` -> `ready` -> `completed`.<br>2. Batalkan pesanan (`cancelled`). | `status = cancelled` | Status berubah sesuai alur; jika dibatalkan, stok menu otomatis dikembalikan (`restoreStockForOrderItems`). |
| `TC-KSR-11` | Update stok cepat kasir (`POST /kasir/stok`) & sinkronisasi real-time (`GET /kasir/sinkron`) | Kasir login | 1. Kirim `POST /kasir/stok` untuk mengubah stok menu.<br>2. Panggil `GET /kasir/sinkron`. | `stock = 0` / `15` | Stok menu terupdate; jika stok `0`, `is_available` menyesuaikan; endpoint `/kasir/sinkron` mengembalikan state menu, pesanan, & status buka/tutup terbaru. |
| `TC-KSR-12` | Cetak struk kasir & ekspor rekap kasir (`/kasir/pesanan/{order}/struk`, `/kasir/riwayat/rekap`) | Ada pesanan selesai | 1. Buka `/kasir/pesanan/{order}/struk`.<br>2. Buka `/kasir/riwayat/rekap`. | - | Struk thermal terender lengkap (kode, item, metode bayar, tunai/kembalian); rekap riwayat mengembalikan stream file ekspor. |

---

## 7. Modul Admin CMS & Pengaturan (`/admin`) (`ADM`)

| ID | Skenario Uji | Precondition | Langkah Pengujian | Data Uji | Hasil yang Diharapkan (Expected Result) |
| --- | --- | --- | --- | --- | --- |
| `TC-ADM-01` | Login admin, redirect role `kasir`, & penolakan role `user` (`POST /admin/login`) | Akun `admin`, `kasir`, `user` | 1. Login `admin`.<br>2. Login `kasir`.<br>3. Login `user`.<br>4. Password salah. | Kredensial masing-masing | `admin` ke `/admin/dashboard` + cookie `nucomu_admin_auth_v1`; `kasir` diarahkan ke `/kasir`; `user` & password salah ditolak ke `/admin/login` dengan error. |
| `TC-ADM-02` | Proteksi `AdminMiddleware` & pemulihan cookie HMAC | Guest, `kasir`, dan cookie valid/rusak | 1. Akses `/admin/dashboard` sebagai guest (HTML & JSON) dan sebagai `kasir`.<br>2. Akses memakai cookie HMAC valid vs cookie dipalsukan. | Cookie HMAC valid vs tampered | Guest HTML redirect ke `/admin/login`; guest JSON `401`; non-admin `403`; cookie valid memulihkan sesi admin; cookie palsu ditolak. |
| `TC-ADM-03` | Dashboard metrik & grafik penjualan (`GET /admin/dashboard`) | Admin login, ada data pesanan | 1. Buka `/admin/dashboard` dengan filter periode (7 hari / 4 minggu / 12 bulan) | `period` parameter | Halaman `200 OK`, menampilkan kartu metrik penjualan, grafik, dan toggle grafik dashboard (`POST /admin/pengaturan/dashboard-chart`). |
| `TC-ADM-04` | Manajemen Banner Promo (`/admin/banner`) | Admin login | 1. Tambah banner gambar (>= 1600px lebar) / video.<br>2. Filter status (`active`, `expiring`, `upcoming`, `expired`).<br>3. Perpanjang durasi & toggle aktif. | File gambar >=1600px, rentang tanggal | Banner tersimpan & tampil di hero publik saat jadwal aktif; sanitasi subtitle; perpanjang durasi memperbarui `end_time`. |
| `TC-ADM-05` | Manajemen About / Our Story & Media Slot (`/admin/about`) | Admin login | 1. Update narasi & tautan About.<br>2. Upload foto/video pada slot media & reset slot. | Teks narasi, file media slot | Perubahan tersinkronisasi dengan section *Our Story* di halaman beranda dan `/api/about-media`. |
| `TC-ADM-06` | Manajemen Fasilitas & Urutan (`/admin/fasilitas`) | Admin login | 1. Tambah/ubah fasilitas beserta foto.<br>2. Reorder urutan & toggle aktif.<br>3. Hapus fasilitas. | Data fasilitas & array `order` | Urutan `sort_order` dan status `is_active` tersimpan; perubahan langsung terlihat di `/fasilitas`. |
| `TC-ADM-07` | Manajemen Kategori & Foto Kategori (`/admin/kategori`) | Admin login | 1. Tambah kategori + upload foto (<= 2MB).<br>2. Ganti/hapus foto pada update.<br>3. Hapus kategori kosong vs berisi menu. | `image` JPG/PNG/WebP | Foto tersimpan di `public/uploads/categories`, foto lama terhapus saat diganti/dihapus; slug unik terbentuk otomatis. |
| `TC-ADM-08` | Manajemen Menu, Varian/Addon, & Soft Delete (`/admin/menu`) | Admin login, ada kategori | 1. Tambah menu + opsi varian/addon + foto.<br>2. Update stok, toggle available/featured/best seller.<br>3. Arsipkan (`DELETE`) & pulihkan (`/restore`). | Data menu + `options` | Menu tersimpan dengan relasi opsi; soft-deleted menu muncul di filter `trashed` dan dapat dipulihkan via `POST /admin/menu/{id}/restore`. |
| `TC-ADM-09` | Daftar Pesanan, Filter Kanal, & Detail/Scan QR (`/admin/pesanan`) | Admin login, ada order berbagai kanal | 1. Filter berdasarkan channel (`direct`, `zendo`), tipe, metode bayar, dan tanggal.<br>2. Buka `/admin/pesanan/scan` & `/admin/pesanan/{order}`. | Query filter & kode QR | Daftar terfilter akurat sesuai mode aktif; halaman scan menemukan pesanan berdasarkan kode QR. |
| `TC-ADM-10` | Ubah status pesanan & cetak struk admin (`/admin/pesanan/{order}/status`, `/struk`) | Admin login, ada pesanan | 1. Ubah status pesanan.<br>2. Buka halaman struk admin. | `status` target | Status terupdate di DB; halaman struk menampilkan detail transaksi lengkap. |
| `TC-ADM-11` | Ekspor Rekap Penjualan PDF Native & CSV (`/admin/pesanan/rekap`) | Admin login, ada data pesanan | 1. Request ekspor PDF (`format=pdf`) & ekspor tabel (`Harian/Mingguan/Bulanan`). | Parameter periode & format | Mengunduh dokumen PDF 1.4 valid (`%PDF-1.4` ... `%%EOF`) berisi ringkasan omzet, breakdown harian (jika >1 hari), dan daftar rincian transaksi. |
| `TC-ADM-12` | Pengaturan Saluran Pemesanan & Template Zendo (`/admin/pesanan/settings`) | Admin login | 1. Toggle `order_mode_dine_in`, `order_mode_zendo_chat`, `order_mode_grabfood`.<br>2. Ubah & reset template WA Zendo. | Boolean mode & string template | Pengaturan tersimpan ke `settings` dan langsung memengaruhi tampilan `/pesan` serta `/checkout`; reset mengembalikan `DEFAULT_ZENDO_TEMPLATE`. |
| `TC-ADM-13` | Manajemen Reservasi, Area Tempat, Form Builder, & Paket Acara (`/admin/reservasi`) | Admin login | 1. Ubah status/hapus reservasi.<br>2. CRUD Area tempat (`max_guests`), Field Form Builder, dan Kategori/Paket Dekorasi.<br>3. Update nomor WA reservasi. | Data area, field, paket | Perubahan Form Builder & Area langsung diterapkan pada halaman publik `/reservasi` dan validasi `POST /reservasi`. |
| `TC-ADM-14` | Manajemen Galeri (`/admin/galeri`) | Admin login | 1. Tambah/ubah foto galeri, toggle aktif (`PATCH toggle-active`), dan hapus item. | Data galeri & gambar | Item aktif tampil di `/galeri` dan *Stories* beranda; hapus item membersihkan file fisik. |
| `TC-ADM-15` | Kurasi Testimoni / Ulasan (`/admin/testimoni`) | Admin login | 1. Lihat daftar ulasan.<br>2. Toggle aktif/sembunyi, hapus satu ulasan, atau hapus data contoh.<br>3. Uji `POST /admin/testimoni`. | ID testimoni | Toggle & delete berfungsi; rute create/store testimoni dari admin sengaja dinonaktifkan (`405 Method Not Allowed`). |
| `TC-ADM-16` | Manajemen Kontak & Jam Operasional (`/admin/contact`, `/admin/pengaturan/jam-operasional`) | Admin login | 1. Update alamat, telepon, WA, dan link maps/medsos.<br>2. Update jam buka/tutup per hari & status libur. | Jadwal 7 hari (`0..6`) | Data kontak & `OperatingHour` terupdate dan langsung memengaruhi footer publik serta lock transaksi Kasir POS. |
| `TC-ADM-17` | Profil Admin & Pusat Notifikasi (`/admin/profile`, `/admin/notifications`) | Admin login | 1. Update nama, email, avatar, dan password (cek validasi `current_password`).<br>2. Poll notifikasi, toggle read, dan *mark all read*. | Password lama salah vs benar | Update profil/password valid berhasil; password lama salah ditolak; status baca notifikasi tersimpan dan `unread_count` diperbarui. |
| `TC-ADM-18` | Pengaturan Umum & Tema Publik Terang/Gelap (`/admin/settings`, `/admin/settings/theme`) | Admin login | 1. Update pengaturan umum & uji endpoint `test-wa`.<br>2. Ubah tema global ke `dark` atau `light`. | `theme ∈ {light, dark}` | Tema publik langsung berubah pada `GET /api/site-settings/theme` dan seluruh halaman publik; input tema selain `light`/`dark` ditolak `422`. |

---

## 8. Matriks Automated Test Suite (PHPUnit)

Seluruh skenario di atas dipetakan ke berkas pengujian otomatis di `tests/Feature/` dan `tests/Unit/`:

### Berkas Test Baru yang Ditambahkan

| File Test | Target Kelas / Fitur | Cakupan Pengujian |
| --- | --- | --- |
| `tests/Feature/CartControllerTest.php` | `App\Http\Controllers\CartController` | Render keranjang & meja aktif, tambah item + kalkulasi addon, akumulasi qty, pemisahan key opsi berbeda, validasi qty (`0`, `-1`, `21`, non-integer), hapus item, kosongkan keranjang. |
| `tests/Feature/OrderControllerTest.php` | `App\Http\Controllers\OrderController` | Guard keranjang kosong & mode `order_mode_dine_in` nonaktif, validasi field wajib & enum, pembuatan `Order` + `OrderItem` + pembersihan session `cart`, normalisasi URL WhatsApp konfirmasi, `404` kode tak dikenal, pelacakan pesanan. |
| `tests/Feature/Admin/AuthControllerTest.php` | `App\Http\Controllers\Admin\AuthController`, `AdminMiddleware` | Tampilan login, redirect jika sudah login, cookie HMAC `nucomu_admin_auth_v1`, redirect role `kasir` ke `/kasir`, penolakan role `user`, perlindungan open-redirect `url.intended`, logout, respon `401`/`403` JSON vs redirect/abort HTML, pemulihan & penolakan cookie tampered. |
| `tests/Feature/PageControllerTest.php` | `App\Http\Controllers\PageController` | Galeri (DB aktif vs fallback config), fasilitas aktif berurutan, halaman reservasi (area, field, jam operasional), halaman kontak & layanan, event aktif berurutan. |
| `tests/Unit/Support/FileUploadHelperTest.php` | `App\Support\FileUploadHelper` | Konversi `parseIniSize` (`K/M/G/-1`), format `formatBytes`, pemetaan pesan error upload Bahasa Indonesia (`getErrorMessageForCode`), inspeksi error file (`inspectUploadedFile`). |
| `tests/Unit/Support/TransactionReportPdfGeneratorTest.php` | `App\Support\TransactionReportPdfGenerator` | Struktur dokumen PDF 1.4 valid (`%PDF-1.4` ... `%%EOF`) untuk data kosong maupun multi-halaman (45 transaksi), bagian ringkasan harian, serta *escaping* karakter khusus PDF (`(`, `)`, `\`). |

### Berkas Test Eksisting di Proyek

- **Publik & SEO:** `PublicPagesTest.php`, `NucomuFeatureTest.php`, `SitemapAndSeoTest.php`, `SiteThemeTest.php`, `DatabaseWiringAuditTest.php`
- **Pemesanan & Kanal Transaksi:** `OrderTahap8aTest.php`, `TransactionChannelAndBarcodeTest.php`
- **Kasir POS:** `KasirBatchATest.php`, `KasirBatchBTest.php`, `KasirBatchCTest.php`, `KasirOperatingHoursTest.php`, `KasirTransaksiTahap1Test.php`, `KasirStokTahap2Test.php`, `KasirPesananTahap3Test.php`, `KasirRiwayatTabTest.php`, `KasirZendoAndEditOrderTest.php`
- **Admin CMS:** `AdminDashboardRedesignTest.php`, `DashboardChartAndOrderRecapTest.php`, `AdminOrdersTabTest.php`, `AdminOperatingHoursTest.php`, `BannerAdminTest.php`, `AboutAdminTest.php`, `AboutMediaSyncTest.php`, `FacilityAdminTest.php`, `CategoryPhotoTest.php`, `MenuAdminTest.php`, `MenuVariantTest.php`, `GalleryAdminTest.php`, `ReservationAdminTest.php`, `TestimonialAdminTest.php`, `ContactAdminTest.php`, `Modul10AdminTest.php`, `UploadFormsAccessTest.php`

### Cara Menjalankan Pengujian

```powershell
# Menjalankan 6 test file baru (53 tests, 189 assertions)
php artisan test tests/Feature/CartControllerTest.php tests/Feature/OrderControllerTest.php tests/Feature/Admin/AuthControllerTest.php tests/Feature/PageControllerTest.php tests/Unit/Support/FileUploadHelperTest.php tests/Unit/Support/TransactionReportPdfGeneratorTest.php

# Menjalankan seluruh suite PHPUnit
php artisan test
```
