<?php

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebendo os dados enviados pelo formulário
    $nome = trim($_POST["txtNome"] ?? "");
    $valorCompra = floatval($_POST["txtValorCompra"] ?? 0);
    $formaPagamento = $_POST["cmbPag"] ?? "";

    $desconto = 0;
    $percentualDesconto = 0;
    $formaPagamentoTexto = "";

    // Validação dos dados
    if ($nome == "" || $valorCompra <= 0 || $formaPagamento == "") {

        $mensagem = "Por favor, preencha todos os campos corretamente.";
        $tipoMensagem = "erro";

    } else {

        /*
         * Definição do desconto de acordo com a forma de pagamento.
         *
         * Depósito: 10%
         * Boleto: 8%
         * Cartão de crédito: 0%
         */

        if ($formaPagamento == "deposito") {

            $percentualDesconto = 10;
            $desconto = $valorCompra * 0.10;
            $formaPagamentoTexto = "depósito";

        } elseif ($formaPagamento == "boleto") {

            $percentualDesconto = 8;
            $desconto = $valorCompra * 0.08;
            $formaPagamentoTexto = "boleto";

        } elseif ($formaPagamento == "cartaoCredito") {

            $percentualDesconto = 0;
            $desconto = 0;
            $formaPagamentoTexto = "cartão de crédito";

        } else {

            $mensagem = "Forma de pagamento inválida.";
            $tipoMensagem = "erro";
        }

        // Se a forma de pagamento for válida
        if ($formaPagamentoTexto != "") {

            // Calcula o valor final após o desconto
            $valorFinal = $valorCompra - $desconto;

            // Formata os valores para duas casas decimais
            $valorCompraFormatado = number_format(
                $valorCompra,
                2,
                ",",
                "."
            );

            $descontoFormatado = number_format(
                $desconto,
                2,
                ",",
                "."
            );

            $valorFinalFormatado = number_format(
                $valorFinal,
                2,
                ",",
                "."
            );

            if ($percentualDesconto > 0) {

                $mensagem = "
                    <strong>Compra realizada com sucesso!</strong><br><br>
                    Olá, <strong>" . htmlspecialchars($nome) . "</strong>!<br>
                    Sua compra no valor de 
                    <strong>R$ {$valorCompraFormatado}</strong>
                    foi realizada com <strong>{$formaPagamentoTexto}</strong>.<br><br>

                    Desconto aplicado:
                    <strong>{$percentualDesconto}%</strong>
                    (R$ {$descontoFormatado})<br>

                    Valor final da compra:
                    <strong>R$ {$valorFinalFormatado}</strong>
                ";

            } else {

                $mensagem = "
                    <strong>Compra realizada com sucesso!</strong><br><br>
                    Olá, <strong>" . htmlspecialchars($nome) . "</strong>!<br>
                    Sua compra no valor de 
                    <strong>R$ {$valorCompraFormatado}</strong>
                    foi realizada com <strong>{$formaPagamentoTexto}</strong>.<br><br>

                    Não há desconto para essa forma de pagamento.<br>

                    Valor final da compra:
                    <strong>R$ {$valorFinalFormatado}</strong>
                ";
            }

            $tipoMensagem = "sucesso";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Madeira & Cia - Promoção de Aniversário</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                #3e2723,
                #795548,
                #a1887f
            );

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px;

            box-shadow:
                0 15px 35px rgba(0, 0, 0, 0.25);

            animation: aparecer 0.6s ease;
        }

        @keyframes aparecer {

            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo .icone {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .logo h1 {
            color: #4e342e;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .logo p {
            color: #777;
            font-size: 15px;
        }

        .promocao {
            background: #efebe9;
            border-left: 5px solid #6d4c41;
            border-radius: 8px;

            padding: 15px;
            margin-bottom: 25px;

            color: #4e342e;
        }

        .promocao strong {
            display: block;
            margin-bottom: 8px;
        }

        .promocao ul {
            padding-left: 20px;
        }

        .promocao li {
            margin: 5px 0;
        }

        .campo {
            margin-bottom: 20px;
        }

        .campo label {
            display: block;
            margin-bottom: 8px;

            color: #4e342e;
            font-weight: bold;
        }

        .campo input,
        .campo select {
            width: 100%;
            padding: 13px 15px;

            border: 2px solid #ddd;
            border-radius: 10px;

            font-size: 16px;
            outline: none;

            transition: 0.3s;
        }

        .campo input:focus,
        .campo select:focus {
            border-color: #795548;
            box-shadow: 0 0 0 3px rgba(121, 85, 72, 0.15);
        }

        .botao {
            width: 100%;

            padding: 14px;

            border: none;
            border-radius: 10px;

            background: #6d4c41;
            color: white;

            font-size: 17px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .botao:hover {
            background: #4e342e;
            transform: translateY(-2px);
        }

        .mensagem {
            margin-top: 25px;
            padding: 18px;

            border-radius: 10px;

            line-height: 1.6;
        }

        .sucesso {
            background: #e8f5e9;
            border-left: 5px solid #2e7d32;
            color: #1b5e20;
        }

        .erro {
            background: #ffebee;
            border-left: 5px solid #c62828;
            color: #b71c1c;
        }

        .rodape {
            text-align: center;
            margin-top: 20px;

            color: #777;
            font-size: 13px;
        }

        @media (max-width: 600px) {

            body {
                padding: 15px;
            }

            .card {
                padding: 25px 20px;
            }

            .logo h1 {
                font-size: 24px;
            }
        }

    </style>

</head>

<body>

    <div class="container">

        <div class="card">

            <div class="logo">

                <div class="icone">🪵</div>

                <h1>Madeira & Cia</h1>

                <p>Promoção especial de aniversário</p>

            </div>


            <div class="promocao">

                <strong>🎉 Confira nossos descontos:</strong>

                <ul>
                    <li><strong>Depósito:</strong> 10% de desconto</li>
                    <li><strong>Boleto:</strong> 8% de desconto</li>
                    <li><strong>Cartão de crédito:</strong> sem desconto</li>
                </ul>

            </div>


            <form method="POST" action="">

                <div class="campo">

                    <label for="txtNome">
                        Nome do cliente
                    </label>

                    <input
                        type="text"
                        id="txtNome"
                        name="txtNome"
                        placeholder="Digite seu nome"
                        required
                    >

                </div>


                <div class="campo">

                    <label for="txtValorCompra">
                        Valor da compra
                    </label>

                    <input
                        type="number"
                        id="txtValorCompra"
                        name="txtValorCompra"
                        placeholder="Ex.: 1500.00"
                        min="0.01"
                        step="0.01"
                        required
                    >

                </div>


                <div class="campo">

                    <label for="cmbPag">
                        Forma de pagamento
                    </label>

                    <select
                        id="cmbPag"
                        name="cmbPag"
                        required
                    >

                        <option value="">
                            Selecione uma opção
                        </option>

                        <option value="deposito">
                            Depósito - 10% de desconto
                        </option>

                        <option value="boleto">
                            Boleto - 8% de desconto
                        </option>

                        <option value="cartaoCredito">
                            Cartão de crédito - sem desconto
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="botao"
                >
                    Calcular desconto
                </button>

            </form>


            <?php if ($mensagem != ""): ?>

                <div class="mensagem <?php echo $tipoMensagem; ?>">

                    <?php echo $mensagem; ?>

                </div>

            <?php endif; ?>


            <div class="rodape">

                Madeira & Cia Ltda. © 2026<br>
                Promoção de aniversário

            </div>

        </div>

    </div>

</body>

</html>


<!--

===========================================================
COMENTÁRIO REFLEXIVO - DESENVOLVIMENTO DA ATIVIDADE
===========================================================

Para desenvolver esta atividade, inicialmente analisei o
código PHP recebido e identifiquei que os percentuais de
desconto estavam invertidos.

No código original, o boleto recebia 10% de desconto, porém
a regra da empresa determina que o boleto deve receber 8%.
Da mesma forma, o depósito recebia 8%, quando o correto é
10%.

Por esse motivo, a primeira alteração realizada foi corrigir
as condições da estrutura if/elseif:

- Depósito: 10% = valor da compra * 0.10
- Boleto: 8% = valor da compra * 0.08
- Cartão de crédito: 0% de desconto

Depois do cálculo do desconto, foi necessário calcular o
valor final da compra. Para isso, utilizei a fórmula:

valor final = valor da compra - desconto

Também alterei a apresentação dos valores utilizando
number_format(), garantindo que os valores monetários sejam
exibidos com duas casas decimais e utilizando o padrão
brasileiro de separação de milhares e casas decimais.

Além disso, desenvolvi um formulário HTML próprio para
receber três informações:

1. Nome do cliente;
2. Valor da compra;
3. Forma de pagamento.

O formulário utiliza o método POST para enviar os dados ao
próprio arquivo PHP. Dessa maneira, o PHP consegue receber
as informações através de $_POST e realizar o cálculo.

Também foram adicionadas validações para impedir que o
formulário seja enviado sem nome, sem forma de pagamento ou
com valor de compra menor ou igual a zero.

Na parte visual, utilizei HTML e CSS para criar um formulário
personalizado, responsivo e organizado, utilizando cores
relacionadas à madeira e à identidade da empresa. Também
foram utilizados campos com bordas arredondadas, efeitos de
foco, botão personalizado e mensagens visuais diferentes para
sucesso e erro.

Por fim, testei a lógica considerando os três cenários
solicitados:

Exemplo 1:
Compra de R$ 1.000,00 com depósito.
Desconto = R$ 100,00.
Valor final = R$ 900,00.

Exemplo 2:
Compra de R$ 1.000,00 com boleto.
Desconto = R$ 80,00.
Valor final = R$ 920,00.

Exemplo 3:
Compra de R$ 1.000,00 com cartão de crédito.
Desconto = R$ 0,00.
Valor final = R$ 1.000,00.

Dessa forma, a lógica do programa passa a respeitar
corretamente as regras da promoção e o usuário recebe uma
mensagem clara contendo o valor original, o desconto aplicado
e o valor final da compra.

===========================================================
FIM DO COMENTÁRIO REFLEXIVO
===========================================================

-->