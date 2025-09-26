<?php
// =======================================
// VARIABLE DAN FUNCTION SCOPE DI PHP
// =======================================

// 1. Global Scope
// Variabel yang dibuat di luar function hanya bisa diakses di luar function
$nama = "Fauzi";

function cetakNama() {
    // echo $nama; // ERROR! karena $nama tidak dikenal dalam lingkup fungsi
    echo "Di dalam function tidak bisa akses langsung variabel global<br>";
}

cetakNama();
echo "Variabel global: " . $nama . "<br>"; // Berhasil

// =======================================

// 2. Local Scope
// Variabel yang dibuat di dalam function hanya bisa diakses di dalam function
function buatUmur() {
    $umur = 20; // variabel local
    echo "Umur di dalam function: " . $umur . "<br>";
}
buatUmur();
// echo $umur; // ERROR! karena $umur hanya dikenal di dalam function

// =======================================

// 3. Global Keyword
// Untuk mengakses variabel global di dalam function, gunakan keyword `global`
$alamat = "Yogyakarta";

function cetakAlamat() {
    global $alamat; // mengambil variabel global
    echo "Alamat diakses dalam function: " . $alamat . "<br>";
}
cetakAlamat();

// =======================================

// 4. $GLOBALS Array
// Cara lain mengakses variabel global di dalam function
$pekerjaan = "Programmer";

function cetakPekerjaan() {
    echo "Pekerjaan diakses dengan \$GLOBALS: " . $GLOBALS['pekerjaan'] . "<br>";
}
cetakPekerjaan();

// =======================================

// 5. Static Scope
// Variabel static menyimpan nilainya meskipun function selesai dipanggil
function hitung() {
    static $counter = 0; // static variable
    $counter++;
    echo "Counter saat ini: " . $counter . "<br>";
}

hitung(); // 1
hitung(); // 2
hitung(); // 3
