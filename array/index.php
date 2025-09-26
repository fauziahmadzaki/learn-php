<?php
// =======================================
// ARRAY DI PHP
// =======================================

// 1. Indexed Array (array dengan index angka)
$buah = ["Apel", "Jeruk", "Mangga"]; 
// Index dimulai dari 0: Apel(0), Jeruk(1), Mangga(2)

// Akses elemen array
echo $buah[0]; // Output: Apel
echo $buah[2]; // Output: Mangga

// Menambahkan elemen baru
$buah[] = "Pisang"; // otomatis masuk index terakhir
echo $buah[3]; // Output: Pisang

// =======================================

// 2. Associative Array (array dengan key berupa string)
$mahasiswa = [
    "nama" => "Fauzi Ahmad Zaki",
    "umur" => 19,
    "jurusan" => "Informatika"
];

// Akses data array associative pakai key
echo $mahasiswa["nama"];    // Output: Fauzi Ahmad Zaki
echo $mahasiswa["jurusan"]; // Output: Informatika

// Menambahkan data baru
$mahasiswa["semester"] = 3;
echo $mahasiswa["semester"]; // Output: 3

// =======================================

// 3. Multidimensional Array (array di dalam array)
$kelas = [
    ["Andi", 18, "Informatika"], 
    ["Budi", 19, "Sistem Informasi"], 
    ["Cici", 20, "Teknik Komputer"]
];

// Akses data multidimensional
echo $kelas[0][0]; // Output: Andi (baris 0 kolom 0)
echo $kelas[2][2]; // Output: Teknik Komputer (baris 2 kolom 2)

// =======================================

// 4. Looping Array dengan Foreach
foreach ($buah as $item) {
    echo "Buah: " . $item . "<br>";
}
// Output:
// Buah: Apel
// Buah: Jeruk
// Buah: Mangga
// Buah: Pisang

foreach ($mahasiswa as $key => $value) {
    echo $key . " : " . $value . "<br>";
}
// Output:
// nama : Fauzi Ahmad Zaki
// umur : 19
// jurusan : Informatika
// semester : 3

// =======================================

// 5. Beberapa Fungsi Array Bawaan
echo count($buah); // menghitung jumlah elemen array $buah -> Output: 4
print_r(array_keys($mahasiswa)); // menampilkan semua key dari array associative
print_r(array_values($mahasiswa)); // menampilkan semua value dari array associative
