<?php
include('verifica_login.php');
include('connect.php');

$sql = "SELECT atividade.id, atividade.nome, atividade.data,
atividade.capacidade, atividade.idlocal, local.nome AS nomelocal
FROM atividade
INNER JOIN local ON atividade.idlocal = local.id
ORDER BY atividade.nome";

$pesqnome = '';

if (isset($_POST['submit'])) {
    $pesqnome = $_POST['pesqnome'];

    $sql = "SELECT atividade.id, atividade.nome, atividade.data,
    atividade.capacidade, atividade.idlocal, local.nome AS nomelocal
    FROM atividade
    INNER JOIN local ON atividade.idlocal = local.id
    WHERE atividade.nome LIKE '%$pesqnome%'
    ORDER BY atividade.nome";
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

<body style="background-color:  #4d000a;">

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
            <div class="col">
                <img src="assets/img/logotransparente.png" alt="Logo" width="100">
            </div>

            <div class="col">
                <h1 style="color: white;">Atividades</h1>
            </div>

            <div class="col">
                <a href="logout.php">
                </a>
            </div>
        </div>

    </div>
    <BR></BR>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 10px; border-radius: 10px;">

        <form method="post">

            <div class="row align-items-center">

                <!-- PESQUISAR -->
                <div class="col">
                    <label class="form-label" style="color: white;text-align:center">
                        Pesquisa Parcial
                        <input class="form-control combobox-input" id="pesqnome" placeholder="Pesquisar" name="pesqnome"
                            value="<?php echo $pesqnome; ?>">
                    </label>
                </div>

                <!-- CONSULTAR -->
                <div class="col d-flex justify-content-center align-items-center">

                    <button type="submit" name="submit" class="btn"
                        style="background-color: #4d000a; color: white; border: none;width: 200px;">
                        Consultar
                    </button>

                </div>

                <!-- LIMPAR -->
                <div class="col d-flex justify-content-center align-items-center">
                    <a href="atiselect.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none;width: 200px;">
                            Limpar
                        </button>
                    </a>
                </div>

                <!-- INCLUIR -->
                <div class="col d-flex justify-content-center align-items-center">
                    <a href="atiinsert.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none;width: 200px;">
                            Incluir
                        </button>
                    </a>
                </div>

                <!-- SAIR -->
                <div class="col d-flex justify-content-center align-items-center">
                    <a href="menu.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none;width: 200px;">
                            Sair
                        </button>
                    </a>
                </div>

            </div>
        </form>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:20px;padding:20px;border-radius:15px;">

        <!-- TABELA -->
        <div class="border rounded overflow-hidden">

            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Data</th>
                        <th scope="col">Capacidade</th>
                        <th scope="col">ID Local</th>
                        <th scope="col">Operação</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $result = mysqli_query($con, $sql);
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['nome'] . "</td>
                        <td>" . $row['data'] . "</td>
                        <td>" . $row['capacidade'] . "</td>
                        <td>" . $row['idlocal'] . "</td>
                        <td>

                        <a href='atiupdate.php?updateid={$row["id"]}'>

                         <button type='button' class='btn-solid theme-inverse'>Alterar
                         </button>

                        </a>

                        <a href='atidelete.php?deleteid={$row["id"]}'>

                         <button type='button' class='btn-outline theme-danger'>Excluir
                         </button>

                        </a>

                        </td>

                            </tr>
                        ";
                        }
                    }
                    ?>

                </tbody>
            </table>

        </div>
    </div>

</body>

</html>
