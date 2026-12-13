# LAPORAN TUGAS PRAKTIKUM PEMROGRAMAN BERBASIS WEB

**Nama:** Dzikrullah Surachman  
**NIM:** 4524210029  
**Mata Kuliah:** Prak Pemrograman Berbasis Web (B)  
**Dosen:** Ari Wibowo, S.Kom., M.Kom., C. Pro

---

---

# Tugas 01 - Data Mahasiswa

## 1. Kode Asli

```php
<?php

interface identitas
{
    public function ringkasan(): string;
}

class Mahasiswa implements identitas
{
    private string $nim;
    private string $nama;
    private string $ipk;

    public function __construct(string $nim, string $nama, float $ipk)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->setIpk($ipk);
    }

    public function setIpk(float $ipk): void
    {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException('IPK harus 0 sampai 4.');
        }

        $this->ipk = $ipk;
    }

    public function getIpk(): float
    {
        return $this->ipk;
    }

    public function getIpk(): string
    {
        return $this->nim . ' - ' . $this->nama . ' - IPK: ' . $this->ipk;
    }
}

$mhs = new Mahasiswa(
    '4524210029',
    'Dzikrullah Surachman',
    '3.75'
);

echo $msh->ringkasan();
```
---

## 2. Kesalahan Kode Asli

### Kesalahan 1: Tipe Data `$ipk`

**Kode awal:**

```php
private string $ipk;
```

**Kode perbaikan:**

```php
private float $ipk;
```

**Penjelasan:**

IPK berupa angka desimal, sehingga tipe data yang sesuai adalah `float`, bukan `string`.

---

### Kesalahan 2: `getIpk()` Dibuat Dua Kali

**Kode awal:**

```php
public function getIpk(): float
{
    return $this->ipk;
}
```

Kemudian terdapat method dengan nama yang sama:

```php
public function getIpk(): string
{
    return $this->nim . ' - ' . $this->nama . ' - IPK: ' . $this->ipk;
}
```

**Masalahnya:**

PHP tidak memperbolehkan dua method dengan nama yang sama dalam satu class.

**Kode perbaikan:**

Method pertama tetap digunakan untuk mengambil nilai IPK:

```php
public function getIpk(): float
{
    return $this->ipk;
}
```

Method kedua diubah menjadi `ringkasan()`:

```php
public function ringkasan(): string
{
    return $this->nim . ' - ' . $this->nama . ' - IPK: ' . $this->ipk;
}
```

---

### Kesalahan 3: `$msh` Salah Penulisan

**Kode awal:**

```php
echo $msh->ringkasan();
```

**Kode perbaikan:**

```php
echo $mhs->ringkasan();
```

**Penjelasan:**

Object yang dibuat menggunakan nama `$mhs`, sehingga saat dipanggil harus menggunakan `$mhs`, bukan `$msh`.

---

### Kesalahan 4: Nilai IPK Menggunakan String

**Kode awal:**

```php
$mhs = new Mahasiswa(
    '4524210029',
    'Dzikrullah Surachman',
    '3.75'
);
```

**Kode perbaikan:**

```php
$mhs = new Mahasiswa(
    '4524210029',
    'Dzikrullah Surachman',
    3.75
);
```

**Penjelasan:**

Karena parameter IPK menggunakan tipe `float`, nilai `3.75` tidak perlu menggunakan tanda petik.

---

## 3. Kode yang Telah Diperbaiki

```php
<?php

interface identitas
{
    public function ringkasan(): string;
}

class Mahasiswa implements identitas
{
    private string $nim;
    private string $nama;
    private float $ipk;

    public function __construct(string $nim, string $nama, float $ipk)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->setIpk($ipk);
    }

    public function setIpk(float $ipk): void
    {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException('IPK harus 0 sampai 4.');
        }

        $this->ipk = $ipk;
    }

    public function getIpk(): float
    {
        return $this->ipk;
    }

    public function ringkasan(): string
    {
        return $this->nim . ' - ' . $this->nama . ' - IPK: ' . $this->ipk;
    }
}

$mhs = new Mahasiswa(
    '4524210029',
    'Dzikrullah Surachman',
    3.75
);

echo $mhs->ringkasan();
```

### Tampilan Output Awal

```text
4524210029 - Dzikrullah Surachman - IPK: 3.75
```

---

# 4. File Modifikasi

Pada tahap modifikasi, ditambahkan field baru yaitu **program studi (prodi)** dan tampilan dibuat menggunakan HTML dan CSS.

```php
<?php

interface identitas
{
    public function ringkasan(): string;
}

class Mahasiswa implements identitas
{
    private string $nim;
    private string $nama;
    private string $prodi;
    private float $ipk;

    public function __construct(
        string $nim,
        string $nama,
        string $prodi,
        float $ipk
    ) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->setIpk($ipk);
    }

    public function setIpk(float $ipk): void
    {
        if ($ipk < 0 || $ipk > 4) {
            throw new InvalidArgumentException(
                'IPK harus 0 sampai 4.'
            );
        }

        $this->ipk = $ipk;
    }

    public function getIpk(): float
    {
        return $this->ipk;
    }

    public function ringkasan(): string
    {
        return $this->nim
            . ' - ' . $this->nama
            . ' - ' . $this->prodi
            . ' - IPK: ' . $this->ipk;
    }
}

$mhs = new Mahasiswa(
    '4524210029',
    'Dzikrullah Surachman',
    'Teknik Informatika',
    3.75
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>

    <style>
        body {
            background-color: #111;
            font-family: Arial, sans-serif;
        }

        .card {
            width: 450px;
            margin: 100px auto;
            padding: 30px;
            background-color: #b71c1c;
            color: white;
            text-align: center;
            border: 5px solid #222;
            border-radius: 20px;
            box-shadow: 0 0 20px black;
        }

        h1 {
            font-size: 30px;
        }

        .data {
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="card">

        <h1>🕷️ DATA MAHASISWA 🕷️</h1>

        <div class="data">
            <?= $mhs->ringkasan(); ?>
        </div>

    </div>

</body>

</html>
```

