<?php

//<!-- crea una struttura a classi sfruttando l’ereditarieta' e seguendo queste semplici regole:
// le classi non devono avere attributi;
// ogni classe avra' un metodo specifico protected per stampare la sua specializzazione;
// non puoi realizzare metohttps://aulab-hackademy.s3.eu-south-1.amazonaws.com/attachments/0KrEES0h22tgKnX0nfaNoEhk713aRUs8RUdFFwPn.pngdi definiti public per stampare il risultato;
// l’unico metodo public ammesso e' il costrutture. -->//

class Vertebrates{
    protected function tipo(){
        echo "Sono un Vertebrato \n";
    }
}

class Warm_Blooded extends Vertebrates{
    public function __construct(){
        $this->tipo2();
    }
    protected function tipo2(){
        Parent::tipo();
       echo "Sono un Animale A Sangue Caldo \n";
    }
}

class Mammals extends Warm_Blooded{
    public function __construct(){
        $this->tipo3();
    }
    protected function tipo3(){
        Parent::tipo2();
       echo "Sono un Mammifero \n";
    }
}


class Birds extends Warm_Blooded{
    public function __construct(){
        $this->tipo4();
    }
    protected function tipo4(){
        Parent::tipo2();
       echo "Sono un Uccello \n";
    }
}

class Cold_Blooded extends Vertebrates{
    public function __construct(){
        $this->tipo2();
    }
    protected function tipo2(){
        Parent::tipo();
       echo "Sono un Animale A Sangue Freddo \n";
    }
}

class Fish extends Cold_Blooded{
    public function __construct(){
        $this->tipo5();
    }
    protected function tipo5(){
        Parent::tipo2();
       echo "Splash! \n";
    }
}


$bello= new Fish;