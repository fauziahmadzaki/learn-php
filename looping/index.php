<?php

// Looping in PHP bisa menggunakan for atau while & do while

// 1. For
// For digunakan untuk case dimana kita tau kapan akan berakhir sebuah looping (Define loop)

for($i = 1; $i <= 10; $i++){
    echo "Hello ".$i."x"; // Mencetak i sebanyak 10 kali
}

// 2. While
// While juga bisa digunakan sama seperti for, bedanya while berdasarkan nilai boolean dari suatu ekspresi, bisa juga dikombinasikan dengan operator logika lain
$controlVariable = true;
$i = 1;
while($controlVariable){
    $i++;
    echo "Hello ".$i."x"; // Mencetak i sebanyak 10 kali
    if($i <= 10){ // jika i sudah mencapai 10 -> ubah nilai control variabel menjadi false agar looping berhenti
        $controlVariable = false;
    }
}
// 3. Do While
do{
    echo "Halo";
}while(false); // do while sama seperti while penggunannya, bedanya walaupun kontrolVariabel berniilai false atau yang pasti tidak looping, block tetap akan dijalankan untuk pertama kali saja

