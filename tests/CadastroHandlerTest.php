<?php

declare(strict_types=1);

namespace ProjetoValidacao\Tests;

use PHPUnit\Framework\TestCase;
use ProjetoValidacao\CadastroHandler;

final class CadastroHandlerTest extends TestCase
{
    private CadastroHandler $handler;

    protected function setUp(): void
    {
        $this->handler = new CadastroHandler();
    }

    public function testPayloadValidoRetorna201(): void
    {
        $resposta = $this->handler->handle([
            'nome' => 'Ana Souza',
            'email' => 'ana@exemplo.com',
            'idade' => 29,
        ]);

        self::assertSame(201, $resposta['status']);
        self::assertSame('ana@exemplo.com', $resposta['body']['dados']['email']);
    }

    public function testCampoFaltandoRetorna422ComErroNoCampo(): void
    {
        $resposta = $this->handler->handle([
            'nome' => 'Ana Souza',
            'idade' => 29,
        ]);

        self::assertSame(422, $resposta['status']);
        self::assertArrayHasKey('email', $resposta['body']['erros']);
    }

    public function testEmailComFormatoErradoRetorna422(): void
    {
        $resposta = $this->handler->handle([
            'nome' => 'Ana Souza',
            'email' => 'ana-sem-arroba',
            'idade' => 29,
        ]);

        self::assertSame(422, $resposta['status']);
        self::assertArrayHasKey('email', $resposta['body']['erros']);
    }

    public function testIdadeComTipoErradoRetorna422(): void
    {
        $resposta = $this->handler->handle([
            'nome' => 'Ana Souza',
            'email' => 'ana@exemplo.com',
            'idade' => 'vinte e nove',
        ]);

        self::assertSame(422, $resposta['status']);
        self::assertArrayHasKey('idade', $resposta['body']['erros']);
    }

    public function testIdadeAbaixoDoMinimoRetorna422(): void
    {
        $resposta = $this->handler->handle([
            'nome' => 'Ana Souza',
            'email' => 'ana@exemplo.com',
            'idade' => 15,
        ]);

        self::assertSame(422, $resposta['status']);
        self::assertArrayHasKey('idade', $resposta['body']['erros']);
    }
}
