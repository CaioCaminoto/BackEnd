<?php
declare(strict_types=1);

// ContaBancaria da SA com o histórico (ex03) e as notificações (ex02)
abstract class ContaBancaria
{
    protected float $saldo;
    protected array $transacoes = [];
    private array $notificadores = [];

    public function __construct(
        public readonly string $agencia,
        public readonly string $numeroConta,
        public readonly Titular $titular,
        float $saldoInicial
    ) {
        if ($saldoInicial < 0.0) {
            throw new ValorInvalidoException($saldoInicial);
        }
        $this->saldo = $saldoInicial;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function depositar(float $valor): void
    {
        if ($valor <= 0.0) {
            $this->transacoes[] = new Transacao("DEPOSITO", $valor, false);
            throw new ValorInvalidoException($valor);
        }
        $this->saldo += $valor;
        $this->concluirOperacao("DEPOSITO", $valor);
    }

    abstract public function sacar(float $valor): void;

    public function transferir(float $valor, ContaBancaria $contaDestino): void
    {
        $this->sacar($valor);
        $contaDestino->depositar($valor);
    }

    //aceita qualquer classe que implemente a interface (email, sms, whats...)
    public function adicionarNotificador(NotificadorInterface $notificador): void
    {
        $this->notificadores[] = $notificador;
    }

    public function getExtrato(): array
    {
        return $this->transacoes;
    }

    //toda operação que deu certo passa aqui: grava no extrato e avisa o titular
    protected function concluirOperacao(string $tipo, float $valor): void
    {
        $this->transacoes[] = new Transacao($tipo, $valor, true);
        $mensagem = sprintf("%s de R$ %.2f realizado. Saldo: R$ %.2f", $tipo, $valor, $this->saldo);
        foreach ($this->notificadores as $notificador) {
            $notificador->notificar($this->titular, $mensagem);
        }
    }

    protected function registrarFalha(string $tipo, float $valor): void
    {
        $this->transacoes[] = new Transacao($tipo, $valor, false);
    }
}
