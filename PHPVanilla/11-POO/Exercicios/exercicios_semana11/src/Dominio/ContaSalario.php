<?php
declare(strict_types=1);

// Ex 1 - Conta Salário
// so o empregador deposita, 2 saques gratis por mes e transferência so pro mesmo titular
final class ContaSalario extends ContaBancaria {
    public const SAQUES_GRATIS = 2;
    public const TARIFA_SAQUE_EXTRA = 4.00;

    private int $saquesNoMes = 0;
    private string $mesReferencia;

    public function __construct(
        string $agencia,
        string $numeroConta,
        Titular $titular,
        public readonly string $cnpjEmpregador,
        float $saldoInicial = 0.0
    ) {
        parent::__construct($agencia, $numeroConta, $titular, $saldoInicial);
        $this->mesReferencia = date("Y-m");
    }

    public function depositarSalario(float $valor, string $cnpjOrigem): void {
        if ($cnpjOrigem !== $this->cnpjEmpregador) {
            throw new ContaException("Depósito recusado: CNPJ {$cnpjOrigem} não é o empregador desta conta.");
        }
        //chama o depositar do pai direto, pulando o bloqueio de baixo
        parent::depositar($valor);
    }

    //deposito comum é bloqueado, tem que vir pelo depositarSalario
    #[Override]
    public function depositar(float $valor): void {
        throw new ContaException("Conta salário só aceita depósitos do empregador.");
    }

    #[Override]
    public function sacar(float $valor): void {
        if ($valor <= 0.0) {
            throw new ValorInvalidoException($valor);
        }
        $this->virarMesSeNecessario();
        $custo = $valor + $this->calcularTarifa();
        if ($custo > $this->saldo) {
            $this->registrarFalha("SAQUE", $valor);
            throw new SaldoInsuficienteException($this->saldo, $custo);
        }
        $this->saldo -= $custo;
        $this->saquesNoMes++;
        $this->concluirOperacao("SAQUE", $valor);
    }

    #[Override]
    public function transferir(float $valor, ContaBancaria $contaDestino): void {
        if ($contaDestino->titular->cpf !== $this->titular->cpf) {
            throw new ContaException("Conta salário só transfere para contas do mesmo titular.");
        }
        parent::transferir($valor, $contaDestino);
    }

    public function calcularTarifa(): float {
        return $this->saquesNoMes >= self::SAQUES_GRATIS ? self::TARIFA_SAQUE_EXTRA : 0.0;
    }

    //se mudou o mes zera o contador de saques
    private function virarMesSeNecessario(): void {
        if ($this->mesReferencia !== date("Y-m")) {
            $this->mesReferencia = date("Y-m");
            $this->saquesNoMes = 0;
        }
    }
}
