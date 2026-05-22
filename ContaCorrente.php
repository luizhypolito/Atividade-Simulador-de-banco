<?php 

class ContaCorrente extends Conta{

    public float $limiteChequeEspecial;
    public float $taxaManutençãoMensal;
    public string $cartaoCredicoVencimento;
    public float $valorCartaocredito;

    public function sacar(float $valor)
    {
        if ($valor <= $this->saldo + $this->limiteChequeEspecial) {
            $this->saldo -= $valor;

            if($this->saldo < 0){
                $this->limiteChequeEspecial += $valor;
            }
            
        }else {
            echo "Não foi possível realizar o saque!";
        }

    }

    

    public function cobrarTaxaMensal(){


    }

    public function solicitarAumentoLimite(){


    }

    public function pagarFaturaCartao(){


    }




}
?>