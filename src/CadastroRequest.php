<?php

declare(strict_types=1);

namespace ProjetoValidacao;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO de entrada do cadastro.
 *
 * As propriedades são nullable de propósito: campo faltando no payload
 * vira null é quem aponta o erro é o Validator (NotBlank/NotNull),
 * gerando a resposta 422 com erro por campo.
 */
final readonly class CadastroRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'O nome é obrigatório.')]
        #[Assert\Length(
            min: 3,
            max: 80,
            minMessage: 'O nome deve ter pelo menos {{ limit }} caracteres.',
            maxMessage: 'O nome deve ter no máximo {{ limit }} caracteres.',
        )]
        public ?string $nome,

        #[Assert\NotBlank(message: 'O e-mail é obrigatório.')]
        #[Assert\Email(message: 'O e-mail informado não é válido.')]
        public ?string $email,

        #[Assert\NotNull(message: 'A idade é obrigatória.')]
        #[Assert\Range(
            min: 18,
            max: 120,
            notInRangeMessage: 'A idade deve estar entre {{ min }} e {{ max }} anos.',
        )]
        public ?int $idade,
    ) {
    }
}
