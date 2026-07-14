<?php

    class Carro{
        //Nome de classe começa com letra maiúscula
        //Atributos
        //Modificadores de acesso: public, private, protected
        public $marca;
        public $modelo;
        protected $portas;
        public $cor;
        public $ligado = false;

        public function Definir_portas($qtde_portas){
            if($qtde_portas < 5 && $qtde_portas > 0 && $qtde_portas % 2 == 0){
                $this->portas = $qtde_portas;
            }else{
                echo "É preciso um número de portas como: 2 ou 4";
            }
        }
        
        //os métodos acessam os atributos com o $this->atributo
        public function Ligar(){
            $this-> ligado = true;
            
        }

        public function Desligar(){
            $this-> ligado = false;
            
        }

        public function Dados_carro(){
            echo $this->marca. "<br>";
            echo $this->modelo. "<br>";
            echo $this->portas. "<br>";
            echo $this->cor. "<br>";
            echo $this->ligado. "<br>";
        }
    }//Fim da classe
    
    $car1 = new Carro();
    $car1-> marca = "Fiat";
    $car1-> modelo = "Uno";
    $car1-> Definir_portas(2);
    //$car1-> portas = 2;
    $car1-> cor = "Cinza";
    $car1->ligar();
    $car1->Dados_carro();
    //demosntra estrutura mais simples
    echo"<pre>";
    print_r($car1);
    echo"</pre>";
    echo"<hr>";
    //demostra estrutura completa
    echo"<pre>";
    var_dump($car1);
    echo"<pre>";

?>