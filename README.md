# Projeto 01: Validação de payload com Symfony Validator

Projeto de teste que simula a borda de uma API de cadastro em PHP, usando DTO tipado e o componente Symfony Validator para validar a entrada antes que ela chegue ao service ou ao repository.

## O que foi criado

- `src/CadastroRequest.php`: DTO `readonly` com `strict_types`, propriedades tipadas e constraints do Symfony Validator via atributos (`NotBlank`, `Length`, `Email`, `NotNull`, `Range`).
- `src/CadastroHandler.php`: simula o controller. Primeiro confere o tipo bruto de cada campo do payload; depois monta o DTO e valida com o Validator. Payload válido retorna o equivalente a HTTP 201; payload inválido retorna o equivalente a HTTP 422, com erros agrupados por campo.
- `tests/CadastroHandlerTest.php`: testes PHPUnit cobrindo payload válido, campo faltando, e-mail com formato errado, idade com tipo errado e idade abaixo do mínimo.
- `demo.php`: executa quatro cenários e imprime a resposta de cada um.
- `saida-execucao.txt`: saída real dos comandos executados na criação do projeto.

## Como rodar

Pré-requisitos: PHP 8.2 ou superior e Composer.

```bash
composer install
vendor/bin/phpunit
php demo.php
```

## Como funciona na prática

1. O payload chega como array, do mesmo jeito que um JSON decodificado chegaria em um controller.
2. Campo com tipo errado (por exemplo, idade como string) é barrado na conferência de tipos e nem vira DTO.
3. Campo faltando vira `null` no DTO e o Validator aponta o erro com `NotBlank` ou `NotNull`.
4. Formato e faixa de valor (e-mail válido, idade entre 18 e 120) são validados pelas constraints.
5. Só payload válido segue adiante. O restante da aplicação recebe dado já validado e tipado.

## Para que serve no dia a dia

Em uma API real, esse padrão mantém o controller fino, o caso de uso livre de condicional defensiva e o contrato de erro previsível para quem consome: 422 com erro por campo, em vez de exceção genérica ou dado inválido gravado no banco. A mesma estrutura se repete em qualquer endpoint que recebe entrada externa, como cadastro, checkout, importação ou webhook.

## Ponto de atenção

Validação de formato e de tipo é responsabilidade da borda. Regra de negócio (por exemplo, e-mail já cadastrado) continua no service, porque depende de estado e de consulta ao banco.
