<?php

// crea una struttura a classi sfruttando l’ereditarieta' e seguendo queste semplici regole:

// -le classi non devono avere attributi;
// - ogni classe avra' un metodo specifico protected per stampare la sua specializzazione;
// - non puoi realizzare metodi definiti public per stampare il risultato;
// - l’unico metodo public ammesso e' il costrutture.

class Vertebrates {
    public function __construct() {
        $this->printVertebrates();
    }
    protected function printVertebrates() {
        echo "Sono un animale Vertebrato \n";
    }
}

class WarmBlooded extends Vertebrates{
    public function __construct(){
        parent::__construct();
        $this->printWarmBlooded();
    }
    protected function printWarmBlooded(){
        echo "Sono un animale a Sangue Caldo \n";
    }
}

class Mammals extends WarmBlooded{
    public function __construct(){
        parent::__construct();
        $this->printMammals();
    }
    protected function printMammals(){
        echo "ROARR! \n";
    }
}

class Birds extends WarmBlooded{
    public function __construct(){
        parent::__construct();
        $this->printBirds();    
    }
    protected function printBirds(){
        echo "CIP CIP! \n";
    }
}




class ColdBlooded extends Vertebrates{
    public function __construct(){
        parent::__construct();
    $this->printColdblooded();    
}
    protected function printColdblooded(){
        echo "Sono un animale a Sangue Freddo \n";
    }
}

class Amphibians extends ColdBlooded{
    public function __construct(){
        parent::__construct();
    $this->printAmphibians();    
}
protected function printAmphibians(){
    echo "CRA CRA! \n";
}
}

class Reptiles extends ColdBlooded{
    public function __construct(){
        parent::__construct();
        $this->printReptiles();    
    }
    protected function printReptiles(){
        echo "SSSSS! \n";
    }
}

class Fish extends ColdBlooded{
    public function __construct(){
        parent::__construct();
        $this->printFish();    
    }
    protected function printFish(){
        echo "SPLASH! \n";
    }
}

$lion = new Mammals();
$canary = new Birds();
$magikarp = new Fish();
$snake = new Reptiles();
$frog = new Amphibians();