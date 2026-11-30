<?php

$produto = [
    "nome" => 'teclado',
    "preco" => 10,
    "estoque" => 100
];

$totalEstoque = $produto['estoque'] * $produto['preco'];

foreach ($produto as $prod) {
    echo($prod."\n");
}

echo($totalEstoque);