<?php
// Aqui vai o código PHP.

// Para criar variáveis usamos o $ junto com nome que queremos dar a variável.
// O PHP é fracamente tipado, não precisamos declarar um tipo.
$nome = "Renan";



echo "<h1 style='color:red;'> Olá, mundo! </h1>";
echo "Nome: " . $nome; // O PONTO faz a Concatenação (Junção) de textos e variáveis.

// Para variáveis de números, basta não colocar aspas.
$anoNascimento = 2005;
$idade = 20;
echo "<br> Idade: " . $idade;

// O PHP permite injetar variáveis dentro de textos com aspas duplas.
echo "<p>Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos. </p>"



?>
<!-- Aqui vai o código HTML -->