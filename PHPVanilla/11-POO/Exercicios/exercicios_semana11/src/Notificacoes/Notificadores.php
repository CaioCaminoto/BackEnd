<?php
declare(strict_types=1);

// as 3 formas de notificação (simuladas, so guardam o que seria enviado)

final class NotificadorEmail implements NotificadorInterface {
    public array $enviados = [];

    public function notificar(Titular $titular, string $mensagem): bool {
        $this->enviados[] = "[E-MAIL] Para {$titular->nome}: {$mensagem}";
        return true;
    }
}

final class NotificadorSMS implements NotificadorInterface {
    public array $enviados = [];

    public function notificar(Titular $titular, string $mensagem): bool {
        //sms tem limite de 160 caracteres
        $this->enviados[] = "[SMS] " . mb_substr("{$titular->nome}: {$mensagem}", 0, 160);
        return true;
    }
}

final class NotificadorWhatsApp implements NotificadorInterface {
    public array $enviados = [];

    public function notificar(Titular $titular, string $mensagem): bool {
        $this->enviados[] = "[WHATSAPP] Olá {$titular->nome}! 🏦 {$mensagem}";
        return true;
    }
}
