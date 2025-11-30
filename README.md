# CRUD E-Commerce Sederhana

## Deskripsi Aplikasi
Aplikasi ini adalah **CRUD sederhana untuk manajemen produk ala e-commerce**. Aplikasi memungkinkan pengguna menambahkan, menampilkan, mengubah, dan menghapus produk. Fitur utama meliputi:
- Menambahkan produk baru dengan atribut: nama, kategori, harga, stok, status, dan gambar.
- Menampilkan daftar produk dalam bentuk grid rapi ala e-commerce.
- Mengubah data produk (Edit) dan menghapus produk (Delete).

Tombol “Beli Sekarang” tidak tersedia karena aplikasi ini fokus pada fungsi CRUD admin.

---

## Struktur Folder & Fungsi File


---

## Struktur Database

Tabel utama: `products`

| Kolom       | Tipe          | Keterangan                       |
|------------|---------------|----------------------------------|
| id         | INT           | Primary Key, auto increment      |
| name       | VARCHAR(100)  | Nama produk                      |
| category   | VARCHAR(50)   | Kategori produk                  |
| price      | DECIMAL(10,2) | Harga produk                     |
| stock      | INT           | Jumlah stok                      |
| image_path | VARCHAR(255)  | Path gambar produk               |
| status     | ENUM          | active/inactive                  |

---

## Spesifikasi Teknis
- PHP 8.x  
- MySQL / MariaDB  
- Driver database: PDO  
- Semua gambar produk disimpan di folder `uploads/`.  
- Harga ditampilkan dalam format Rupiah.  
- Tombol Edit berwarna biru, tombol Delete berwarna merah.  

---

## Cara Menjalankan Aplikasi
1. Jalankan **Apache & MySQL** melalui XAMPP.  
2. Copy folder `crud_project` ke `C:\xampp\htdocs\`.  
3. Import database melalui phpMyAdmin:  
   - Buat database baru `crud_db`.  
   - Import file `schema.sql`.  
4. Buka browser dan akses: `http://localhost/crud_project/public/index.php`.  
5. Gunakan tombol **Tambah Produk**, **Edit**, dan **Delete** untuk mengelola data.

---

## Contoh Skenario Uji
1. Klik **Tambah Produk**, isi semua field dan upload gambar, lalu klik **Simpan**.  
2. Daftar produk muncul di halaman utama dalam grid rapi.  
3. Klik **Edit** pada produk tertentu untuk mengubah data, klik **Update**.  
4. Klik **Delete** untuk menghapus produk.  

---

## Catatan Tambahan
- Semua gambar tersimpan di folder `uploads/`.  
- Harga otomatis tampil dalam format Rupiah.  
- Aplikasi fokus pada CRUD, tanpa sistem pembelian online.  
- File CSS (`style.css`) mengatur tampilan grid produk, warna tombol, dan hover efek.
