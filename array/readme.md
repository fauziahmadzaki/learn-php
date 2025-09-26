# 📦 Belajar Array di PHP

## 📌 Deskripsi

Array adalah variabel yang dapat menyimpan banyak nilai sekaligus.  
Di PHP ada beberapa jenis array: **Indexed Array**, **Associative Array**, dan **Multidimensional Array**.

---

## 📂 1. Indexed Array

Array dengan **index angka** (dimulai dari 0).

```php
$buah = ["Apel", "Jeruk", "Mangga"];

echo $buah[0]; // Output: Apel
echo $buah[2]; // Output: Mangga

// Menambahkan elemen baru
$buah[] = "Pisang";
echo $buah[3]; // Output: Pisang


📌 Penjelasan:

$buah[0] → elemen pertama (Apel).

$buah[2] → elemen ketiga (Mangga).

$buah[] → menambahkan elemen otomatis ke index terakhir.

📂 2. Associative Array

Array dengan key berupa string.

$mahasiswa = [
    "nama" => "Fauzi Ahmad Zaki",
    "umur" => 19,
    "jurusan" => "Informatika"
];

echo $mahasiswa["nama"];    // Output: Fauzi Ahmad Zaki
echo $mahasiswa["jurusan"]; // Output: Informatika

// Menambahkan data baru
$mahasiswa["semester"] = 3;


📌 Penjelasan:

$mahasiswa["nama"] → akses berdasarkan key.

Bisa menambahkan key baru seperti "semester".

📂 3. Multidimensional Array

Array di dalam array, sering dipakai untuk data berbentuk tabel.

$kelas = [
    ["Andi", 18, "Informatika"],
    ["Budi", 19, "Sistem Informasi"],
    ["Cici", 20, "Teknik Komputer"]
];

echo $kelas[0][0]; // Output: Andi
echo $kelas[2][2]; // Output: Teknik Komputer


📌 Penjelasan:

$kelas[0][0] → baris ke-1 kolom ke-1.

$kelas[2][2] → baris ke-3 kolom ke-3.

📂 4. Looping Array dengan Foreach

foreach memudahkan perulangan elemen array.

$buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

foreach ($buah as $item) {
    echo "Buah: " . $item . "<br>";
}


📌 Output:

Buah: Apel
Buah: Jeruk
Buah: Mangga
Buah: Pisang


Contoh dengan associative array:

$mahasiswa = [
    "nama" => "Fauzi Ahmad Zaki",
    "umur" => 19,
    "jurusan" => "Informatika",
    "semester" => 3
];

foreach ($mahasiswa as $key => $value) {
    echo $key . " : " . $value . "<br>";
}


📌 Output:

nama : Fauzi Ahmad Zaki
umur : 19
jurusan : Informatika
semester : 3

📂 5. Fungsi Array Bawaan

Beberapa fungsi bawaan PHP untuk array:

$buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

echo count($buah);             // Output: 4
print_r(array_keys($buah));    // Menampilkan semua index/key
print_r(array_values($buah));  // Menampilkan semua value

📌 Kesimpulan

Indexed Array → pakai index angka.

Associative Array → pakai key string.

Multidimensional Array → array di dalam array.

Gunakan foreach untuk looping array dengan mudah.

PHP punya banyak fungsi bawaan array seperti count(), array_keys(), dan array_values().
```
