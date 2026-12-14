<?php
declare(strict_types=1);

//carrega todas as classes na ordem certa (pai antes dos filhos)
require_once __DIR__ . "/Exceptions/ContaException.php";
require_once __DIR__ . "/Exceptions/SaldoInsuficienteException.php";
require_once __DIR__ . "/Exceptions/ValorInvalidoException.php";
require_once __DIR__ . "/Dominio/Titular.php";
require_once __DIR__ . "/Dominio/Transacao.php";
require_once __DIR__ . "/Notificacoes/NotificadorInterface.php";
require_once __DIR__ . "/Notificacoes/Notificadores.php";
require_once __DIR__ . "/Dominio/ContaBancaria.php";
require_once __DIR__ . "/Dominio/ContaCorrente.php";
require_once __DIR__ . "/Dominio/ContaPoupanca.php";
require_once __DIR__ . "/Dominio/ContaSalario.php";
require_once __DIR__ . "/Dominio/ContaInvestimento.php";
