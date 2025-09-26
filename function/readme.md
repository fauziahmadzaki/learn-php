# 🔧 Belajar Function di PHP

## 📌 Deskripsi

Fungsi adalah **sub program** yang bisa dipanggil berkali-kali (reusable).  
Dengan fungsi, kode menjadi lebih rapi, modular, dan mudah dikelola.

Di PHP ada dua jenis fungsi:

1. **Built-in function** → fungsi bawaan dari PHP.
2. **User-defined function** → fungsi buatan kita sendiri.

---

## 📂 1. PHP Built-in Function

Contoh fungsi bawaan PHP adalah `date()` yang digunakan untuk menampilkan tanggal dan waktu.

```php
echo date("l jS \of F Y h:i:s A");
📌 Output contoh:

yaml
Copy code
Monday 23rd of September 2025 09:30:12 AM
📂 2. User-defined Function
Fungsi yang kita buat sendiri.
Deklarasi fungsi menggunakan keyword function.

php
Copy code
function sayHello() {
    echo "Hello World";
}

// Pemanggilan fungsi
sayHello(); // Output: Hello World
📂 3. Function dengan Argument
Fungsi bisa menerima parameter/argument.

php
Copy code
function retrieveNumberAndCount($numberA, $numberB) {
    echo $numberA * $numberB;
}

retrieveNumberAndCount(20, 10); // Output: 200
📌 Penjelasan:

$numberA dan $numberB adalah argument.

Nilai dikalikan lalu ditampilkan.

📂 4. Function dengan Return
Fungsi bisa mengembalikan nilai (return value).

php
Copy code
function returnNumber($number) {
    return $number * 2;
}

$hasil = returnNumber(20);
echo $hasil; // Output: 40
📌 Penjelasan:

return mengembalikan nilai ke pemanggil fungsi.

Nilai bisa disimpan dalam variabel atau dipakai lagi di program lain.

📌 Kesimpulan
Built-in function → bawaan dari PHP (contoh: date(), strlen(), var_dump()).

User-defined function → fungsi buatan sendiri dengan function namaFungsi().

Fungsi bisa menerima argument dan bisa mengembalikan nilai (return).
```
