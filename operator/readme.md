# 🔢 Belajar Operator di PHP

## Deskripsi

File ini berisi contoh penggunaan **operator aritmatika** dan **operator logika** di PHP.  
Operator digunakan untuk melakukan operasi pada variabel atau nilai.

---

## 📂 Operator Aritmatika

Operator untuk melakukan perhitungan matematis.

```php
$a = 5;
$b = 5;
$c = 2;

// Penjumlahan
$penjumlahan = $a + $b; // 10

// Pengurangan
$pengurangan = $a - $c; // 3

// Pembagian
$pembagian = $a / $b;   // 1

// Perkalian
$perkalian = $a * $b;   // 25
📌 Ringkasan Operator Aritmatika

+ → penjumlahan

- → pengurangan

* → perkalian

/ → pembagian

% → modulus (sisa bagi)

📂 Operator Logika & Perbandingan
Digunakan untuk membandingkan nilai atau menggabungkan kondisi logika.

Perbandingan
// Lebih besar
3 > 2;   // true
2 > 3;   // false

// Lebih besar atau sama dengan
3 >= 2;  // true
2 >= 2;  // true
2 >= 3;  // false

// Kurang dari
2 < 3;   // true
3 < 2;   // false

// Kurang dari atau sama dengan
2 <= 3;  // true
2 <= 2;  // true
3 <= 2;  // false

// Sama dengan
1 == 1;    // true
1 == "1";  // true (tidak cek tipe data)
1 == 2;    // false

// Sama dengan (strict / cek tipe data juga)
1 === 1;   // true
1 === "1"; // false
1 === 2;   // false

// Tidak sama dengan
1 != 2;    // true
1 != 1;    // false
Logika Boolean
php
Copy code
// AND (&&)
true && true;   // true
true && false;  // false

// OR (||)
true || false;  // true
false || false; // false

// NOT (!)
!true;   // false
!false;  // true
📌 Kesimpulan
Operator aritmatika dipakai untuk perhitungan matematis.

Operator perbandingan digunakan untuk mengecek hubungan antar nilai.

Operator logika sering dipakai di kondisi if, while, dll.

Bedakan == (longgar) dengan === (strict / tipe data juga dicek).
```
