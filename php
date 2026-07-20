<?php
$precoOriginal = 200.00;
$desconto = 0.10; // 10%

// Cálculo do valor final
$valorDesconto = $precoOriginal * $desconto;
$valorFinal = $precoOriginal - $valorDesconto;

// Exibição do valor final
echo "Valor final com desconto: R$ " . $valorFinal . "<br><br>";

// Exibe a estrutura e o tipo da variável
var_dump($valorFinal);
?>
