<?php

include "Mahasiswa.php";
include "MahasiswaBaru.php";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI2 = new Mahasiswa();
$mahasiswaTI3 = new MahasiswaBaru();
$mahasiswaTI3->setAsalSekolah("SMKN 2 Kendal");


$mahasiswaTI->setData('A11.2024.16002', 'Tia', 'Teknik Informatika');   
$mahasiswaTI2->setData('A11.2024.16024', 'Octa', 'Teknik Informatika');  
$mahasiswaTI3->setData('A11.2024.16015', 'Ade', 'Teknik Informatika');  

$mahasiswaTI->print();
echo "<br>";
$mahasiswaTI2->print();
echo "<br>";
$mahasiswaTI3->print();
echo "<br>";


