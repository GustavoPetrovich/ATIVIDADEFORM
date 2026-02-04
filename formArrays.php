<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<head>
    <div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center">Cadastro de Interresse</h1>
        </div>
    <div class="row">
        <form action="respostaform.php" method="post">
  <label for="nome">Nome:</label><br>
  <input type="text" id="nome" name="nome"><br>
  <label for="email">Emails:</label><br>
  <input type="text" id="email" name="email"><br>
  <label for="telefone">Telefone: </label><br>
  <input type="text" id="telefone" name="telefone"><br><br>
  <select class="form-select" aria-label="Default select example" name="cursos">
                <option selected>Cursos</option>
                <option value="Tecnico em Informatica">Tecnico em Informatica</option>
                <option value="Tecnico Computação Grafica">Tecnico Computacao Grafica</option>
                <option value="Tecnico Design Grafico">Tecnico Design Grafico</option>
            </select>
  <label for="text">Periodo: </label><br>         
  <input type ="checkbox" class="form-check-input" id="checkManha" name="periodo[]" value="Manhã">Manhã</label><br>
  <input type ="checkbox" class="form-check-input" id="checkTarde" name="periodo[]" value="Tarde"> Tarde</label><br>
  <input type ="checkbox" class="form-check-input" id="checkNoite" name="periodo[]" value="Noite"> Noite</label><br>
  <input type ="checkbox" class="form-check-input" id="checkSM" name="periodo[]" value="Sabado (Manhã)"> Sabado (Manhã) </label><br>
  
  <button type="submit">Enviar</button>
</form>    