### Tampilan Output Setelah Modifikasi

Data mahasiswa yang ditampilkan menjadi:

```text
🕷️ DATA MAHASISWA 🕷️

4524210029 - Dzikrullah Surachman
- Teknik Informatika
- IPK: 3.75
```

Modifikasi yang dilakukan:

* Menambahkan field `prodi`.
* Menambahkan parameter `prodi` pada constructor.
* Menampilkan program studi pada method `ringkasan()`.
* Menambahkan HTML untuk tampilan halaman.
* Menambahkan CSS untuk membuat tampilan berbentuk card.
* Menampilkan data mahasiswa pada halaman web.
---
## Tampilan Tugas 1

### Tampilan Awal

![Tampilan Awal](Tugas01/tampilanawal1.png)

### Tampilan Setelah Modifikasi

![Tampilan Setelah Modifikasi](Tugas01/tampilanmodifikasi1.png)
---

# 5. Lima Kode yang Penting

## 1. Interface `identitas`

```php
interface identitas
{
    public function ringkasan(): string;
}
```

**Fungsi:**
Membuat aturan bahwa class `Mahasiswa` harus memiliki method `ringkasan()`.

---

## 2. Deklarasi Atribut/Data Mahasiswa

```php
private string $nim;
private string $nama;
private string $prodi;
private float $ipk;
```

**Fungsi:**
Menyimpan data mahasiswa seperti NIM, nama, program studi, dan IPK.

`prodi` merupakan field baru yang ditambahkan pada tahap modifikasi.

---

## 3. Constructor

```php
public function __construct(
    string $nim,
    string $nama,
    string $prodi,
    float $ipk
) {
    $this->nim = $nim;
    $this->nama = $nama;
    $this->prodi = $prodi;
    $this->setIpk($ipk);
}
```

**Fungsi:**
Mengisi data mahasiswa ketika object `Mahasiswa` dibuat.

---

## 4. Validasi IPK

```php
if ($ipk < 0 || $ipk > 4) {
    throw new InvalidArgumentException(
        'IPK harus 0 sampai 4.'
    );
}
```

**Fungsi:**
Memastikan nilai IPK hanya berada pada rentang 0 sampai 4.

Jika IPK kurang dari 0 atau lebih dari 4, maka program akan memberikan error.

---

## 5. Method `ringkasan()`

```php
public function ringkasan(): string
{
    return $this->nim
        . ' - ' . $this->nama
        . ' - ' . $this->prodi
        . ' - IPK: ' . $this->ipk;
}
```

**Fungsi:**
Menggabungkan seluruh data mahasiswa menjadi satu teks yang kemudian ditampilkan pada halaman.

---

# 6. Error yang Sering Muncul

## Error: Not Found

Error **Not Found** terjadi karena Apache tidak menemukan file PHP pada alamat yang dibuka.

### Penyebab yang mungkin:

* File PHP tidak berada di folder `htdocs`.
* Nama folder tidak sesuai.
* Nama file tidak sesuai.
* URL yang dimasukkan salah.
* Apache belum aktif.

### Cara memperbaiki:

1. Pastikan file PHP berada di dalam folder `htdocs`.
2. Pastikan Apache sudah aktif pada XAMPP.
3. Periksa kembali nama folder dan file.
4. Buka URL sesuai dengan lokasi file.

Contoh:

```text
http://localhost/nama-folder/nama-file.php
```

---

# Kesimpulan

Pada tugas ini dilakukan perbaikan dan modifikasi program PHP berbasis OOP.

Perbaikan dilakukan dengan:

* Memperbaiki tipe data IPK dari `string` menjadi `float`.
* Menghapus method `getIpk()` yang dibuat dua kali.
* Memperbaiki penulisan `$msh` menjadi `$mhs`.
* Memperbaiki nilai IPK agar menggunakan tipe `float`.
* Memperbaiki pemanggilan method `ringkasan()`.

Kemudian dilakukan modifikasi dengan menambahkan data **program studi (`prodi`)** serta membuat tampilan data mahasiswa menggunakan **HTML dan CSS**.

---


---
# Tugas 02 – Produk dan Produk Diskon

## 1. Kode Awal

```php
<?php

interface BisaDihitung
{
    public function hargaAkhir(): float;
}

claass Produk implements BisaDihitung
{
    public function __construct(
        protected string $nama,
        protected float $harga
    ) {}

    public function hargaAkhir(): float
    {
        return $this->harga;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class ProdukDiskon extends Produk
{
    public function __construct(
        string $nama,
        float $harga,
        private float $diskon
    ) {
        parent::__construct($nama, $harga);
    }

    public function hargaAkhir(): float
    {
        return $this->harga * (1 - $this_>diskon / 100);
    }
}

$daftar = [
    new Produk('Keyboard', 250000)
    new ProdukDiskon('Mouse', 150000, 10)
];

foreach ($daftar as $produk) {
    echo $produk->getNama() . ' Rp ' .
        number_format($produk-> hargaAkhir(), 0, ',', '.') . "<br>";
}
```

