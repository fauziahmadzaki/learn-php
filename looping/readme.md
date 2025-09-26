# 🔁 Belajar Looping di PHP

## 📌 Deskripsi

Looping (perulangan) digunakan untuk menjalankan blok kode secara berulang selama kondisi tertentu terpenuhi.  
Di PHP, terdapat beberapa jenis perulangan umum: **`for`**, **`while`**, dan **`do while`**.

---

## 📂 1. For Loop

Digunakan ketika kita sudah tahu kapan perulangan akan berhenti (jumlah perulangan jelas).

```php
for ($i = 1; $i <= 10; $i++) {
    echo "Hello " . $i . "x";
}
📌 Penjelasan:

$i = 1 → nilai awal.

$i <= 10 → kondisi perulangan (akan berhenti jika salah).

$i++ → increment (naik +1 setiap loop).

Output akan mencetak "Hello 1x" sampai "Hello 10x".

📂 2. While Loop
Digunakan ketika perulangan bergantung pada ekspresi boolean.
Looping akan berjalan selama kondisi bernilai true.

php
Copy code
$controlVariable = true;
$i = 1;

while ($controlVariable) {
    $i++;
    echo "Hello " . $i . "x";

    if ($i <= 10) {
        $controlVariable = false; // menghentikan loop
    }
}
📌 Penjelasan:

Loop berjalan selama $controlVariable = true.

Jika kondisi diubah jadi false, perulangan berhenti.

📂 3. Do While Loop
Mirip dengan while, tetapi selalu menjalankan blok kode minimal sekali meskipun kondisi bernilai false.

php
Copy code
do {
    echo "Halo";
} while (false);
📌 Penjelasan:

Walaupun kondisinya false, "Halo" tetap dicetak sekali.

📌 Kesimpulan
Gunakan for → ketika jumlah perulangan sudah jelas.

Gunakan while → ketika perulangan tergantung kondisi boolean.

Gunakan do while → ketika ingin menjalankan kode minimal sekali walaupun kondisi tidak terpenuhi
```
