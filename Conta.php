<?php

class Conta
{
    public int $numero;
    public string $titular;
    public int $agencia;
    public float $saldo;
    public string $dataAbertura;
    public int $status;

    public function depositar(float $valor)
    {

        if ($valor > 0) {
            $this->saldo += $valor;

        } else {
            echo "Não foi possível realizar o deposito!";
        }

    }

    public function sacar(float $valor)
    {
        if ($valor > 0 && $this->saldo >= $valor) {
            $this->saldo -= $valor;
        } else {
            echo "Não foi possível realizar o saque!";
        }

    }

    public function transferir(float $valor, Conta $conta)
    {
        if ($this->saldo >= $valor && $this->saldo > 0 && !empty($conta) && $conta->status =="Ativo" && $valor > 0) {
            $this->saldo -= $valor;
            $conta->saldo += $valor;
            return true;
        }else {
            return false;
        }

    }

    public function fecharConta()
    {
        if($this->saldo == 0.00){
            echo "Conta fechado com sucesso!";
        } else if ($this->saldo > 0.00){
            echo"Não foi possível fechar a conta. É necessário realizar o saque do valor remanescente!";
        }else if ($this->saldo < 0.00){
            echo"Não foi possível fechar a conta. É necessário quitar as dívidas!";
        }

    }

    public function consultarSaldo()
    {
        echo"O saldo atual é $this->saldo";
    }

}



?>