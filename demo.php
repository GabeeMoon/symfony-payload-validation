<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use ProjetoValidacao\CadastroHandler;

$handler = new CadastroHandler();

$cenarios = [
    'Payload válido' => [
        'nome' => 'Ana Souza',
        'email' => 'ana@exemplo.com',
        'idade' => 29,
    ],
    'Campo faltando (sem e-mail)' => [
        'nome' => 'Ana Souza',
        'idade' => 29,
    ],
    'Formato errado (e-mail inválido)' => [
        'nome' => 'Ana Souza',
        'email' => 'ana-sem-arroba',
        'idade' => 29,
    ],
    'Tipo errado (idade como string)' => [
        'nome' => 'Ana Souza',
        'email' => 'ana@exemplo.com',
        'idade' => 'vinte e nove',
    ],
];

foreach ($cenarios as $titulo => $payload) {
    $resposta = $handler->handle($payload);

    echo "=== {$titulo} ===\n";
    echo 'HTTP ' . $resposta['status'] . "\n";
    echo json_encode($resposta['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
}
