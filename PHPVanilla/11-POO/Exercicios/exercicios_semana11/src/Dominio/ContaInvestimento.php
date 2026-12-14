<?php
declare(strict_types=1);

// Ex 5 - Conta Investimento
// taxa de administração menor quanto mais dinheiro tiver, e IR regressivo no resgate
final class ContaInvestimento extends ContaBancaria {
    private float $valorAplicado;

    public function __construct(
        string $agencia,
        string $numeroConta,
        Titular $titular,
        float $saldoInicial,
        public readonly DateTimeImmutable $dataAplicacao = new DateTimeImmutable()
    ) {
        parent::__construct($agencia, $numeroConta, $titular, $saldoInicial);
        $this->valorAplicado = $saldoInicial;
    }

    #[Override]
    public function depositar(float $valor): void {
        parent::depositar($valor);
        $this->valorAplicado += $valor;
    }

    public function taxaAdministracao(): float {
        return match (true) {
            $this->saldo >= 100000 => 0.005,
            $this->saldo >= 10000 => 0.010,
            default => 0.015
        };
    }

    public function cobrarTaxaAdministracao(): float {
        $taxa = $this->saldo * $this->taxaAdministracao();
        $this->saldo -= $taxa;
        $this->concluirOperacao("TAXA ADM", $taxa);
        return $taxa;
    }

    public function renderJuros(float $percentual): void {
        if ($percentual <= 0.0) {
            throw new ValorInvalidoException($percentual);
        }
        $rendimento = $this->saldo * ($percentual / 100);
        $this->saldo += $rendimento;
        $this->concluirOperacao("RENDIMENTO", $rendimento);
    }

    //tabela regressiva do IR pelos dias aplicados
    public function aliquotaIR(int $dias): float {
        return match (true) {
            $dias <= 180 => 0.225,
            $dias <= 360 => 0.200,
            $dias <= 720 => 0.175,
            default => 0.150
        };
    }

    //IOF so existe nos primeiros 30 dias e vai caindo ate zerar
    public function aliquotaIOF(int $dias): float {
        return $dias >= 30 ? 0.0 : (30 - $dias) / 30;
    }

    #[Override]
    public function sacar(float $valor): void {
        if ($valor <= 0.0) {
            throw new ValorInvalidoException($valor);
        }
        if ($valor > $this->saldo) {
            $this->registrarFalha("RESGATE", $valor);
            throw new SaldoInsuficienteException($this->saldo, $valor);
        }
        $this->valorAplicado -= $valor * ($this->valorAplicado / $this->saldo);
        $this->saldo -= $valor;
        $this->concluirOperacao("RESGATE", $valor);
    }

    //desconta os impostos so do lucro e manda o liquido pra conta corrente
    public function resgatar(float $valor, ContaCorrente $destino, ?int $dias = null): float {
        $dias ??= (int) $this->dataAplicacao->diff(new DateTimeImmutable())->days;
        $parteLucro = $this->saldo > 0 ? 1 - $this->valorAplicado / $this->saldo : 0.0;
        $lucro = max(0.0, $valor * $parteLucro);

        $iof = $lucro * $this->aliquotaIOF($dias);
        $ir = ($lucro - $iof) * $this->aliquotaIR($dias);
        $liquido = $valor - $iof - $ir;

        $this->sacar($valor);
        $destino->depositar($liquido);
        return $liquido;
    }
}
