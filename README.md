# Janji
Saya Muhammad Syafiq A dengan NIM 2500254 mengerjakan TP 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## Struktur Direktori

```text
TP10DPBO2526C1/
├── project/
│   ├── assets/
│   │   └── style.css                  # Styling antarmuka (navbar, container, card, tabel, form, tombol)
│   ├── config/
│   │   └── database.php               # Konfigurasi koneksi PDO ke MySQL (db_kafe_mvvm)
│   ├── database/
│   │   └── kafe_mvvm.sql              # Skema DDL (4 tabel, 3 FK) + data awal (seed)
│   ├── Models/
│   │   ├── KategoriModel.php          # Query CRUD tabel kategori
│   │   ├── MenuModel.php              # Query CRUD tabel menu (JOIN ke kategori)
│   │   ├── PelangganModel.php         # Query CRUD tabel pelanggan
│   │   └── PesananModel.php           # Query CRUD tabel pesanan (JOIN ke pelanggan & menu)
│   ├── ViewModels/
│   │   ├── KategoriViewModel.php      # Mediator & data binding untuk entitas kategori
│   │   ├── MenuViewModel.php          # Mediator & data binding untuk entitas menu
│   │   ├── PelangganViewModel.php     # Mediator & data binding untuk entitas pelanggan
│   │   └── PesananViewModel.php       # Mediator & data binding untuk entitas pesanan
│   ├── Views/
│   │   ├── layout.html                # Kerangka utama (navbar Kafe Nusantara & container konten)
│   │   ├── kategori_list.html         # Template daftar kategori menu
│   │   ├── kategori_form.html         # Template form tambah/edit kategori
│   │   ├── menu_list.html             # Template daftar menu kafe
│   │   ├── menu_form.html             # Template form tambah/edit menu
│   │   ├── pelanggan_list.html        # Template daftar pelanggan
│   │   ├── pelanggan_form.html        # Template form tambah/edit pelanggan
│   │   ├── pesanan_list.html          # Template daftar transaksi pesanan
│   │   └── pesanan_form.html          # Template form tambah/edit pesanan
│   └── index.php                      # Entry point & front controller / router
├── dokumentasi/                       # Folder untuk menyimpan video screenrecord demo
└── README.md                          # Dokumentasi proyek
```

## Arsitektur MVVM

Aplikasi memisahkan tanggung jawab menjadi tiga lapisan utama:

* **Model (`project/Models/`)**
  * Mengelola interaksi langsung dengan database MySQL menggunakan PDO (`query()`, `prepare()`, dan `execute()`).
  * Setiap model menyediakan operasi dasar: `getAll()`, `getById($id)`, `create(...)`, `update(...)`, dan `delete($id)`.
  * Model tidak memiliki pengetahuan sama sekali mengenai tampilan HTML maupun format UI.

* **View (`project/Views/*.html`)**
  * Berisi file HTML murni tanpa satu pun tag `<?php ... ?>` atau logika PHP.
  * Menggunakan placeholder berbentuk `{{nama_placeholder}}` (seperti `{{title}}`, `{{content}}`, `{{rows}}`, `{{form_title}}`, `{{form_action}}`, `{{kategori_options}}`, `{{pelanggan_options}}`, dan `{{menu_options}}`).

* **ViewModel (`project/ViewModels/`)**
  * Menjembatani Model dan View.
  * Mengambil data dari Model, memproses input dari `$_POST`, memformat elemen UI (seperti baris tabel `<tr>`, opsi `<option>`, serta format mata uang Rupiah), dan mengamankan seluruh output dengan `htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8')` melalui method `esc()`.
  * Melakukan *data binding* ke template `.html` menggunakan `file_get_contents()` dan `str_replace()`, lalu membungkus hasilnya ke `Views/layout.html` melalui `renderLayout()`.

## Skema & Relasi Database

Database bernama `db_kafe_mvvm` (didefinisikan di `project/database/kafe_mvvm.sql`) terdiri dari 4 tabel dengan 3 relasi Foreign Key:

### Diagram Relasi

```text
+------------------+           +------------------------+
|     kategori     |           |          menu          |
+------------------+           +------------------------+
| PK id            |<--+       | PK id                  |
|    nama_kategori |   |       |    nama_menu           |
|    deskripsi     |   |       |    harga               |
+------------------+   +-------| FK id_kategori         |
                               +------------------------+
                                           ^
                                           |
+------------------+           +------------------------+
|    pelanggan     |           |        pesanan         |
+------------------+           +------------------------+
| PK id            |<---+      | PK id                  |
|    nama_pelanggan|    +------| FK id_pelanggan        |
|    no_hp         |    +------| FK id_menu             | (merujuk ke menu.id)
+------------------+           |    jumlah              |
                               |    tanggal_pesan       |
                               +------------------------+
```

### Detail Tabel & Kolom

