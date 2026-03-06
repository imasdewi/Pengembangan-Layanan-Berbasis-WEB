<?php

class Person {
    // Properti (Attributes)
    public $firstName;
    public $lastName;

    // Method untuk menyapa
    public function sayHello($name) {
        return "Hello $name, my name is $this->firstName";
    }

    // Method untuk perpisahan
    public function sayGoodBye($name) {
        return "Good bye $name, from $this->firstName";
    }
}

class Car {
    // Properti (Attributes)
    public $name;
    public $brand;

    // Method untuk menyalakan mesin
    public function startEngine() {
        return "Engine started for $this->brand $this->name...";
    }

    // Method untuk mematikan mesin
    public function stopEngine() {
        return "Engine stopped for $this->brand $this->name.";
    }
}

// PROSES (CREATE OBJECTS)

// 1. Objek dari Class Person [cite: 15, 18, 19]
$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Prasetyo";

$joko = new Person();
$joko->firstName = "Pratama";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Imas";
$budi->lastName = "Dewi";

// 2. Objek dari Class Car [cite: 30, 31, 32, 33]
$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$ayla = new Car();
$ayla->name = "Ayla";
$ayla->brand = "Daihatsu";

$hrv = new Car();
$hrv->name = "HR-V";
$hrv->brand = "Honda";


// MENAMPILKAN HASIL OUTPUT

echo "<h2>Hasil Output Class Person:</h2>";
echo $eko->sayHello("Dewi") . "<br>";
echo $joko->sayHello("Pratama") . "<br>";
echo $budi->sayGoodBye("Semuanya") . "<br>";

echo "<hr>";

echo "<h2>Hasil Output Class Car:</h2>";
echo $avanza->startEngine() . "<br>";
echo $ayla->startEngine() . "<br>";
echo $hrv->stopEngine() . "<br>";

?>