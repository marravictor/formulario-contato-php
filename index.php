<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário da Empresa</title>
</head>
<body>
    
    <!-- Formulário que envia os dados para receber.php
        utilizando o método POST. -->
  
    <form action="" method="GET">

        <!-- Campo para o nome -->
        <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
        <br>

        <!-- Campo para o e-mail -->
        <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>
        <br>

        <label for="senha">Senha: </label><br>
            <input type="password" name="senha" id="senha"><br>
 

        <!-- Botão para enviar o formulário -->
        <button type="submit">Enviar</button>

    </form>
</body>
</html>