---

## 2. Kesalahan dan Perbaikan

### Kesalahan 1: `claass` seharusnya `class`

**Kode awal:**

```php
claass Produk implements BisaDihitung
```

**Perbaikan:**

```php
class Produk implements BisaDihitung
```

### Kesalahan 2: Kurang tanda koma pada array

**Kode awal:**

```php
$daftar = [
    new Produk('Keyboard', 250000)
    new ProdukDiskon('Mouse', 150000, 10)
];
```

**Perbaikan:**

```php
$daftar = [
    new Produk('Keyboard', 250000),
    new ProdukDiskon('Mouse', 150000, 10)
];
```

### Kesalahan 3: `$this_>` salah penulisan

**Kode awal:**

```php
return $this->harga * (1 - $this_>diskon / 100);
```

**Perbaikan:**

```php
return $this->harga * (1 - $this->diskon / 100);
```

### Kesalahan 4: Ada spasi pada `$produk-> hargaAkhir()`

**Kode awal:**

```php
$produk-> hargaAkhir()
```

**Perbaikan:**

```php
$produk->hargaAkhir()
```

---

## 3. Kode Setelah Diperbaiki

```php
<?php

interface BisaDihitung
{
    public function hargaAkhir(): float;
}

class Produk implements BisaDihitung
{
    public function __construct(
        protected string $nama,
        protected float $harga
    ) {}

    public function hargaAkhir(): float
    {
        return $this->harga;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class ProdukDiskon extends Produk
{
    public function __construct(
        string $nama,
        float $harga,
        private float $diskon
    ) {
        parent::__construct($nama, $harga);
    }

    public function hargaAkhir(): float
    {
        return $this->harga * (1 - $this->diskon / 100);
    }
}

$daftar = [
    new Produk('Keyboard', 250000),
    new ProdukDiskon('Mouse', 150000, 10)
];

foreach ($daftar as $produk) {
    echo $produk->getNama() . ' Rp ' .
        number_format($produk->hargaAkhir(), 0, ',', '.') .
        "<br>";
}
```

### Tampilan Output

```text
Keyboard Rp 250.000
Mouse Rp 135.000
```

---

## 4. Modifikasi Program

Pada program ini dilakukan dua modifikasi utama:

1. **Modifikasi styling** dengan mengubah tampilan menjadi bertema **Spider-Man** menggunakan warna merah, biru, dan hitam, serta menambahkan card, border, shadow, dan elemen 🕷️🕸️.
2. **Menambahkan informasi diskon** dengan membuat method `getDiskon()` sehingga persentase diskon dapat ditampilkan pada halaman.

Modifikasi tersebut tidak mengubah fungsi utama program dalam menghitung harga produk, tetapi membuat tampilan dan informasi produk menjadi lebih menarik dan jelas.

### Kode Modifikasi

```php
<?php

interface BisaDihitung
{
    public function hargaAkhir(): float;
}

class Produk implements BisaDihitung
{
    public function __construct(
        protected string $nama,
        protected float $harga
    ) {}

    public function hargaAkhir(): float
    {
        return $this->harga;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class ProdukDiskon extends Produk
{
    public function __construct(
        string $nama,
        float $harga,
        private float $diskon
    ) {
        parent::__construct($nama, $harga);
    }

    public function hargaAkhir(): float
    {
        return $this->harga * (1 - $this->diskon / 100);
    }

    public function getDiskon(): float
    {
        return $this->diskon;
    }
}

$daftar = [
    new Produk('Keyboard', 250000),
    new ProdukDiskon('Mouse', 150000, 10)
];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Spider-Man Store</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background-color: #0b0b0b;
            color: white;
        }

        .container {
            width: 600px;
            margin: 80px auto;
            padding: 35px;
            background-color: #151515;
            border: 4px solid #e31b23;
            border-radius: 20px;
            box-shadow: 0 0 20px #e31b23;
        }

        h1 {
            text-align: center;
            color: #e31b23;
            font-size: 35px;
            text-shadow: 3px 3px 0 #000;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #cccccc;
            margin-bottom: 30px;
        }

        .product {
            background-color: #182d50;
            border: 2px solid #e31b23;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
        }

        .product h2 {
            margin-top: 0;
            color: white;
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #ffcc00;
        }

        .discount {
            margin-top: 10px;
            color: #ff4d4d;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #aaa;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>🕷️ SPIDER-MAN STORE 🕷️</h1>

        <div class="subtitle">
            With great products comes great prices!
        </div>

        <?php foreach ($daftar as $produk): ?>

            <div class="product">

                <h2>
                    🕸️ <?= $produk->getNama(); ?>
                </h2>

                <div class="price">
                    Rp <?= number_format(
                        $produk->hargaAkhir(),
                        0,
                        ',',
                        '.'
                    ); ?>
                </div>

                <?php if ($produk instanceof ProdukDiskon): ?>

                    <div class="discount">
                        🕷️ Diskon <?= $produk->getDiskon(); ?>%
                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        <div class="footer">
            🕷️ Spider-Man Product Management 🕷️
        </div>

    </div>

</body>

</html>
```

