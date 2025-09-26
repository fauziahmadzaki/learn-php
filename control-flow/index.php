<?php
#Control flow pada PHP (IF-ELSE & SWITCH CASE)
    // if
    // Akan menjalankan block kode jika kondisi dalam if terpenuhi
    $nilaiKebeneran = true;

    if($nilaiKebeneran){
        echo "Kode berjalan";
    }else{
        echo "Kode tidak berjalan";
    }

    $nilaiAngka = 1;
    // else if -> bisa menambahkan kondisi lain, dalam kasus ini jika nilaiAngka sama dengan 1 dan 2 atau tidak sama sekali akan ada kondisinya
    if($nilaiAngka == 1){ 
        echo "Nilai saat ini 1"; // jika nilaiAngka adalah 1 maka lakukan block ini
    }elseif($nilaiAngka == 2){
        echo "Nilai angka saat ini 2"; // jika nilaiAngka adalah 2 maka lakukan block ini
    }else{
        echo "Nilai berisi nilai lain selain 1 dan 2"; // jika nilaiAngka adalah selain diatas maka lakukan
    }
    
    // ada lagi menggunakan switch-case
    switch($nilaiAngka){
        case 1:
            echo "Nilai saat ini 1"; // jika nilaiAngka adalah 1 maka lakukan block ini
            break; // break untuk memberhentikan kode saat kondisi dalam suatu case terpenuhi
        case 2:
            echo "Nilai saat ini 1"; // jika nilaiAngka adalah 1 maka lakukan block ini
            break;
        default:
            echo "Nilai saat ini 1"; // jika nilaiAngka adalah 1 maka lakukan block ini
    }

?>
