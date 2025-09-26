# 🌐 Belajar Variable & Function Scope di PHP

## 📌 Deskripsi

Dalam PHP, variabel memiliki **scope** (cakupan) yang menentukan di mana variabel bisa diakses.  
Scope terbagi menjadi **global**, **local**, **static**, dan bisa juga diakses dengan **`global` keyword** atau **`$GLOBALS` array**.

---

## 📂 1. Global Scope

Variabel yang dibuat di luar fungsi hanya bisa diakses di luar fungsi.

```php
$nama = "Fauzi";

function cetakNama() {
    echo "Tidak bisa akses \$nama langsung di dalam function<br>";
}

cetakNama();
echo "Variabel global: " . $nama . "<br>";
📌 Hasil:

Di dalam function → error jika langsung akses $nama.

Di luar function → bisa digunakan.

📂 2. Local Scope
Variabel yang dibuat di dalam function hanya bisa diakses di dalam function.

php
Copy code
function buatUmur() {
    $umur = 20; // variabel local
    echo "Umur di dalam function: " . $umur . "<br>";
}

buatUmur();
// echo $umur; // ERROR: variabel $umur tidak dikenal di luar function
📌 Hasil:

$umur hanya tersedia di dalam function buatUmur().

📂 3. Global Keyword
Gunakan global untuk mengakses variabel global di dalam function.

php
Copy code
$alamat = "Yogyakarta";

function cetakAlamat() {
    global $alamat;
    echo "Alamat diakses dalam function: " . $alamat . "<br>";
}

cetakAlamat();
📌 Hasil:
Alamat diakses dalam function: Yogyakarta

📂 4. $GLOBALS Array
Alternatif lain untuk mengakses variabel global dari dalam function.

php
Copy code
$pekerjaan = "Programmer";

function cetakPekerjaan() {
    echo "Pekerjaan: " . $GLOBALS['pekerjaan'] . "<br>";
}

cetakPekerjaan();
📌 Hasil:
Pekerjaan: Programmer

📂 5. Static Scope
Variabel static akan menyimpan nilainya meskipun function selesai dipanggil.

php
Copy code
function hitung() {
    static $counter = 0;
    $counter++;
    echo "Counter: " . $counter . "<br>";
}

hitung(); // Output: 1
hitung(); // Output: 2
hitung(); // Output: 3
📌 Hasil:

Pemanggilan pertama → 1

Kedua → 2

Ketiga → 3

📌 Kesimpulan
Global → hanya bisa dipakai di luar function.

Local → hanya bisa dipakai di dalam function.

global keyword → cara untuk menggunakan variabel global di dalam function.

$GLOBALS → array superglobal untuk akses variabel global di mana saja.

static → variabel yang nilainya tidak hilang setelah function selesai.
```
