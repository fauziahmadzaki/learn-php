<?php

// Operator aritmatika
$a = 5;
$b = 5;
$c = 2;
// 1. Penjumlahan
$penjumlahan = $a + $b;
// 2. Pengurangan
$pengurangan = $a - $c;
// 3. Pembagian
$pembagian = $a / $b;
// 4. Perkalian 
$perkalian = $a * $b;
// Mp

// Operator Logika

// > Lebih besar dari
$lebihDari = 3 > 2; // true
$lebihDari = 2 > 2; // false
$lebihDari = 2 > 3; // false

// > Lebih  besar atau sama dengan dari
$lebihDari = 3 >= 2; // true
$lebihDari = 2 >= 2; // true
$lebihDari = 2 >= 3; // false

// > Kurang dari
$lebihDari = 2 < 3; // true
$lebihDari = 3 < 2; // false
$lebihDari = 2 < 2; // false

// > Kurang dari atau sama dengan dari
$lebihDari = 2 <= 3; // true
$lebihDari = 2 <= 2; // true
$lebihDari = 3 <= 2; // false

// == Sama dengan 
$samaDengan = 1 == 1; // true;
$samaDengan = 1 == "1"; //true;
$samaDengan = 1 == 2; // false;

// === Sama dengan (lebih strict karena tipe data juga dibandingkan
$samaDenganStrict = 1 == 1; // true;
$samaDenganStrict = 1 == "1"; // false;
$samaDenganStrict = 1 == 2 ; // false;

// != Tidak sama dengan
$tidakSama = 1 != 2; //true
$tidakSama = 1 != 1; //false

// && AND
$and = true && true; // true
$and = true && false; // false
// || OR
$or = true || true; // true
$or = true || false; // true
$or = false || false; // false

// ! NOT
$not = !true; // false
$not = !false; // true



