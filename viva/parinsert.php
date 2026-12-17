
<?php
include('verifica_login.php');
include('connect.php');

// Feito com auxílio de IA: recupera mensagem de sucesso após o cadastro
$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);

$erro = '';

$sexo = '';
$data = '';

if (isset($_POST['submit'])) {
    $nome = trim($_POST['nome']);
    $contato = trim($_POST['contato']);
    $sexo = $_POST['sexo'] ?? '';
    $data = $_POST['date'] ?? '';

    // Feito com auxílio de IA: validação dos campos obrigatórios
    if (empty($nome) || empty($contato) || empty($sexo) || empty($data)) {
        $erro = 'Preencha todos os campos!';
    } else {

        // Feito com auxílio de IA: cadastro utilizando consulta preparada
        $sql = "INSERT INTO participante(nome, contato, sexo, `data de nascimento`)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $nome, $contato, $sexo, $data);

        if (mysqli_stmt_execute($stmt)) {

            // Feito com auxílio de IA: guarda mensagem e retorna à tela de inclusão
            $_SESSION['sucesso'] = 'Participante cadastrado com sucesso!';
            header('Location: parinsert.php');
            exit();

        } else {
            die(mysqli_error($con));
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
            echo 'Usuário: ' . $_SESSION['nome'];
            ?>
        </h4>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem; margin-top:10px; padding:10px; border-radius:10px;">

        <div class="row align-items-center">

            <div class="col-4">
                <img src="assets/img/logotransparente.png" alt="Logo" width="100">
            </div>

            <div class="col-4 text-center">
                <h1 style="color: white;">Incluir Usuário</h1>
            </div>

            <div class="col-4">
                <a href="parselect.php">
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

                <!-- DATA -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">

                        <label for="datepickerToggleInput" class="form-label"
                            style="color:white; display:block;">
                            Data de nascimento
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            id="datepickerToggleInput"
                            name="date"
                            required
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($data); ?>">

                    </div>
                </div>

                <!-- CONTATO -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="contato" style="color:white; display:block;">
                            Contato
                        </label>

                        <input type="text"
                            class="form-control"
                            name="contato"
                            id="contato"
                            required
                            value="<?php echo htmlspecialchars($_POST['contato'] ?? ''); ?>"
                            style="width: 100%; border-radius: 10px;">
                    </div>
                </div>

                <!-- SEXO -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">

                        <label for="sexo" class="form-label mb-2"
                            style="color: white; display:block;">
                            Sexo
                        </label>

                        <select class="form-control"
                            id="sexo"
                            style="width: 100%; border-radius: 10px;"
                            name="sexo"
                            required>

                            <option value="">Selecione</option>

                            <option value="F" <?php if ($sexo == 'F') echo 'selected'; ?>>
                                Feminino
                            </option>

                            <option value="M" <?php if ($sexo == 'M') echo 'selected'; ?>>
                                Masculino
                            </option>

                        </select>
                    </div>
                </div>

                <!-- Botões -->
                <div class="col-12 d-flex align-items-end justify-content-center gap-3">

                    <button type="submit" class="btn primary"
                        style="background-color: #4d000a; color: white; border: none; width: 200px; border-radius: 10px;"
                        name="submit">
                        Cadastrar
                    </button>

                </div>

            </div>

            <!-- Mensagens -->
            <?php if (!empty($erro) || !empty($sucesso)) { ?>

                <div style="width: 350px; margin: 15px auto 0;">

                    <?php if (!empty($erro)) { ?>
                        <div class="alert alert-danger alert-dismissible fade show text-center mb-0" role="alert">

                            <?php echo $erro; ?>

                            <button type="button" class="btn-close"
                                data-bs-dismiss="alert" aria-label="Fechar">
                            </button>

                        </div>
                    <?php } ?>

                    <?php if (!empty($sucesso)) { ?>
                        <div class="alert alert-success alert-dismissible fade show text-center mb-0" role="alert">

                            <?php echo $sucesso; ?>

                            <button type="button" class="btn-close"
                                data-bs-dismiss="alert" aria-label="Fechar">
                            </button>

                        </div>
                    <?php } ?>

                </div>

            <?php } ?>

        </form>

    </div>

</body>

</html>