---
## Tampilan Tugas 2

### Tampilan Awal

![Tampilan Awal](Tugas02/tampilanawal2.png)

### Tampilan Setelah Modifikasi

![Tampilan Setelah Modifikasi](Tugas02/tampilanmodifikasi2.png)

---

## 5. Lima Bagian Kode yang Paling Penting

### 1. Interface `BisaDihitung`

```php
interface BisaDihitung
{
    public function hargaAkhir(): float;
}
```

**Fungsi:**  
Interface membuat aturan bahwa class yang menggunakannya harus memiliki method `hargaAkhir()`.

### 2. Constructor Class `Produk`

```php
public function __construct(
    protected string $nama,
    protected float $harga
) {}
```

**Fungsi:**  
Constructor digunakan untuk mengisi data produk ketika object dibuat, yaitu nama dan harga.

### 3. Inheritance `ProdukDiskon`

```php
class ProdukDiskon extends Produk
```

**Fungsi:**  
`ProdukDiskon` merupakan turunan dari class `Produk`. Dengan inheritance, `ProdukDiskon` dapat menggunakan property dan method yang dimiliki oleh `Produk`.

### 4. Perhitungan Harga Diskon

```php
public function hargaAkhir(): float
{
    return $this->harga * (1 - $this->diskon / 100);
}
```

**Fungsi:**  
Method ini digunakan untuk menghitung harga akhir produk setelah mendapatkan diskon.

Contoh:

```text
Harga  = Rp150.000
Diskon = 10%

Harga akhir = Rp135.000
```

### 5. Perulangan Menampilkan Produk

```php
foreach ($daftar as $produk) {
    echo $produk->getNama()
        . ' Rp '
        . number_format($produk->hargaAkhir(), 0, ',', '.')
        . "<br>";
}
```

**Fungsi:**  
`foreach` digunakan untuk mengambil setiap produk dari array `$daftar`, kemudian menampilkan nama dan harga akhir produk.

---

## 6. Error yang Pernah Muncul

### Error yang Ditemukan

- `claass` → seharusnya `class`.
- Kurang tanda koma pada array `$daftar`.
- `$this_>` → seharusnya `$this->`.
- `$produk-> hargaAkhir()` → seharusnya `$produk->hargaAkhir()`.

### Cara Mengatasi Error

- Mengubah `claass` menjadi `class`.
- Menambahkan `,` setelah `new Produk('Keyboard', 250000)`.
- Mengubah `$this_>` menjadi `$this->`.
- Menghapus spasi pada `$produk-> hargaAkhir()` menjadi `$produk->hargaAkhir()`.

---

## 7. Kesimpulan 

#### Program ini menerapkan konsep **OOP, interface, inheritance, dan polymorphism** pada pengelolaan produk. Setelah beberapa error diperbaiki, program dapat menghitung harga produk dan harga setelah diskon dengan benar.
Modifikasi styling bertema **Spider-Man** membuat tampilan program lebih menarik, sedangkan penambahan informasi diskon membuat informasi produk lebih jelas dan mudah dipahami.
---

# Tugas Pertemuan 3 dan 4 — Database MySQL dan SQL Query Dasar

---

## 1. Pendahuluan

Database merupakan kumpulan data atau informasi yang terorganisasi dan tersimpan secara digital di dalam sistem komputer. Database digunakan untuk menyimpan, mengakses, mengelola, dan memperbarui data dengan mudah, cepat, serta aman.

Database Management System (DBMS) adalah perangkat lunak yang digunakan untuk membuat, mengelola, menyimpan, dan memproses data dalam database. Salah satu DBMS yang digunakan dalam praktikum ini adalah MySQL.

SQL (*Structured Query Language*) merupakan bahasa yang digunakan untuk berkomunikasi dengan database relasional, seperti membuat tabel, memasukkan data, menampilkan data, memperbarui data, dan menghapus data.

## 2. Tujuan Praktikum

