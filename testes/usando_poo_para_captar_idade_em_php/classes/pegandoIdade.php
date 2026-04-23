<?php 
    namespace class;

    use Exception;

    class pegandoIdade
    {
        private int $idade;

        public function setIdade($idade_by_user) {
            if (!is_numeric($idade_by_user) || is_float($idade_by_user)) {
                echo  new Exception("O valor de idade deve ser um número inteiro");
            }

            $this->idade = $idade_by_user;
        }

        public function getIdade() {
            return $this->idade;
        }
    }
    
?>