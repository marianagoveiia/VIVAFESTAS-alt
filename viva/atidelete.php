
<?php
include('verifica_login.php');
include('connect.php');

$id = (int) $_GET['deleteid'];

// Feito com auxílio de IA: busca a atividade e o nome do local relacionado
$sql = "SELECT atividade.*, local.nome AS nomelocal
FROM atividade
INNER JOIN local ON atividade.idlocal = local.id
WHERE atividade.id = $id";

$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die('Atividade não encontrada!');
}

$nome = $row['nome'];
$capacidade = $row['capacidade'];
$data = $row['data'];
$nomelocal = $row['nomelocal'];

if (isset($_POST['submit'])) {

    // Feito com auxílio de IA: exclui a atividade após a confirmação
    $sql = "DELETE FROM atividade WHERE id = $id";

    $result = mysqli_query($con, $sql);

    if ($result) {
        header('Location: atiselect.php');
        exit();
    } else {
        die(mysqli_error($con));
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
                <h1 style="color: white;">Deletar Atividade</h1>
            </div>

            <div class="col-4">
                <a href="atiselect.php" class="btn text-white"
                    style="background-color: #4d000a; width: 130px; color:aliceblue">
                    Voltar →
                </a>
            </div>

        </div>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 40px; border-radius: 10px;">

        <form method="post"
            onsubmit="return confirm('Tem certeza de que deseja excluir esta atividade?');">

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
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($nome); ?>"
                            readonly>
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
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($capacidade); ?>"
                            readonly>
                    </div>
                </div>

                <!-- Data -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="date" class="form-label mb-2"
                            style="color:white; display:block;">
                            Data
                        </label>

                        <input type="date"
                            class="form-control"
                            id="date"
                            name="date"
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($data); ?>"
                            readonly>
                    </div>
                </div>

                <!-- Local -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="local" class="form-label mb-2"
                            style="color:white; display:block;">
                            Local
                        </label>

                        <input type="text"
                            class="form-control"
                            id="local"
                            name="local"
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($nomelocal); ?>"
                            readonly>
                    </div>
                </div>

                <!-- Botão Excluir -->
                <div class="col-12 d-flex align-items-end justify-content-center gap-3">

                    <button type="submit" class="btn primary"
                        style="background-color: #4d000a; color: white; border: none; width: 200px; border-radius: 10px;"
                        name="submit">
                        Excluir
                    </button>

                </div>

            </div>

        </form>
    </div>

</body>
</html>
