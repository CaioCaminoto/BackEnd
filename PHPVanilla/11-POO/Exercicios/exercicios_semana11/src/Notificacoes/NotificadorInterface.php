<?php
declare(strict_types=1);

//contrato: toda forma de notificação tem que ter o método notificar
interface NotificadorInterface {
    public function notificar(Titular $titular, string $mensagem): bool;
}
