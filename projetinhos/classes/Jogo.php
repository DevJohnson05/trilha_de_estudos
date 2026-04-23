<?php 
    namespace classes;

    use Jogo_Pedra_Papel_Tesoura;

    require_once "interfaces/jogo.php";

    class Jogo implements Jogo_Pedra_Papel_Tesoura
    {
        private $executor = true;
        protected $controlador;
        protected $jogador;

        public function iniciar($jogador, $controlador)
        {   
            $this->jogador = $jogador;
            $this->$controlador = $controlador;

            while ($this->executor) {
                echo "------------------------------------".PHP_EOL;
                echo " Vamos jogar PEDRA PAPEl TESOURA!!".PHP_EOL;
                echo "------------------------------------".PHP_EOL;
            

                $jogador->fazerJogada();
            }
        }

        public function parar()
        {
            throw new \Exception('Not implemented');
        }

        public function reiniciar()
        {
            throw new \Exception('Not implemented');
        }

        private function comparador () {
            /*
                pedra > tesoura > papel 
            */
            define(RESULT, [
                
            ]);
            $jogadas = $this->controlador->show();

            $resultado = match ($jogadas) {
                $jogadas['jogador'] == $jogadas['computador'] => "empate",
                 => ,
            }
            
        }
    }
?>