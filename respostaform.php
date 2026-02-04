<?php

$nome = filter_input(INPUT_POST, "nome", FILTER_DEFAULT);
$email = filter_input(INPUT_POST, "email", FILTER_DEFAULT);
$telefone = filter_input(INPUT_POST, "telefone", FILTER_DEFAULT);
$cursos = filter_input(INPUT_POST, "cursos", FILTER_DEFAULT);
$periodo = filter_input(INPUT_POST, "periodo", FILTER_DEFAULT);


if(trim($nome) === "" || $nome === null ||
   trim($email) === "" || $email === null ||
   trim($telefone) === "" || $telefone === null
  ){
    header("Location: formArrays.php");
    exit;
   }

 
   $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, "utf-8");
   $emailSeguro = htmlspecialchars($email, ENT_QUOTES, "utf-8");
   $telefoneSeguro = htmlspecialchars($telefone, ENT_QUOTES, "utf-8");
   //$cursosSeguro = htmlspecialchars($cursos, ENT_QUOTES, "utf-8");
   //$periodoSeguro = htmlspecialchars($periodo, ENT_QUOTES, "utf-8");

   echo "Nome: $nomeSeguro <br>";
   echo "Email: $emailSeguro <br>";
   echo "Telefone: $telefoneSeguro <br>";
   echo "Cursos: $cursos <br>";
   //echo "Periodo: $periodoSeguro <br>";

if (isset($_POST["periodo"])){
    $periodo = implode(', ',
    array_filter($_POST["periodo"]));

    echo "<strong>Periodo(s): </strong>" . $periodo . 
    "<br>";
}