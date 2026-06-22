
---

# 📋 LAPORAN TUGAS PRAKTIKUM PEMROGRAMAN WEB

## Mini Project Aplikasi Catatan Mahasiswa (Laravel)

---

Mini Project Catatan Mahasiswa adalah aplikasi berbasis web yang dibangun untuk mengelola data catatan harian mahasiswa secara digital. Project ini dibuat menggunakan Framework Laravel sebagai pemenuhan Tugas Praktikum Pemrograman Web.

---

## 📂 STRUKTUR FOLDER & FILE

```
📁 catatan-mahasiswa/
│
├── 📁 app/
│   ├── 📁 Http/
│   │   └── 📁 Controllers/
│   │       └── 📄 CatatanController.php    # Mengatur logika CRUD & Validasi
│   └── 📁 Models/
│       └── 📄 Catatan.php                  # Representasi database & fillable
│
├── 📁 database/
│   └── 📁 migrations/
│       ├── 📄 xxx_create_catatans_table.php                     # Migrasi dasar
│       └── 📄 xxx_add_tanggal_dan_kategori_to_catatans_table.php # Migrasi Tugas 1
│
├── 📁 resources/
│   └── 📁 views/
│       └── 📁 catatan/
│           ├── 📄 index.blade.php          # Tampilan daftar catatan (Read)
│           ├── 📄 create.blade.php         # Form tambah catatan (Create)
│           └── 📄 edit.blade.php           # Form edit catatan (Update)
│
├── 📁 routes/
│   └── 📄 web.php                          # Deklarasi URL & Routing aplikasi
│
└── 📄 .env                                 # Konfigurasi database lokal
```

---

## 🔑 INFORMASI ALAMAT TESTING (UNTUK PENGUJI)

| Keterangan | Detail |
|------------|--------|
| **URL Lokal** | `http://127.0.0.1:8000/catatan` |
| **Driver DB** | `mysql` |
| **Database** | `laravel_catatan` |

> **Catatan:** Jalankan server lokal terlebih dahulu menggunakan perintah `php artisan serve` di terminal proyek sebelum mengakses URL di atas.

---

## 📎 LAMPIRAN

- **Source code lengkap**

- **Link Video demo penjelasan kode program & alur kerja:** [YouTube](https://youtu.be/FAy3ls6Ja34?si=Zh3zlvsn-T33jSkC)

---

## 🙏 TERIMA KASIH

Dibuat untuk memenuhi tugas praktikum Pemrograman Web.


---
