<?php

class Azienda{


    public $nome;
    public $indirizzo;
    public $tot_impiegati;
    public static $stipendio_medio = 1500;
    public static $totale = 0;

    public function __construct($nome_azienda, $sede, $dipendenti){
        $this->nome = $nome_azienda;
        $this->indirizzo = $sede;
        $this->tot_impiegati = $dipendenti;
    }

    public function checkIfGreater($int1, $int2){
        if($int1 > $int2){
            return true;
        }
        return flase;
    }


    public function printCheckEmployees($num = 0){
        if($this->checkIfGreater($this->tot_impiegati, $num)){
            echo "L'azienda $this->nome con sede $this->indirizzo ha ben $this->tot_impiegati dipendenti. \n";
        }else{
            echo "L'azienda $this->nome con sede in $this->indirizzo non ha abbastanza dipendenti. \n";
        }
    
    }

    public function calcoloCostoAnnuale($int){
        return $this->tot_impiegati * (self::$stipendio_medio * $int);
    }


    public function printCostoAnnuale($mesi = 12){
        echo "---$this->nome---\n";
        echo "Il costo annuale dell'ufficio $this->nome è di " .$this->calcoloCostoAnnuale($mesi) . " euro \n";
    }


        public function calcoloCostoprogressivo($mesi = 12){
        return self::$totale += $this->calcoloCostoAnnuale($mesi);
    }

    public static function printCostoTotale(){
        echo "La holding ha una previsione di spesa pari a: " . self::$totale . "\n";
    }


}






$company1 = new Azienda("Aulab", "Italia", 50);
$company2 = new Azienda("Pixar", "Francia", 23);
$company3 = new Azienda("Sony", "Giappone", 250);
$company4 = new Azienda("JBL", "Canada", 10);
$company5 = new Azienda("Proel", "India", 37);


$company1-> calcoloCostoprogressivo();
$company2-> calcoloCostoprogressivo();
$company3-> calcoloCostoprogressivo();
$company4-> calcoloCostoprogressivo();
$company5-> calcoloCostoprogressivo();

Azienda:: printCostoTotale();