<?php 
$alunos = [
    ["nome" => "juca", "idade" => 27, "nota" => 8],
    ["nome" => "Luiz", "idade" => 30, "nota" => 9],
    ["nome" => "Bia", "idade" => 12, "nota" => 10],
    ["nome" => "Ruan", "idade" => 18, "nota" => 5],
    ["nome" => "Breno", "idade" => 40, "nota" => 2],
    ["nome" => "João", "idade" => 25, "nota" => 6],
    ["nome" => "lucas", "idade" => 20, "nota" => 0],
    ["nome" => "Leo", "idade" => 18, "nota" => 3],
    ["nome" => "Vitor", "idade" => 50, "nota" => 1],
    ["nome" => "Davi", "idade" => 15, "nota" => 7],

];

echo "Lista de alunos: ";

for($posicao = 0; $posicao < 10; $posicao++) {
    $nomeAluno = $alunos[$posicao]["nome"];
    $idadeAluno = $alunos[$posicao]["idade"];
    $notaAluno = $alunos[$posicao]["nota"];

    echo "nome" . $nomeAluno . " ";
    echo "idade" . $idadeAluno . " ";
    echo "nota" . $notaAluno . " ";
}

$total = 0;

for ($posicao = 0; $posicao < 10; $posicao++) {
    $total = $total + $alunos[$posicao]["nota"];
}
$media = $total / 10;

echo " media das notas: ";
echo $media;
?>