1. Memahami konsep dasar database dan DBMS.
2. Memahami pembuatan tabel menggunakan MySQL.
3. Memahami penggunaan `PRIMARY KEY` dan `FOREIGN KEY`.
4. Memahami penggunaan constraints untuk menjaga integritas data.
5. Mempraktikkan perintah SQL dasar untuk mengelola data.
6. Memahami penggunaan `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `WHERE`, `ORDER BY`, `GROUP BY`, dan `LIMIT`.

## 3. Dasar Teori

### 3.1 Database dan DBMS

Database adalah kumpulan data yang tersimpan secara terstruktur. DBMS merupakan perangkat lunak yang membantu pengguna mengelola database.

### 3.2 Primary Key

`PRIMARY KEY` adalah kolom atau kombinasi kolom yang memiliki nilai unik untuk mengidentifikasi setiap baris data dalam tabel.

### 3.3 Foreign Key

`FOREIGN KEY` adalah kolom yang merujuk pada primary key di tabel lain untuk membangun hubungan antartabel.

### 3.4 Constraints

Constraints merupakan aturan yang diterapkan pada kolom atau tabel untuk membatasi data yang dapat dimasukkan dan menjaga integritas data.

### 3.5 SQL Query Dasar

- `SELECT`: menampilkan data.
- `INSERT`: memasukkan data baru.
- `UPDATE`: memperbarui data.
- `DELETE`: menghapus data.
- `WHERE`: menyaring data berdasarkan kondisi.
- `ORDER BY`: mengurutkan hasil query.
- `GROUP BY`: mengelompokkan data.
- `LIMIT`: membatasi jumlah baris hasil query.

## 4. Implementasi Praktikum

Praktikum dilakukan menggunakan MySQL dengan contoh database akademik yang terdiri dari tabel program studi dan mahasiswa.

### 4.1 Pembuatan Database

Database dibuat dengan nama `akademik`.

```sql
CREATE DATABASE IF NOT EXISTS akademik;
USE akademik;
```

### 4.2 Pembuatan Tabel

Tabel `prodi` digunakan untuk menyimpan informasi program studi, sedangkan tabel `mahasiswa` digunakan untuk menyimpan informasi mahasiswa.

```sql
CREATE TABLE prodi (
    id_prodi INT AUTO_INCREMENT PRIMARY KEY,
    nama_prodi VARCHAR(100)
);

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15),
    nama VARCHAR(100),
    tanggal_lahir DATE,
    ipk DECIMAL(3,2)
        CHECK (ipk BETWEEN 0.00 AND 4.00),
    id_prodi INT
);
```

### 4.3 Pembuatan Relasi Antartabel

Relasi dibuat menggunakan foreign key pada kolom `id_prodi` di tabel mahasiswa.

```sql
ALTER TABLE mahasiswa
ADD CONSTRAINT fk_mahasiswa_prodi
FOREIGN KEY (id_prodi)
REFERENCES prodi(id_prodi);
```

### 4.4 Memasukkan Data

Data program studi dimasukkan ke tabel `prodi`.

```sql
INSERT INTO prodi (nama_prodi)
VALUES
    ('Teknik Informatika'),
    ('Sistem Informasi'),
    ('Teknik Elektro');
```

Data mahasiswa dimasukkan ke tabel `mahasiswa`.

```sql
INSERT INTO mahasiswa
    (nim, nama, tanggal_lahir, ipk, id_prodi)
VALUES
    ('230001', 'Budi Santoso', '2002-05-15', 3.75, 1),
    ('230002', 'Siti Aminah', '2003-08-20', 3.90, 1),
    ('230003', 'Rian Hidayat', '2002-12-01', 3.20, 2),
    ('230004', 'Dewi Lestari', '2003-03-10', 3.65, 3);
```

### 4.5 Menampilkan Data

Perintah `SELECT` digunakan untuk menampilkan data mahasiswa.

```sql
SELECT * FROM mahasiswa;

SELECT nim, nama, ipk
FROM mahasiswa;
```

### 4.6 Memperbarui Data

Perintah `UPDATE` digunakan untuk mengubah data mahasiswa berdasarkan kondisi tertentu.

```sql
UPDATE mahasiswa
SET nama = 'Rian Hidayat, S.Kom.',
    ipk = 3.80
WHERE id = 3;
```

### 4.7 Menyaring Data

Perintah `WHERE` digunakan untuk menampilkan mahasiswa dari program studi tertentu.

```sql
SELECT *
FROM mahasiswa
WHERE id_prodi = 2;
```

### 4.8 Mengurutkan Data

Perintah `ORDER BY` digunakan untuk mengurutkan data berdasarkan nama atau IPK.

```sql
SELECT *
FROM mahasiswa
ORDER BY nama ASC;

SELECT *
FROM mahasiswa
ORDER BY ipk DESC;
```

### 4.9 Mengelompokkan Data

Perintah `GROUP BY` digunakan untuk menghitung jumlah mahasiswa dan rata-rata IPK berdasarkan program studi.

```sql
SELECT
    id_prodi,
    COUNT(*) AS jumlah_mahasiswa
FROM mahasiswa
GROUP BY id_prodi;

SELECT
    id_prodi,
    AVG(ipk) AS rata_rata_ipk
FROM mahasiswa
GROUP BY id_prodi;
```

### 4.10 Membatasi Hasil Query

Perintah `LIMIT` digunakan untuk membatasi jumlah baris yang ditampilkan.

```sql
SELECT *
FROM mahasiswa
ORDER BY id ASC
LIMIT 2 OFFSET 1;
```

### 4.11 Menghapus Data

Perintah `DELETE` digunakan untuk menghapus data berdasarkan kondisi tertentu.

```sql
DELETE FROM mahasiswa
WHERE id = 3;
```

Perintah penghapusan harus digunakan dengan hati-hati agar tidak menghapus data yang masih diperlukan.

## 5. Kesimpulan

Berdasarkan materi Praktikum PBW B Pertemuan 3 dan 4, database MySQL dapat digunakan untuk menyimpan dan mengelola data secara terstruktur. Pembuatan tabel, penggunaan primary key dan foreign key, serta penerapan constraints membantu menjaga hubungan dan integritas data.

Selain itu, perintah SQL dasar seperti `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `WHERE`, `ORDER BY`, `GROUP BY`, dan `LIMIT` digunakan untuk melakukan berbagai operasi terhadap data dalam database.

## 6. Struktur Repository

```text
Tugas03_dan_Tugas04/
├── 01_database_dan_tabel.sql
├── 02_data_mahasiswa.sql
└── 03_query_dasar.sql
```

