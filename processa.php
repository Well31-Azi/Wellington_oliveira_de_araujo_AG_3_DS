<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["txtNome"];
    $valorCompra = floatval($_POST["txtValorCompra"]);
    $formaPagamento = $_POST["cmbPag"];

    $desconto = 0;
    $percentualDesconto = 0;
    $mensagemPagamento = "";

    if ($formaPagamento == "deposito") {

        $percentualDesconto = 10;
        $desconto = $valorCompra * 0.10;
        $mensagemPagamento = "depósito";

    } elseif ($formaPagamento == "boleto") {

        $percentualDesconto = 8;
        $desconto = $valorCompra * 0.08;
        $mensagemPagamento = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {

        $percentualDesconto = 0;
        $desconto = 0;
        $mensagemPagamento = "cartão de crédito";

    } else {

        echo "<h2>Forma de pagamento inválida.</h2>";
        exit;
    }

    $valorFinal = $valorCompra - $desconto;

    $valorCompraFormatado = number_format($valorCompra, 2, ',', '.');
    $descontoFormatado = number_format($desconto, 2, ',', '.');
    $valorFinalFormatado = number_format($valorFinal, 2, ',', '.');

    echo "
    <!DOCTYPE html>
    <html lang='pt-br'>

    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Resultado - Madeira e Cia</title>

        <link rel='stylesheet' href='style.css'>
    </head>

    <body>

        <div class='container'>

            <h1>Madeira e Cia Ltda.</h1>

            <h2>Resultado da compra</h2>

            <p><strong>Cliente:</strong> $nome</p>

            <p>
                <strong>Valor da compra:</strong>
                R$ $valorCompraFormatado
            </p>

            <p>
                <strong>Forma de pagamento:</strong>
                $mensagemPagamento
            </p>

            <p>
                <strong>Desconto:</strong>
                $percentualDesconto% -
                R$ $descontoFormatado
            </p>

            <p>
                <strong>Valor final:</strong>
                R$ $valorFinalFormatado
            </p>

            <br>

            <p>
                Obrigado pela preferência, $nome!
            </p>

            <br>

            <a href='index.html'>Voltar para o formulário</a>

        </div>

    </body>
    </html>
    ";
}

/*
COMENTÁRIO.

Para desenvolver este projeto, primeiro analisei o código que foi
fornecido e identifiquei que os valores dos descontos de depósito e
boleto estavam trocados. O depósito deveria ter 10% de desconto,
enquanto o boleto deveria ter uns 8%.

Depois corrigi as condições do PHP, colocando cada porcentagem de
desconto na forma de pagamento correta. Para o cartão de crédito,
mantive o desconto em 0%, pois essa forma de pagamento não possui
desconto.

Também foi necessário calcular o valor final da compra. Para isso,
subtraí o valor do desconto do valor original da compra.

Na parte do formulário, criei campos para o nome do cliente, valor
da compra e forma de pagamento. O formulário envia os dados através
do método POST para o arquivo processa.php.

Por fim, utilizei o number_format para mostrar os valores com duas
casas decimais e no formato que usa no Brasil. Também fiz um CSS
simples para deixar o formulário mais organizado e agradável.

*/
?>