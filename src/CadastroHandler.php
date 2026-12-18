<?php

declare(strict_types=1);

namespace ProjetoValidacao;

use Symfony\Component\Validator\Validation;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Simula a borda de uma API de cadastro (equivalente ao controller).
 *
 * Fluxo:
 * 1. Confere o tipo bruto de cada campo do payload. Tipo errado nem
 *    chega a virar DTO: retorna 422 com erro por campo.
 * 2. Monta o DTO tipado e valida com o Symfony Validator.
 * 3. Payload válido retorna 201; inválido retorna 422 com os erros
 *    agrupados por campo. O service/repository só receberia dado válido.
 */
final class CadastroHandler
{
    private ValidatorInterface $validator;

    public function __construct(?ValidatorInterface $validator = null)
    {
        $this->validator = $validator ?? Validation::createValidatorBuilder()
            ->enableAttributeMapping()
            ->getValidator();
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{status: int, body: array<string, mixed>}
     */
    public function handle(array $payload): array
    {
        $errosDeTipo = $this->validarTipos($payload);

        if ($errosDeTipo !== []) {
            return $this->respostaDeErro($errosDeTipo);
        }

        $dto = new CadastroRequest(
            nome: $payload['nome'] ?? null,
            email: $payload['email'] ?? null,
            idade: $payload['idade'] ?? null,
        );

        $violations = $this->validator->validate($dto);

        if (count($violations) > 0) {
            $erros = [];
            foreach ($violations as $violation) {
                $erros[$violation->getPropertyPath()][] = $violation->getMessage();
            }

            return $this->respostaDeErro($erros);
        }

        return [
            'status' => 201,
            'body' => [
                'mensagem' => 'Cadastro criado com sucesso.',
                'dados' => [
                    'nome' => $dto->nome,
                    'email' => $dto->email,
                    'idade' => $dto->idade,
                ],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, list<string>>
     */
    private function validarTipos(array $payload): array
    {
        $tiposEsperados = [
            'nome' => ['string', 'is_string'],
            'email' => ['string', 'is_string'],
            'idade' => ['int', 'is_int'],
        ];

        $erros = [];
        foreach ($tiposEsperados as $campo => [$tipo, $checagem]) {
            if (array_key_exists($campo, $payload) && $payload[$campo] !== null && !$checagem($payload[$campo])) {
                $erros[$campo][] = sprintf(
                    'Tipo inválido: esperado %s, recebido %s.',
                    $tipo,
                    get_debug_type($payload[$campo]),
                );
            }
        }

        return $erros;
    }

    /**
     * @param array<string, list<string>> $erros
     * @return array{status: int, body: array<string, mixed>}
     */
    private function respostaDeErro(array $erros): array
    {
        return [
            'status' => 422,
            'body' => [
                'mensagem' => 'Payload inválido.',
                'erros' => $erros,
            ],
        ];
    }
}
