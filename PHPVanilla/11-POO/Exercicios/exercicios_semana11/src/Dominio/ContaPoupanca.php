<?php
declare(strict_types=1);

//sem limite e sem taxa de saque
final class ContaPoupanca extends ContaBancaria {

    #[Override]
    public function sacar(float $valor): void {
        if ($valor <= 0.0) {
            throw new ValorInvalidoException($valor);
        }
        if ($valor > $this->saldo) {
            $this->registrarFalha("SAQUE", $valor);
            throw new SaldoInsuficienteException($this->saldo, $valor);
        }
        $this->saldo -= $valor;
        $this->concluirOperacao("SAQUE", $valor);
    }

    public function renderJuros(float $percentual): void {
        if ($percentual <= 0.0) {
            throw new ValorInvalidoException($percentual);
        }
        $rendimento = $this->saldo * ($percentual / 100);
        $this->saldo += $rendimento;
        $this->concluirOperacao("RENDIMENTO", $rendimento);
    }
}
