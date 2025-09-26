<?php

echo "Variable";

// Variable dalam php diawali dengan tanda $
$nama = "Fauzi Ahmad Zaki"; // String / text
$umur = 19; // integer / number
$beratBadan = 60.5; // integer / number
$sudahMenikah = false; // boolean

$hobi = ['Main game', 'Ngoding', 'Mbolang']; // Array

$nilaiSMK = [
    "TKJ" => 90,
    "AGAMA" => 85,
    "MATEMATIKA" => 90 
]; // array yang punya key & value
?>
<h1>Belajar Variable DI PHP</h1>
<?php var_dump($nama);?>
<br>
<?php var_dump($umur);?>
<br>
<?php var_dump($beratBadan);?>
<br>
<?php var_dump($sudahMenikah);?>
<br>
<?php var_dump($hobi);?>
<br>
<?php var_dump($nilaiSMK);?>
