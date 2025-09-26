<?php

// Function
// Sebuah konsep membuat sub program yang dapat direusable di program & sub program lain

// 1. PHP builtin function
echo "<p>Date</p>";
echo date("l jS \of F Y h:i:s A")."<br/>"; // date & formatting



// 2. User define function declaration 
function sayHello(){
    echo "Hello World";
}

// 3. Function arguments
function retrieveNumberAndCount($numberA, $numberB){ // variable number yang didalam kurung itu disebut sebagai argument
    // argumen boleh lebih dari satu
    echo $numberA*$numberB; // akan mengalikan numberA dengan numberB dan mencetaknya
}

// 4. Function return
// sebuah function bisa mengembalikan nilai yang bisa dipakai di dalam variable atau program lain
function returnNumber($number){
    return $number * 2; // Mengalikan number dengan 2 dan hasilnya bisa disimpan dalam variable
}

// Call function

retrieveNumberAndCount(20, 10);
sayHello(); //Will trigger and run function and print hello world
$hasil = returnNumber(20);
echo $hasil;


