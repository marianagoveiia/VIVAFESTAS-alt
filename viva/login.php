<?php
   session_start();
   include('connect.php');
   if (empty($_POST['email']) || empty($_POST['senha'])) {
      header('Location: index.php');
      exit();
   }
   $email = mysqli_real_escape_string($con, $_POST['email']);
   $senha = mysqli_real_escape_string($con, $_POST['senha']);
   $query = "select email, senha, nome, master from colaborador 
              where email='{$email}' and senha='{$senha}'";
   $result = mysqli_query($con, $query);
   $valores = mysqli_fetch_assoc($result);
   $linha = mysqli_num_rows($result);
   if ($linha == 1) {
    $nome = $valores['nome'];
    $master = $valores['master'];
    $_SESSION['nome'] = $nome;
    $_SESSION['email'] = $email;
    $_SESSION['master'] = $master;
    header('Location: menu.php');
    exit();
   } else {
     $_SESSION['nao_autenticado'] = true;
     header('Location: index.php');
     exit();
   }
?>