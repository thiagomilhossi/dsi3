ATIVIDADE DE DSI 3

Tecnologias utilizadas

* HTML5
* CSS3
* PHP
* XAMPP / Apache

⚙️ Funcionalidades

* Cadastro do nome do cliente;
* Entrada do valor da compra;
* Seleção da forma de pagamento;
* Cálculo automático do desconto;
* Cálculo do valor final da compra;
* Formatação dos valores em reais com duas casas decimais;
* Validação dos dados informados;
* Mensagens personalizadas de sucesso e erro;
* Layout responsivo e personalizado.

ENUNCIADO:

A empresa Madeira e Cia Ltda. está realizando uma promoção de aniversário. Os descontos são diferentes conforme a forma de pagamento:

Depósito: 10%
Boleto: 8%
Cartão de crédito: sem desconto
Você recebeu o código abaixo da equipe de desenvolvimento. Ao testar, percebeu que o cálculo dos descontos e as mensagens exibidas para o usuário não estão corretos.
Além disso, é solicitado que você desenvolva seu próprio formulário web, com um layout personalizado, para coletar os dados do cliente e a forma de pagamento.

Código Recebido:

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["txtNome"];
    $valorCompra = $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $desconto = 0;

    // ERRO: cálculo incorreto para boleto e depósito
    if ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com cartão de crédito. Não há desconto.";
    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.1; // ERRO: deveria ser 8% para boleto
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com boleto. Seu desconto é de R$ $desconto.";
    } elseif ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.08; // ERRO: deveria ser 10% para depósito
        $mensagem = "Olá $nome, sua compra de R$ $valorCompra foi realizada com depósito. Seu desconto é de R$ $desconto.";
    } else {
        $mensagem = "Forma de pagamento inválida.";
    }

    // ERRO: mensagem final não mostra valor com desconto
    echo "<div class='w3-panel w3-green'>$mensagem</div>";
}
?>
Você deve fazer:

1.Crie um formulário web personalizado para capturar:

Nome do cliente
Valor da compra
Forma de pagamento (depósito, boleto, cartão de crédito)
Utilize HTML e CSS para o layout, buscando um visual agradável e funcional.
2. Analise o código acima buscando identificar os erros na lógica de cálculo dos descontos e na exibição das mensagens.

3. Corrija os erros encontrados, garantindo que:

Depósito: desconto de 10%
Boleto: desconto de 8%
Cartão de crédito: sem desconto
A mensagem ao usuário mostre o valor final após o desconto.
Valores exibidos estejam formatados com duas casas decimais.
4. Integre seu formulário personalizado com o código corrigido, garantindo o correto envio dos dados.

5. Teste seu código para cada forma de pagamento, validando se as mensagens estão corretas.

6. Escreva um comentário reflexivo ao final do seu arquivo (PHP ou HTML), explicando as etapas do seu raciocínio lógico para corrigir os erros e para criar o formulário.

Formato de entrega

Enviar todos os arquivos  em um projeto GITHub.
Inserir um comentário reflexivo final da página criada apresentando uma explicação sobre o desenvolvimento lógico do código.

Enviar prints do funcionamento do projeto.
