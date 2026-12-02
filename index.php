<?php

class Vertebrate
{
    public function __construct()
    {
        $this->printVertebrate();
    }

    protected function printVertebrate()
    {
        echo "Sono un animale Vertebrato" . PHP_EOL;
    }
}

// Sangue caldo
class WarmBlooded extends Vertebrate
{
    public function __construct()
    {
        parent::__construct();
        $this->printWarmBlooded();
    }

    protected function printWarmBlooded()
    {
        echo "Sono un animale a Sangue Caldo" . PHP_EOL;
    }
}

class Mammal extends WarmBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->printMammal();
    }

    protected function printMammal()
    {
        echo "Roar!" . PHP_EOL;
    }
}

class Bird extends WarmBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->printBird();
    }

    protected function printBird()
    {
        echo "Cip cip!" . PHP_EOL;
    }
}

// Sangue freddo
class ColdBlooded extends Vertebrate
{
    public function __construct()
    {
        parent::__construct();
        $this->printColdBlooded();
    }

    protected function printColdBlooded()
    {
        echo "Sono un animale a Sangue Freddo" . PHP_EOL;
    }
}

class Fish extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->printFish();
    }

    protected function printFish()
    {
        echo "Splash!" . PHP_EOL;
    }
}

class Reptile extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->printReptile();
    }

    protected function printReptile()
    {
        echo "Ssss!" . PHP_EOL;
    }
}

class Amphibian extends ColdBlooded
{
    public function __construct()
    {
        parent::__construct();
        $this->printAmphibian();
    }

    protected function printAmphibian()
    {
        echo "Cra cra!" . PHP_EOL;
    }
}

// Prove
$magikarp = new Fish();
echo PHP_EOL;
$lion = new Mammal();