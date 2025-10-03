<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tabela_comandos";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM comandos";
$result = $conn->query($sql);


$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>linux</title>

    <!-- Link para utilizar pela Internet -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

	<!-- Link para utilizar no computador -->
	<link href="bootstrap533/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 
</head>
<body>

  <!-- Link para utilizar pela Internet -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
  <!-- Link para utilizar no computador -->
  <script src="bootstrap533/js/bootstrap.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <h3 class="display-3" style="font-weight: bold;">
    Principais Comandos
    <small class="text-body-secondary">Linux</small>
  </h3>

  <br>
  
  <table class="table table-dark">
    <thead>
      <tr>
        <th>Id</th>
        <th>Nome</th>
        <th>Sistema</th>
        <th>Descrição</th>
      </tr>
    </thead>
    <tbody>
      <tr><td class="table-info" style="font-weight: bolder;"></td> <td class="table-info">Encontra o caminho completo do diretório atual.</td></tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">cd</td> <td class="table-primary">Permite navegar até determinada pasta.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">ls</td>  <td class="table-info">Lista todos os arquivos e pastas dentro de um diretório.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">cat</td> <td class="table-primary">Lista os conteúdos de um arquivo de texto na saída padrão (sdout).</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">cp</td> <td class="table-info">Copia arquivos do diretório atual para uma pasta diferente.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">mv</td> <td class="table-primary">Pode ser usado para mover ou renomear arquivos.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">mkdir</td> <td class="table-info">Cria um novo diretório.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">rm</td> <td class="table-primary">Remove arquivos e diretórios.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">sudo</td> <td class="table-info">Executa um comando como superusuário.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">find</td> <td class="table-primary">Para buscar arquivos em diretórios.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">adduser</td> <td class="table-info">Adiciona o usuário ao sistema.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">su</td> <td class="table-primary">Altera o usuário de uma sessão de login sem efetuar logout do usuário atual.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">~</td> <td class="table-info">Representa o diretório inicial do usuário.</td>
      </tr>
      <tr>
        <td class="table-primary" style="font-weight: bolder;">whoam</td> <td class="table-primary">Exibe o nome do usuário logado no sistema.</td>
      </tr>
      <tr>
        <td class="table-info" style="font-weight: bolder;">touch</td> <td class="table-info">Cria arquivos vazios.</td>
      </tr>
    </tbody>
  </table>

<?php
if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id_comando"]. " - Nome do comando: " . $row["nome_comando"]. " " . "sistema: " . $row["sistema_comando"]. "descrição: " . $row["descricao_comando"]. "<br>";
  }
} else {
  echo "0 results";
}
?>
</td>
</tr>
</tbody>
</table>

  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRljxqPJmm-oP36yEBV02ZbJW7CmSsgbaQqWA&s">
  <img src="https://lucais2swag4electronics.wordpress.com/wp-content/uploads/2014/11/914d3-pinguino.gif">
  <img src="https://i.pinimg.com/originals/a6/67/3a/a6673a6f9bf48588b4b9bbff57b59a21.gif">
  <!-- <img src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/09331f04-27c3-4751-bd77-9cf8507091d7/dhsuidg-8293208d-6896-42da-9f13-e55e7bfcca86.gif?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiJcL2ZcLzA5MzMxZjA0LTI3YzMtNDc1MS1iZDc3LTljZjg1MDcwOTFkN1wvZGhzdWlkZy04MjkzMjA4ZC02ODk2LTQyZGEtOWYxMy1lNTVlN2JmY2NhODYuZ2lmIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.6Vl3W5CXv4d_Pj99tgNDp8YHFHx3-EZTTld3GHlVkqU"> -->
  <img src="https://i.pinimg.com/originals/60/39/c8/6039c8a0b4b5a8f6320da0dde95c29a8.gif">
  <img src="https://www.gif-maniac.com/gifs/28/28017.gif">
  <img src="https://www.gif-maniac.com/gifs/28/28032.gif">

  <br></br>
  <br></br>
  <br></br>
  <br></br>
  <br></br>

  <center><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/35/Tux.svg/1200px-Tux.svg.png"></center>

</body>
</html>
<?php

$sql = "SELECT id_comando, nome_comando, sistema_comando, FROM comandos";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
echo "<td class='table-info' style='font-weight: bolder;'>{$row['id_comando']}</td> - Name: {$row['nome_comando']} {$row['sistema_comando']}<br>";
  }
} else {
  echo "0 results";
}
$conn->close();
?>