* **`kategori`**
  * `id` (`INT(11)`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  * `nama_kategori` (`VARCHAR(100)`, `NOT NULL`)
  * `deskripsi` (`VARCHAR(255)`, `NOT NULL`)

* **`menu`**
  * `id` (`INT(11)`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  * `id_kategori` (`INT(11)`, `NOT NULL`, `FOREIGN KEY -> kategori(id)`)
  * `nama_menu` (`VARCHAR(100)`, `NOT NULL`)
  * `harga` (`INT(11)`, `NOT NULL`)
  * **Relasi:** Many-to-One ke `kategori` (`fk_menu_kategori`), menggunakan `ON DELETE CASCADE` dan `ON UPDATE CASCADE`.

* **`pelanggan`**
  * `id` (`INT(11)`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  * `nama_pelanggan` (`VARCHAR(100)`, `NOT NULL`)
  * `no_hp` (`VARCHAR(20)`, `NOT NULL`)

* **`pesanan`**
  * `id` (`INT(11)`, `AUTO_INCREMENT`, `PRIMARY KEY`)
  * `id_pelanggan` (`INT(11)`, `NOT NULL`, `FOREIGN KEY -> pelanggan(id)`)
  * `id_menu` (`INT(11)`, `NOT NULL`, `FOREIGN KEY -> menu(id)`)
  * `jumlah` (`INT(11)`, `NOT NULL`)
  * `tanggal_pesan` (`DATE`, `NOT NULL`)
  * **Relasi:**
    * Many-to-One ke `pelanggan` (`fk_pesanan_pelanggan`), `ON DELETE CASCADE` dan `ON UPDATE CASCADE`.
    * Many-to-One ke `menu` (`fk_pesanan_menu`), `ON DELETE CASCADE` dan `ON UPDATE CASCADE`.

## Alur Program (Request–Response & CRUD)

Seluruh permintaan HTTP masuk melalui satu pintu, yaitu `project/index.php`:

1. **Inisialisasi & Routing (`index.php`)**
   * `index.php` membuat koneksi PDO via `Database::getConnection()`.
   * Menginisialisasi keempat Model (`KategoriModel`, `MenuModel`, `PelangganModel`, `PesananModel`) beserta ViewModel masing-masing.
   * Membaca parameter URL `?entity=...&action=...&id=...`:
     * `entity` menentukan entitas aktif (`kategori`, `menu`, `pelanggan`, `pesanan`; default: `pesanan`).
     * `action` menentukan aksi yang dijalankan (`index`, `create`, `store`, `edit`, `update`, `delete`; default: `index`).

2. **Alur Read / Menampilkan Daftar (`action=index`)**
   * `index.php` memanggil `$vm->index()`.
   * ViewModel memanggil `$model->getAll()` (pada `MenuModel` dan `PesananModel`, query menggunakan `JOIN` agar nama kategori, nama pelanggan, nama menu, serta kalkulasi `total_harga` ikut tampil). * ViewModel menyusun baris HTML (`<tr>...</tr>`), melakukan sanitasi `htmlspecialchars()`, lalu mengikatnya ke placeholder `{{rows}}` pada template `*_list.html`. * Hasil template konten dibungkus ke `Views/layout.html` (termasuk status menu aktif di navbar) dan dikirim ke browser dengan `echo`.  3. **Alur Create (`action=create` -> `action=store`)** * `action=create`: ViewModel memanggil `$vm->create()`, memuat opsi dropdown relasi (`buildKategoriOptions()`, `buildPelangganOptions()`, `buildMenuOptions()`), lalu me-render `*_form.html` dengan `{{form_action}}` mengarah ke `action=store`.
   * `action=store` (`POST`): ViewModel menerima `$_POST` lewat `$vm->store($_POST)`, memanggil `$model->create(...)`, lalu melakukan redirect PRG (*Post-Redirect-Get*) dengan `header('Location: index.php?entity=...')` agar refresh halaman tidak mengirim ulang form.

4. **Alur Update (`action=edit` -> `action=update`)**
   * `action=edit&id={id}`: ViewModel memanggil `$vm->edit($id)`, mengambil data lama via `$model->getById($id)`, mengisi nilai awal input serta menandai opsi `<option selected>` pada dropdown relasi, lalu me-render `*_form.html` dengan `{{form_action}}` mengarah ke `action=update&id={id}`.
   * `action=update&id={id}` (`POST`): ViewModel memanggil `$vm->update($id, $_POST)` -> `$model->update(...)` -> redirect ke halaman list entitas terkait.

5. **Alur Delete (`action=delete&id={id}`)**
   * User mengklik tombol **Hapus** (dengan konfirmasi JavaScript `confirm(...)`).
   * `index.php` memanggil `$vm->delete($id)` -> `$model->delete($id)` -> redirect ke halaman list entitas terkait.

## Fitur Aplikasi

* **Manajemen Kategori (`?entity=kategori`):** CRUD data kategori menu kafe beserta deskripsinya.
* **Manajemen Menu (`?entity=menu`):** CRUD daftar menu makanan/minuman beserta pemilihan kategori (relasi ke `kategori`) dan format harga Rupiah.
* **Manajemen Pelanggan (`?entity=pelanggan`):** CRUD data pelanggan kafe (nama pelanggan dan nomor HP).
* **Manajemen Pesanan (`?entity=pesanan`):** CRUD transaksi pesanan yang menghubungkan pelanggan dan menu (relasi ke `pelanggan` dan `menu`), dilengkapi input jumlah porsi, tanggal pesan, serta perhitungan **Total Harga** otomatis (`jumlah × harga`).


### Dokumentasi



https://github.com/user-attachments/assets/8237fa55-4224-46b8-9440-60bc52da8a37

