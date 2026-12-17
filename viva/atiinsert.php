<?php
include('verifica_login.php');
include('connect.php');

// Feito com auxílio de IA: recupera os locais cadastrados para preencher a seleção
$sql = "SELECT id, nome FROM local ORDER BY nome";
$resultlocal = mysqli_query($con, $sql);

// Recupera mensagem de sucesso
$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);

$erro = '';

if (isset($_POST['submit'])) {
    $nome = trim($_POST['nome']);
    $data = $_POST['date'];
    $capacidade = trim($_POST['capacidade']);
    $idlocal = $_POST['idlocal'] ?? '';

    // Validação dos campos obrigatórios
    if (empty($nome) || empty($data) || empty($capacidade) || empty($idlocal)) {
        $erro = 'Preencha todos os campos!';
    }

    // Validação da capacidade
    elseif (!is_numeric($capacidade) || $capacidade <= 0 || floor($capacidade) != $capacidade) {
        $erro = 'Digite uma capacidade válida!';
    } else {

        // Feito com auxílio de IA: verifica se o local escolhido existe
        $sql = "SELECT id FROM local WHERE id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "i", $idlocal);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) == 0) {
            $erro = 'Selecione um local válido!';
        } else {

            mysqli_stmt_close($stmt);

            // Cadastro da atividade
            $sql = "INSERT INTO atividade(nome, data, capacidade, idlocal) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "ssii", $nome, $data, $capacidade, $idlocal);

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['sucesso'] = 'Atividade cadastrada com sucesso!';
                header('Location: atiinsert.php');
                exit();
            } else {
                die(mysqli_error($con));
            }
        }

        if (isset($stmt)) {
            mysqli_stmt_close($stmt);
        }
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
                <h1 style="color: white;">Adicionar Atividade</h1>
            </div>

            <div class="col-4">
                <a href="atiselect.php">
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
                            Nome da Atividade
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

                <!-- Capacidade -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="capacidade"
                            style="color: white; display:block;">
                            Capacidade
                        </label>

                        <input type="number"
                            class="form-control"
                            name="capacidade"
                            id="capacidade"
                            min="1"
                            step="1"
                            required
                            value="<?php echo htmlspecialchars($_POST['capacidade'] ?? ''); ?>"
                            style="width: 100%; border-radius: 10px;">
                    </div>
                </div>

                <!-- Data -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="datepickerToggleInput" class="form-label"
                            style="color:white; display:block;">
                            Data
                        </label>

                        <input type="date"
                            class="form-control"
                            id="datepickerToggleInput"
                            name="date"
                            required
                            value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Feito com auxílio de IA: mostra os locais cadastrados para seleção -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="idlocal" class="form-label"
                            style="color:white; display:block;">
                            Local
                        </label>

                        <select class="form-control"
                            name="idlocal"
                            id="idlocal"
                            required
                            style="width: 100%; height: 38px; border-radius: 10px;">

                            <option value="">Selecione um local</option>

                            <?php
                            if ($resultlocal) {
                                while ($rowlocal = mysqli_fetch_assoc($resultlocal)) {
                                    $selecionado = (isset($_POST['idlocal']) && $_POST['idlocal'] == $rowlocal['id']) ? 'selected' : '';

                                    echo "<option value='" . $rowlocal['id'] . "' $selecionado>"
                                        . htmlspecialchars($rowlocal['nome']) .
                                        "</option>";
                                }
                            }
                            ?>

                        </select>
                    </div>
                </div>

                <!-- Mensagens -->
                <div class="col-12">
                    <div style="width: 300px; margin: 0 auto;">

                        <?php if (!empty($erro) || !empty($sucesso)) { ?>

                            <div class="border rounded p-2 mt-3 text-center">

                                <?php if (!empty($erro)) { ?>
                                    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">

                                        <?php echo $erro; ?>

                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="alert" aria-label="Fechar">
                                        </button>

                                    </div>
                                <?php } ?>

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

                <!-- Botão -->
                <div class="col-12 d-flex align-items-end justify-content-center gap-3">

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