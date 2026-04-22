<?php

class Kendaraan {

    final public function mesin() {
        echo "Mesin standar";
    }

}

class Mobil extends Kendaraan {

    // ERROR jika override:
    // public function mesin() {
    //     echo "Mesin mobil";
    // }

    public function info() {
        echo "Ini adalah Mobil. ";
        $this->mesin(); // memanggil final method dari parent
    }

}

$mobil = new Mobil();
$mobil->info();
