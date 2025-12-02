# NAMA: SHE SHE METAHANOVER 
# NIM: 312410432
# KELAS: TI.24.A.3

# Praktikum 10 – Aplikasi CRUD Mobil dengan PHP OOP

## **Tujuan Praktikum**
- Mempelajari cara membuat **aplikasi CRUD** berbasis OOP di PHP  
- Menguasai penggunaan **class library** untuk memisahkan logika database dan form  
- Mengembangkan kode yang **modular**, **mudah dirawat**, dan **dapat digunakan kembali**  
- Mempraktikkan pengelolaan data **mobil** termasuk upload foto, edit, dan hapus  

## **Proyek ini adalah aplikasi web lengkap untuk mengelola data mobil seperti di showroom. Bayangkan Anda punya dealer mobil dan butuh sistem untuk:**

- Mencatat merk, warna, dan harga mobil
- Menyimpan foto-foto mobil
- Mengupdate informasi jika ada perubahan
- Menghapus data mobil yang sudah terjual


## **Penjelasan Class Library**

### **1. Database.php**
- Mengatur koneksi ke database secara otomatis  
- Menyediakan method untuk melakukan **CRUD**: `insert()`, `get()`, `update()`, `delete()`  
- Mengambil konfigurasi dari `config/config.php`  
- Menjamin keamanan data dengan escaping input  

> Dengan class ini, semua halaman bisa mengakses database tanpa menulis ulang kode koneksi.

### **2. Form.php**
- Membuat form input untuk mobil secara **dinamis**  
- Mendukung input tipe: **text**, **number**, **file (foto mobil)**  
- Method `addField()` untuk menambahkan field baru  
- Method `displayForm()` untuk menampilkan form di halaman  

> Class ini memudahkan pembuatan form tambah atau edit mobil tanpa menulis HTML manual berulang.


## **Integrasi CRUD di Halaman**

- **index.php** → menampilkan semua data mobil  
- **tambah.php** → form tambah mobil, simpan data ke database  
- **ubah.php** → form edit data mobil, update data di database  
- **hapus.php** → menghapus mobil berdasarkan ID  

> Semua halaman menggunakan class `Database` dan `Form` sehingga kode lebih bersih, modular, dan aman.


## **Tampilan Aplikasi**
<img src="docs/data_mobil.png" width="450">
# **Integrasi CRUD di Halaman**
- Halaman utama menampilkan tabel daftar mobil dengan kolom No, Foto, Merk, Warna, Harga, dan Aksi.
- Foto diambil dari folder gambar/ sesuai data di database.
- Edit memungkinkan mengubah data mobil, sedangkan Hapus menghapus data dari database.
- Semua data diambil menggunakan class Database, sehingga CRUD berjalan modular, aman, dan terstruktur.


<img src="docs/tambah.png" width="450">
# **Tambah Data Mobil**
- Halaman tambah.php digunakan untuk menambahkan mobil baru ke database.
- Form dibuat menggunakan class Form, sehingga field untuk Merk, Warna, Harga, dan Foto dapat ditampilkan secara dinamis.
- Setelah user mengisi form dan menekan Submit, data akan disimpan ke database melalui class Database.
- Foto mobil di-upload ke folder gambar/ dan nama file disimpan di kolom foto database.
- Setelah berhasil, data baru langsung muncul di tabel daftar mobil pada halaman utama.


<img src="docs/edit_data.png" width="450">
# **Edit Data Mobil**
- Halaman ubah.php digunakan untuk mengedit data mobil yang sudah ada di database.
- Form diisi otomatis dengan data mobil yang dipilih menggunakan class Database (getById($id)).
- User dapat mengubah Merk, Warna, Harga, atau Foto mobil.
- Setelah menekan Submit, data akan diperbarui di database menggunakan method update() dari class Database.
- Jika foto diubah, file baru akan disimpan di folder gambar/, dan file lama bisa diganti.
- Perubahan langsung terlihat di tabel daftar mobil pada halaman utama.


<img src="docs/hapus.png" width="450">
# **Hapus Data Mobil**
- Halaman hapus.php digunakan untuk menghapus data mobil berdasarkan ID.
- Proses dilakukan lewat method delete($id) di class Mobil.
- Setelah dihapus, sistem menyimpan pesan notifikasi di session.
- Halaman kemudian dialihkan kembali ke index.php, dan daftar mobil diperbarui.