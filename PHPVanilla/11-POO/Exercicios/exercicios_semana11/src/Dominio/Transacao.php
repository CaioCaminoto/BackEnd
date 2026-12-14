<?php
declare(strict_types=1);

//classe de valor: depois de criada a transação não muda mais (readonly)
final class Transacao {
    public readonly DateTimeImmutable $dataHora;

    public function __construct(
        public readonly string $tipo,
        public readonly float $valor,
        public readonly bool $sucesso
    ) {
        $this->dataHora = new DateTimeImmutable();
    }
}
