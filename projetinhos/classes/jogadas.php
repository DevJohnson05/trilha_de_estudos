<?php 
    namespace classes;

    class jogadas 
    {
        protected $jogadas = [];
        protected $jogador;

        public function __construct($jogador)
        {
            $this->getJogada_Computador();
            $this->setJogadaJogador($jogador);
        }

        protected function setJogada() {
            $this->jogadas = [
                1 => 'pedra',
                2 => 'papel',
                3 => 'tesoura'
            ];

            return $this->jogadas;
        }

        public function show() {
            return [ 'computador' => $this->setJogada_Computador(),
            'jogador' => $this->getJogadaJogador()];
        }

        protected function setJogada_Computador() {
            $obejto = rand(1, 3);

            $jogada = $this->setJogada();

            return $jogada[$obejto];
        }

        public function getJogada_Computador() {
            return $this->setJogada_Computador();
        }

        private function setJogadaJogador($jogador) {
            $escolha = $jogador->getJogada();
            $jogada = $this->setJogada();

            return $this->jogador = $jogada[$escolha];
        }

        public function getJogadaJogador() {
            return $this->jogador;
        }
    }


?>