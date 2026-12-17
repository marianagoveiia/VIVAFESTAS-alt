
<?php
include('verifica_login.php');
include('connect.php');

$id = $_GET['updateid'];

$sql = 'select * from local where id=' . $id;
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$nome = $row['nome'];
$capacidade = $row['capacidade'];

if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $capacidade = $_POST['capacidade'];

    // Regras de validação

    if (empty($nome) || empty($capacidade)) {
        echo "<script>alert('Preencha todos os campos!');</script>";
    } elseif (!is_numeric($capacidade) || $capacidade <= 0 || floor($capacidade) != $capacidade) {
        echo "<script>alert('Digite uma capacidade válida!');</script>";
    } else {

        // Gravando no banco
        $sql = 'update local set nome = "' . $nome .
            '", capacidade="' . $capacidade .
            '" where id=' . $id;

        $result = mysqli_query($con, $sql);

        if ($result) {
            header('Location: locselect.php');
            exit();
        } else {
            die(mysqli_error($con));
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
                <h1 style="color: white;">Alterar Local</h1>
            </div>

            <div class="col-4">
                <a href="locselect.php" class="btn text-white"
                    style="background-color: #4d000a; width: 130px; color:aliceblue">
                    Voltar →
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
                            Nome do Local
                        </label>

                        <input type="text"
                            class="form-control"
                            name="nome"
                            id="nome"
                            required
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($nome); ?>">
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
                            style="width: 100%; border-radius: 10px;"
                            value="<?php echo htmlspecialchars($capacidade); ?>">
                    </div>
                </div>

                <!-- Botão -->
                <div class="col d-flex align-items-end justify-content-center gap-3">

                    <button type="submit" class="btn primary"
                        style="background-color: #4d000a; color: white; border: none; width: 200px; border-radius: 10px;"
                        name="submit">
                        Confirmar
                    </button>

                </div>

            </div>

        </form>

    </div>

</body>

</html>
