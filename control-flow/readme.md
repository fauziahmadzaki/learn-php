# 🔀 Belajar Control Flow di PHP

## 📌 Deskripsi

Control flow (alur kontrol) digunakan untuk menentukan **alur logika program** berdasarkan kondisi tertentu.  
Di PHP, yang paling umum dipakai adalah **`if-else`** dan **`switch-case`**.

---

## 📂 IF – ELSE

`if` digunakan untuk mengeksekusi kode jika kondisi bernilai **true**.  
`else` digunakan jika kondisi tidak terpenuhi.  
`elseif` memungkinkan menambahkan kondisi tambahan.

```php
$nilaiKebeneran = true;

if ($nilaiKebeneran) {
    echo "Kode berjalan";
} else {
    echo "Kode tidak berjalan";
}
Contoh dengan elseif
php
Copy code
$nilaiAngka = 1;

if ($nilaiAngka == 1) {
    echo "Nilai saat ini 1";
} elseif ($nilaiAngka == 2) {
    echo "Nilai angka saat ini 2";
} else {
    echo "Nilai berisi nilai lain selain 1 dan 2";
}
📌 Hasil yang mungkin muncul:

Jika $nilaiAngka = 1 → Nilai saat ini 1

Jika $nilaiAngka = 2 → Nilai angka saat ini 2

Jika nilai lain → Nilai berisi nilai lain selain 1 dan 2

📂 SWITCH – CASE
Digunakan untuk mengecek banyak kemungkinan nilai variabel, biasanya lebih rapi daripada if-elseif yang panjang.

php
Copy code
$nilaiAngka = 1;

switch ($nilaiAngka) {
    case 1:
        echo "Nilai saat ini 1";
        break;
    case 2:
        echo "Nilai saat ini 2";
        break;
    default:
        echo "Nilai selain 1 dan 2";
}
📌 Penjelasan:

case → berisi nilai yang dibandingkan dengan $nilaiAngka.

break → menghentikan eksekusi setelah satu kondisi terpenuhi.

default → dijalankan jika tidak ada case yang cocok.

📌 Kesimpulan
Gunakan if-else untuk kondisi yang lebih kompleks (bisa melibatkan operator logika).

Gunakan switch-case ketika kondisi hanya membandingkan satu variabel dengan banyak nilai tetap.

Jangan lupa break pada setiap case, supaya kode tidak lanjut ke case berikutnya.
```
