
<?php
include('verifica_login.php');
include('connect.php');

// Feito com auxílio de IA: recupera mensagem de sucesso após o cadastro
$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);

$erro = '';

if (isset($_POST['submit'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $master = $_POST['master'] ?? '';

    // Feito com auxílio de IA: validação dos campos obrigatórios
    if (empty($nome) || empty($email) || empty($master)) {
        $erro = 'Preencha todos os campos!';
    }

    // Feito com auxílio de IA: validação do formato do e-mail
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido!';
    }

    else {
        // Feito com auxílio de IA: verifica se o e-mail já está cadastrado
        $sql = "SELECT email FROM colaborador WHERE email = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $erro = 'Este e-mail já está cadastrado!';
        } else {

            // Feito com auxílio de IA: cadastro utilizando consulta preparada
            $sql = "INSERT INTO colaborador(nome, email, master) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $master);

            if (mysqli_stmt_execute($stmt)) {

                // Feito com auxílio de IA: guarda mensagem e retorna à tela de inclusão
                $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso!';
                header('Location: colinsert.php');
                exit();

            } else {
                die(mysqli_error($con));
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>

    <title>Experiência Viva</title>
</head>

<body style="background-color: #4d000a;">

    <div>
        <h4 style="color: #00000063;">
            <?php
            echo 'Usuário: ' . $_SESSION['nome']
            ?>
        </h4>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:10px;padding:10px;border-radius:10px;">

        <div class="row align-items-center">

            <div class="col-4">
                <img src="assets/img/logotransparente.png" alt="Logo" width="100">
            </div>

            <div class="col-4 text-center">
                <h1 style="color: white;">Incluir Usuário</h1>
            </div>

            <div class="col-4">
                <a href="colselect.php">
                    <button type="button" class="btn"
                        style="background-color: #4d000a; color: white; border: none; width: 130px; border-radius: 10px;">
                        Voltar →
                    </button>
                </a>
            </div>

        </div>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 40px; border-radius: 10px;">

        <form method="post">

            <div class="row row-cols-2 g-4">

                <!-- Nome -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="nome" style="color:white; display:block;">
                            Nome do Usuário
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nome"
                            id="nome"
                            required
                            value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"
                            style="width: 100%; border-radius: 10px;">
                    </div>
                </div>

                <!-- Administrador -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="exampleFormControlSelect2" class="form-label mb-2"
                            style="color: white; display:block;">
                            Administrador
                        </label>

                        <select class="form-control"
                            name="master"
                            id="exampleFormControlSelect2"
                            required
                            style="width: 100%; border-radius: 10px;">

                            <option value="" selected disabled>Escolha</option>
                            <option value="1">Sim</option>
                            <option value="2">Não</option>
                        </select>
                    </div>
                </div>

                <!-- E-mail -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="email" style="color:white; display:block;">
                            E-mail
                        </label>

                        <input type="email"
                            class="form-control"
                            name="email"
                            id="email"
                            required
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                            style="width: 100%; border-radius: 10px;">

                        <!-- Feito com auxílio de IA: container de mensagens que aparece somente quando necessário -->
                        <?php if (!empty($erro) || !empty($sucesso)) { ?>

                            <div class="border rounded p-2 mt-3 text-center">

                                <!-- Mensagem de erro -->
                                <?php if (!empty($erro)) { ?>
                                    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">

                                        <?php echo $erro; ?>

                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="alert" aria-label="Fechar">
                                        </button>

                                    </div>
                                <?php } ?>

                                <!-- Mensagem de sucesso -->
                                <?php if (!empty($sucesso)) { ?>
                                    <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">

                                        <?php echo $sucesso; ?>

                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="alert" aria-label="Fechar">
                                        </button>

                                    </div>
                                <?php } ?>

                            </div>

                        <?php } ?>

                    </div>
                </div>

                <!-- Botões -->
                <div class="col d-flex align-items-end justify-content-center gap-3">

                    <button type="submit" class="btn primary"
                        style="background-color: #4d000a; color: white; border: none; width: 200px; border-radius: 10px;"
                        name="submit">
                        Cadastrar
                    </button>

                </div>

            </div>

        </form>
    </div>

</body>
</html>