## 7. Teknologi yang Digunakan

- MySQL
- SQL (*Structured Query Language*)
- phpMyAdmin atau MySQL Workbench

---

**Mata Kuliah:** Praktikum Pemrograman Berbasis Web (PBW B)  
**Pertemuan:** 3 dan 4  
**Materi:** Database MySQL dan SQL Query Dasar

---


## LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS WEB TUGAS 05
### SISTEM PENGELOLAAN DATA BUKU PERPUSTAKAAN

---

### 1. Deskripsi Proyek

Sistem Pengelolaan Data Buku Perpustakaan merupakan aplikasi berbasis web yang dibuat menggunakan PHP dan MySQL. Aplikasi ini bertujuan untuk membantu proses pengelolaan data buku, mulai dari menambahkan, menampilkan, mengubah, menghapus, hingga mencari data buku.

Aplikasi dijalankan menggunakan XAMPP sebagai server lokal dan dibuat menggunakan Visual Studio Code sebagai editor kode.

### 2. Tujuan Pembuatan

1. Memahami penerapan PHP dan MySQL dalam pengembangan aplikasi web.
2. Mempraktikkan operasi CRUD (Create, Read, Update, Delete).
3. Mengimplementasikan validasi data pada formulir.
4. Memahami penggunaan query SQL untuk mengelola data.
5. Membuat tampilan aplikasi web yang sederhana dan mudah digunakan.

### 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Mengolah data dan menjalankan proses aplikasi |
| MySQL | Menyimpan data buku |
| HTML | Membuat struktur halaman |
| CSS | Mengatur tampilan aplikasi |
| XAMPP | Menjalankan server lokal |
| Visual Studio Code | Menulis dan mengelola kode program |

### 4. Struktur Folder

```text
perpustakaan/
├── koneksi.php
├── index.php
├── create.php
├── store.php
├── edit.php
├── update.php
├── delete.php
├── style.css
└── screenshots/
    ├── halaman-utama.png
    ├── tambah-buku.png
    ├── edit-buku.png
    ├── pencarian-buku.png
    └── validasi-stok.png
```

### 5. Database

**Nama database:** `perpustakaan`

**Nama tabel:** `buku`

Struktur tabel yang digunakan:

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary Key dan Auto Increment |
| judul | VARCHAR(150) | Judul buku |
| penulis | VARCHAR(100) | Nama penulis |
| penerbit | VARCHAR(100) | Nama penerbit |
| tahun_terbit | INT | Tahun terbit buku |
| kategori | VARCHAR(50) | Kategori buku |
| stok | INT | Jumlah stok buku |

### 6. Fitur Aplikasi

#### A. Tambah Data Buku
Digunakan untuk memasukkan data buku baru ke dalam database melalui formulir yang tersedia.

#### B. Tampilkan Data Buku
Digunakan untuk menampilkan seluruh data buku yang telah tersimpan dalam database.

#### C. Edit Data Buku
Digunakan untuk mengubah informasi buku yang sudah tersimpan.

#### D. Hapus Data Buku
Digunakan untuk menghapus data buku dari database. Sistem menampilkan konfirmasi sebelum proses penghapusan dilakukan.

#### E. Pencarian Buku
Digunakan untuk mencari data buku berdasarkan judul atau nama penulis.

#### F. Validasi Stok
Digunakan untuk mencegah pengguna memasukkan jumlah stok buku dengan nilai negatif.

### 7. Modifikasi yang Dilakukan

Pada aplikasi ini dilakukan dua modifikasi untuk menambahkan fungsi dan meningkatkan validasi data.

#### A. Menambahkan Fitur Pencarian

Modifikasi pertama adalah menambahkan fitur pencarian berdasarkan judul atau nama penulis buku.

Sebelum modifikasi, aplikasi hanya menampilkan seluruh data buku tanpa fasilitas pencarian khusus. Setelah modifikasi, pengguna dapat mencari buku berdasarkan kata kunci judul atau nama penulis.

Fitur ini menggunakan query SQL dengan kondisi `LIKE` dan prepared statement.

Contoh kode:

```php
$keyword = trim($_GET['keyword'] ?? '');

if ($keyword !== '') {
    $stmt = $koneksi->prepare(
        "SELECT * FROM buku
         WHERE judul LIKE ? OR penulis LIKE ?
         ORDER BY id ASC"
    );

    $cari = "%" . $keyword . "%";
    $stmt->bind_param("ss", $cari, $cari);
    $stmt->execute();
    $query = $stmt->get_result();
}
```

#### B. Menambahkan Validasi Stok

Modifikasi kedua adalah menambahkan validasi agar jumlah stok buku tidak boleh bernilai negatif.

Sebelum modifikasi, belum terdapat validasi khusus untuk mencegah nilai stok negatif. Setelah modifikasi, sistem menolak data stok yang kurang dari nol.

Validasi dilakukan pada formulir menggunakan atribut `min="0"` dan pada sisi server menggunakan PHP.

Contoh kode:

```php
if ($stok < 0) {
    exit("Data tidak valid. Stok tidak boleh kurang dari 0.");
}
```

Dengan validasi tersebut, data stok yang bernilai negatif akan ditolak sebelum disimpan atau diperbarui.

#### C. Perbandingan Sebelum dan Sesudah Modifikasi

