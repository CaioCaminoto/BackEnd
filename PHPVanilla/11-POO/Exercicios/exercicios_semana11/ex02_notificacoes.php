<?php
declare(strict_types=1);
// Lista Semana 11 - Ex 2 - Notificações com interface e polimorfismo
// rodar com: php ex02_notificacoes.php

require_once __DIR__ . "/src/carregar.php";

$titular = new Titular("Caio Correa", "123.456.789-00");
$conta = new ContaCorrente("0001", "1010-1", $titular, 1000.00);

$email = new NotificadorEmail();
$sms = new NotificadorSMS();
$whatsapp = new NotificadorWhatsApp();

//a conta nao sabe qual é qual, so que todos tem o notificar()
$conta->adicionarNotificador($email);
$conta->adicionarNotificador($sms);
$conta->adicionarNotificador($whatsapp);

$conta->depositar(250.00);
$conta->sacar(100.00);

foreach ([$email, $sms, $whatsapp] as $canal) {
    foreach ($canal->enviados as $mensagem) {
        echo $mensagem . PHP_EOL;
    }
}
