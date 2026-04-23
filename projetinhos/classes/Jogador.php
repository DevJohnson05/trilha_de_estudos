<?php 
    namespace classes;

    class Jogador
    {
        protected int $jogada;

        public function Fazerjogada() {
            echo PHP_EOL."--------------------".PHP_EOL;
            echo "| Faça sua jogada  |".PHP_EOL;
            echo "--------------------".PHP_EOL;
            echo "[1]- pedra [2]- papel [3]- tesoura".PHP_EOL;
            $escolha = readline("Digite sua escolha: ");

            if (!is_numeric($escolha)) {
                echo "Digite o número da jogada!! TRY AGAIN...".PHP_EOL;
                die();
            }

            $this->setJogada($escolha);
        }

        private function setJogada($jogada) {
            $this->jogada = $jogada;
        }

        public function getJogada() {
            return $this->jogada;
        }
    }

    
?>