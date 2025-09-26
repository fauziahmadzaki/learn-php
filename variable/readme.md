# 📘 Belajar Variabel di PHP

## Deskripsi

Repository ini berisi contoh dasar penggunaan **variabel di PHP**.  
Variabel di PHP selalu diawali dengan tanda **`$`** dan dapat menyimpan berbagai macam tipe data seperti string, integer, float, boolean, array, dan array asosiatif.

---

## 📂 Isi Program

### 1. Variabel Dasar

```php
$nama = "Fauzi Ahmad Zaki"; // String (teks)
$umur = 19;                 // Integer (bilangan bulat)
$beratBadan = 60.5;         // Float (bilangan desimal)
$sudahMenikah = false;      // Boolean (true/false)
2. Variabel Array
php
Copy code
$hobi = ['Main game', 'Ngoding', 'Mbolang'];
3. Array Asosiatif
php
Copy code
$nilaiSMK = [
    "TKJ" => 90,
    "AGAMA" => 85,
    "MATEMATIKA" => 90
];
4. Menampilkan Data
Untuk menampilkan isi variabel beserta tipenya digunakan fungsi var_dump():

php
Copy code
var_dump($nama);
var_dump($umur);
var_dump($beratBadan);
var_dump($sudahMenikah);
var_dump($hobi);
var_dump($nilaiSMK);
🖥️ Contoh Output
php
Copy code
string(16) "Fauzi Ahmad Zaki"
int(19)
float(60.5)
bool(false)
array(3) { [0]=> string(9) "Main game" [1]=> string(6) "Ngoding" [2]=> string(7) "Mbolang" }
array(3) { ["TKJ"]=> int(90) ["AGAMA"]=> int(85) ["MATEMATIKA"]=> int(90) }
📌 Kesimpulan
Variabel di PHP fleksibel, tidak perlu mendefinisikan tipe data secara eksplisit.

Bisa menyimpan berbagai tipe data: string, angka, boolean, array, dan objek.

Untuk melihat detail tipe data dan nilai, gunakan fungsi var_dump().
```