| No. | Fitur | Sebelum Modifikasi | Setelah Modifikasi |
|---|---|---|---|
| 1 | Pencarian Buku | Belum tersedia fitur pencarian khusus. | Pengguna dapat mencari buku berdasarkan judul atau nama penulis. |
| 2 | Validasi Stok | Belum tersedia validasi khusus untuk mencegah stok negatif. | Sistem menolak input stok dengan nilai kurang dari 0. |

### 8. Penjelasan Lima Bagian Kode Penting

#### 1. Koneksi Database

**File: `koneksi.php`**

Bagian ini digunakan untuk menghubungkan aplikasi PHP dengan database MySQL. Program memeriksa apakah koneksi berhasil. Jika koneksi gagal, pesan kesalahan akan ditampilkan.

#### 2. Menampilkan Data Buku

**File: `index.php`**

Bagian ini menggunakan query `SELECT` untuk mengambil data buku dari database dan menampilkannya dalam bentuk tabel.

#### 3. Formulir Tambah Data

**File: `create.php`**

Bagian ini berisi formulir untuk memasukkan informasi buku, seperti judul, penulis, penerbit, tahun terbit, kategori, dan stok.

#### 4. Menyimpan Data Buku

**File: `store.php`**

Bagian ini menggunakan query `INSERT` untuk menyimpan data buku baru ke dalam database. Program juga menggunakan `prepare()` dan `bind_param()` untuk mengirimkan parameter ke query SQL.

#### 5. Validasi Data

**File: `store.php` dan `update.php`**

Bagian ini digunakan untuk memeriksa data sebelum disimpan atau diperbarui. Salah satu validasi yang diterapkan adalah memastikan jumlah stok tidak kurang dari nol.

### 9. Dokumentasi Tampilan Aplikasi

Dokumentasi berikut menampilkan hasil akhir aplikasi setelah fitur CRUD, pencarian, dan validasi stok diterapkan.

#### A. Tampilan Halaman Utama

Halaman utama menampilkan daftar buku yang tersimpan di dalam database.

![Halaman Utama](Tugas05_dan_Tugas06/Perpustakaan/halaman-utama.png)

#### B. Tampilan Formulir Tambah Buku

Halaman ini digunakan untuk memasukkan data buku baru.

![Form Tambah Buku](Tugas05_dan_Tugas06/Perpustakaan/tambah-buku.png)

#### C. Tampilan Formulir Edit Buku

Halaman ini digunakan untuk mengubah informasi buku yang telah tersimpan.

![Form Edit Buku](Tugas05_dan_Tugas06/Perpustakaan/edit-buku.png)

#### D. Tampilan Fitur Pencarian

Fitur pencarian digunakan untuk menemukan buku berdasarkan judul atau nama penulis.

![Pencarian Buku](Tugas05_dan_Tugas06/Perpustakaan/pencarian-buku.png)

#### E. Tampilan Validasi Stok

Validasi stok digunakan untuk mencegah pengguna memasukkan jumlah stok negatif.

![Validasi Stok](Tugas05_dan_Tugas06/Perpustakaan/validasi-stok.png)

### 10. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan setiap fitur aplikasi berjalan sesuai dengan fungsinya.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Menambahkan data buku | Data berhasil disimpan ke database |
| 2 | Menampilkan data buku | Data tampil pada halaman utama |
| 3 | Mengubah data buku | Data berhasil diperbarui |
| 4 | Menghapus data buku | Data berhasil dihapus setelah konfirmasi |
| 5 | Mencari buku | Data tampil sesuai kata kunci |
| 6 | Memasukkan stok negatif | Sistem menolak data |

### 11. Kesalahan yang Ditemukan dan Perbaikan

Saat proses pengembangan aplikasi, ditemukan kesalahan pada penulisan parameter `bind_param()`.

#### Penyebab

Kesalahan terjadi karena tipe data yang dituliskan pada `bind_param()` tidak sesuai dengan jumlah dan urutan variabel yang dikirimkan ke query SQL.

#### Langkah Perbaikan

1. Memeriksa kembali query SQL yang digunakan.
2. Memastikan jumlah parameter sesuai dengan jumlah variabel.
3. Menyesuaikan tipe data setiap variabel, seperti `s` untuk string dan `i` untuk integer.
4. Menjalankan kembali program untuk memastikan proses penyimpanan dan perubahan data berjalan dengan benar.

#### Hasil Perbaikan

Setelah penulisan parameter `bind_param()` disesuaikan, proses penambahan dan perubahan data buku dapat berjalan dengan benar.

### 12. Kesimpulan

Berdasarkan hasil pembuatan aplikasi Sistem Pengelolaan Data Buku Perpustakaan, aplikasi ini menerapkan operasi CRUD menggunakan PHP dan MySQL.

Aplikasi juga dilengkapi dengan fitur pencarian berdasarkan judul atau nama penulis serta validasi stok agar tidak menerima nilai negatif.

Melalui praktikum ini, mahasiswa dapat memahami penerapan pengelolaan database, penggunaan query SQL, validasi data, dan pembuatan aplikasi berbasis web.

---


## SISTEM PENGELOLAAN DATA BUKU PERPUSTAKAAN
### Laporan Tugas 06
### Deskripsi
Sistem Pengelolaan Data Buku Perpustakaan merupakan aplikasi berbasis web yang dibuat menggunakan PHP dan MySQL. Aplikasi ini digunakan untuk mengelola data buku perpustakaan, mulai dari menambahkan, menampilkan, mengubah, hingga menghapus data buku.

