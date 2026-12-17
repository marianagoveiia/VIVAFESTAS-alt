
<?php
session_start();
include('connect.php');

// Recupera o email do usuário logado
$email = $_SESSION['email'] ?? '';

if (isset($_POST['submit'])) {

    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    // Busca a senha atual no banco
    $sql = "SELECT senha FROM colaborador WHERE email = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $senha_cadastrada);
    $encontrou = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // Verifica se a senha atual está correta
    if (!$encontrou || $senha_atual != $senha_cadastrada) {
        $_SESSION['erro_senha'] = 'Senha atual inválida!';
    }

    // Verifica se as novas senhas são iguais
    elseif ($nova_senha != $confirmar_senha) {
        $_SESSION['erro_senha'] = 'As senhas não conferem!';
    }

    // Verifica se a nova senha tem mais de 5 caracteres
    elseif (strlen($nova_senha) <= 5) {
        $_SESSION['erro_senha'] = 'A nova senha deve conter pelo menos 6 caracteres!';
    }

    else {

        // Atualiza a senha do colaborador
        $sql = "UPDATE colaborador SET senha = ? WHERE email = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $nova_senha, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $_SESSION['sucesso'] = 'Senha alterada com sucesso!';
        header('Location: menu.php');
        exit();
    }

    // Retorna para a tela com a mensagem de erro
    header('Location: updatesenha.php');
    exit();
}

// Recupera a mensagem de erro
$erro = $_SESSION['erro_senha'] ?? '';
unset($_SESSION['erro_senha']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Experiência Viva</title>
</head>

<body style="background-color: #4d000a;">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="container"
            style="
            background-color: rgba(0, 0, 0, 0.4);
            width: 900px;
            padding: 50px;
            border-radius: 20px;
        ">

            <form action="updatesenha.php" method="post">

                <!-- Botão voltar -->
                <div class="row align-items-center">
                    <div class="col">
                        <h1 style="color: white;">Alteração de Senha</h1>
                        <div id="emailHelp" class="form-text" style="color: white;">
                            Sua senha deve conter no mínimo 8 caracteres, incluindo letras maiúsculas, letras minúsculas, números e pelo menos um caractere especial.
                        </div>
                    </div>

                    <div class="col text-end">
                        <a href="menu.php" class="btn" style="background-color: #4d000a; color: #ffffffff; border: none; width: 100px;">
                            Voltar
                        </a>
                    </div>
                </div>

                <br>

                <!-- Senha atual -->
                <label class="form-label mb-2" style="color:white">Senha atual</label>
                <input type="password" class="form-control" id="senha_atual" name="senha_atual" style="width: 800px; border-radius: 10px;" placeholder="Digite a Senha Atual" required>

                <hr>

                <!-- Nova senha -->
                <label class="form-label mb-2" style="color:white">Nova Senha</label>
                <input type="password" class="form-control" id="nova_senha" name="nova_senha" style="width: 800px; border-radius: 10px;" placeholder="Digite a Nova Senha" required>

                <hr>

                <!-- Confirmação da senha -->
                <label class="form-label mb-2" style="color:white">Confirmar Senha</label>
                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" style="width: 800px; border-radius: 10px;" placeholder="Digite Novamente" required>

                <hr>

                <!-- Mostrar ou esconder as senhas -->
                <div class="mb-3 form-field">
                    <input type="checkbox" id="exampleCheck1" class="check" onclick="verSenha()">
                    <label for="exampleCheck1" style="color: white;">Ver senhas</label>
                </div>

                <!-- Mensagem de erro -->
                <?php
                if (!empty($erro)) {
                ?>

                    <div class="alert alert-danger mx-auto" role="alert" style="width: 400px;">
                        <p><?php echo $erro; ?></p>
                    </div>

                <?php
                }
                ?>

                <br>

                <!-- Botão alterar -->
                <div style="text-align: center;">
                    <button type="submit" name="submit" class="btn" style="background-color: #000000ff; color: white; border: none; width: 100px;">Alterar</button>
                </div>

            </form>

        </div>

    </div>

    <!-- JS -->
    <script>
        function verSenha() {
            let senha = document.getElementById("senha_atual");
            let nova = document.getElementById("nova_senha");
            let confirmar = document.getElementById("confirmar_senha");

            if (senha.type === "password") {
                senha.type = "text";
                nova.type = "text";
                confirmar.type = "text";
            } else {
                senha.type = "password";
                nova.type = "password";
                confirmar.type = "password";
            }
        }
    </script>

</body>

</html>
