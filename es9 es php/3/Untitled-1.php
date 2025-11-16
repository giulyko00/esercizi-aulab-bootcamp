<?php

// ZOO
// animale generico
class animal
{
    // attributes
    public $size;
    public $age;
    public $health;
    public static $counter=0;

    // constructor
    public function __construct($taglia, $età, $salute) {
        $this->size=$taglia;
        $this->age=$età;
        $this->health=$salute;
        self::$counter++;
    }

    // method
    public function describe() {
        echo "esemplare di taglia $this->size, $this->age anni, salute $this->health";
    }
}


// classi animali
class parrot extends animal
{
    // attributes
    public $colors = [];

    // constructor
    public function __construct($taglia, $età, $salute, $colori) {
        parent::__construct($taglia, $età, $salute);
        $this->colors=$colori;
    }

    // method
    public function colors() {
        echo "esemplare di taglia $this->size, $this->age anni, salute $this->health, $this->colors";
    }
}


class zebra extends animal
{
    // attributes
    public $stripes;

    // constructor
    public function __construct($taglia, $età, $salute, $strisce) {
        parent::__construct($taglia, $età, $salute);
        $this->stripes=$strisce;
    }

    // method
    public function stripes() {
        echo "esemplare di taglia $this->size, $this->age anni, salute $this->health e $this->stripes strisce";
    }
}


class dog extends animal
{
    // attributes
    public $stripes;

    // constructor
    public function __construct($taglia, $età, $salute, $razza) {
        parent::__construct($taglia, $età, $salute);
        $this->breed=$razza;
    }

    // method
    public function stripes() {
        echo "esemplare di taglia $this->size, $this->age anni, salute $this->health, $this->breed";
    }
}


class shark extends animal
{
    // attributes
    public $teeth;

    // constructor
    public function __construct($taglia, $età, $salute, $denti) {
        parent::__construct($taglia, $età, $salute);
        $this->teeth=$denti;
    }

    // method
    public function stripes() {
        echo "esemplare di taglia $this->size, $this->age anni, salute $this->health, denti $this->teeth";
    }
}

echo animal::$counter;
$gesu = new zebra('media', '33', 'buona', '50');
$gesu->stripes();