Pada praktikum pertemuan 6, aplikasi dikembangkan dengan menambahkan fitur pengurutan data buku dan pengelolaan kategori buku.

### Teknologi yang Digunakan
- PHP
- MySQL
- HTML
- CSS
- XAMPP
- Visual Studio Code

### Fitur Aplikasi

#### 1. Fitur Utama
- Menampilkan daftar buku.
- Menambahkan data buku.
- Mengubah data buku.
- Menghapus data buku.
- Mencari buku berdasarkan judul atau penulis.
- Validasi stok agar tidak bernilai negatif.

#### 2. Pengembangan Tugas 6
- **Pengurutan Data Buku:** Mengurutkan daftar buku berdasarkan ID, judul A-Z, judul Z-A, tahun terbit terlama, dan tahun terbit terbaru.
- **Pengelolaan Kategori Buku:** Menambahkan, menampilkan, mengubah, dan menghapus data kategori buku.
- **Validasi Penghapusan Kategori:** Sistem memeriksa apakah kategori masih digunakan oleh data buku sebelum mengizinkan penghapusan.

### Struktur File

```text
perpustakaan/
├── koneksi.php
├── index.php
├── create.php
├── store.php
├── edit.php
├── update.php
├── delete.php
├── kategori.php
├── simpan_kategori.php
├── edit_kategori.php
├── update_kategori.php
├── hapus_kategori.php
└── style.css
```

### Penjelasan Bagian Kode

1. **koneksi.php**  
   Menghubungkan aplikasi PHP dengan database MySQL.

2. **index.php**  
   Menampilkan daftar buku serta menyediakan fitur pencarian dan pengurutan data.

3. **store.php**  
   Memproses penambahan data buku ke dalam database dan melakukan validasi input.

4. **update.php**  
   Memproses perubahan data buku berdasarkan ID buku.

5. **kategori.php**  
   Menampilkan daftar kategori dan menyediakan halaman pengelolaan kategori buku.

6. **simpan_kategori.php**  
   Memproses penambahan kategori baru.

7. **edit_kategori.php dan update_kategori.php**  
   Menampilkan formulir dan memproses perubahan nama kategori.

8. **hapus_kategori.php**  
   Memproses penghapusan kategori dengan memeriksa apakah kategori masih digunakan oleh data buku.

### Pengembangan yang Dilakukan

#### 1. Pengurutan Data Buku
Menambahkan pilihan pengurutan agar pengguna dapat melihat daftar buku berdasarkan ID, judul, dan tahun terbit. Fitur pencarian tetap dapat digunakan bersamaan dengan pengurutan.

#### 2. Pengelolaan Kategori Buku
Menambahkan halaman khusus untuk mengelola kategori buku. Pengguna dapat menambahkan, mengubah, dan menghapus kategori.

Sistem juga melakukan pemeriksaan sebelum penghapusan. Jika kategori masih digunakan oleh data buku, sistem akan menampilkan pesan bahwa kategori tidak dapat dihapus.

**Catatan:** Data kategori disimpan dalam tabel tersendiri. Nilai kategori pada tabel buku masih berupa teks, sehingga perubahan nama kategori belum otomatis mengubah nilai kategori pada data buku yang sudah tersimpan.

### Dokumentasi Tampilan

#### 1. Halaman Utama
Menampilkan daftar buku yang tersimpan di database.

![Halaman Utama](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/halaman-utama(2).png)

#### 2. Pengurutan Data Buku
Menampilkan pilihan pengurutan berdasarkan judul dan tahun terbit.

![Pengurutan Buku](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/pengurutan-buku.png)

#### 3. Halaman Kelola Kategori
Menampilkan daftar kategori buku beserta fitur tambah, edit, dan hapus.

![Kelola Kategori](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/kelola-kategori.png)

#### 4. Tambah Kategori
Menampilkan proses penambahan kategori buku.

![Tambah Kategori](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/tambah-kategori.png)

#### 5. Edit Kategori
Menampilkan proses mengubah nama kategori.

![Edit Kategori](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/edit-kategori.png)

#### 6. Validasi Hapus Kategori

**Konfirmasi sebelum kategori dihapus:**

![Konfirmasi Hapus Kategori](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/konfirmasi-hapus-kategori.png)

**Pesan ketika kategori masih digunakan oleh buku:**

![Validasi Hapus Kategori](Tugas05_dan_Tugas06/Perpustakaan_Tugas06/validasi-hapus-kategori.png)

### Kendala yang Dihadapi

Saat memeriksa data kategori melalui phpMyAdmin, sempat terjadi kesalahan karena database dan tabel yang dibuka bukan database yang digunakan oleh aplikasi.

**Penyelesaian:**
1. Membuka phpMyAdmin.
2. Memilih database `perpustakaan`.
3. Membuka tabel `kategori`.
4. Memastikan data kategori tersimpan pada database yang benar.

### Kesimpulan

Melalui praktikum ini, aplikasi pengelolaan data buku perpustakaan dikembangkan dengan menambahkan fitur pengurutan data buku dan pengelolaan kategori. Pengembangan ini bertujuan untuk mempermudah pengguna dalam mencari, mengurutkan, dan mengelola data buku serta kategori perpustakaan.
