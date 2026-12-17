<?php
include('verifica_login.php');
include('connect.php');

$sql = 'select * from participante order by nome';

$pesqnome = '';
$sexo = '';
$data = '';

if (isset($_POST['submit'])) {

    $pesqnome = $_POST['pesqnome'];
    $sexo = $_POST['sexo'];
    $data = $_POST['date'];

    $sql = "select * from participante
    where nome like '%$pesqnome%'order by nome";

    // filtrar os participantes pelo sexo e pela data de nascimento
    if (!empty($sexo)) {
        $sql .= " and sexo = '$sexo'";
    }

    if (!empty($data)) {
        $sql .= " and `data de nascimento` = '$data'";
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
            echo 'Local: ' . $_SESSION['nome']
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
                <h1 style="color: white;">Participante</h1>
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

    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 10px; border-radius: 10px;">

        <form method="post">

            <div class="row align-items-center">

                <!-- PESQUISAR -->
                <div class="col">
                    <label class="form-label" style="color: white;text-align:center">
                        Pesquisa Parcial

                        <input style="width: 200px;"
                        class="form-control combobox-input"
                            id="pesqnome"
                            placeholder="Pesquisar"
                            name="pesqnome"
                            value="<?php echo htmlspecialchars($pesqnome); ?>">
                    </label>
                </div>

                <!-- DATA -->
                <div class="col">
                    <div style="width: 200px; margin: 0 auto;">
                        <label for="datepickerToggleInput" class="form-label"
                            style="color:white; display:block;">
                            Data de nascimento
                        </label>

                        <!-- MANTER DATA -->
                        <input type="date"
                            class="form-control"
                            id="datepickerToggleInput"
                            name="date"
                            value="<?php echo htmlspecialchars($data); ?>">
                    </div>
                </div>

                <!-- SEXO -->
                <div class="col">
                    <div style="width: 200px; margin: 0 auto;">

                        <label for="sexo" class="form-label mb-2"
                            style="color: white; display:block;">
                            Sexo
                        </label>

                        <select class="form-control"
                            id="sexo"
                            style="width: 100%; border-radius: 10px;"
                            name="sexo">

                            <option value="">Todos</option>

                            <option value="F" <?php if ($sexo == 'F') echo 'selected'; ?>>
                                Feminino
                            </option>

                            <option value="M" <?php if ($sexo == 'M') echo 'selected'; ?>>
                                Masculino
                            </option>

                        </select>
                    </div>
                </div>

                <!-- CONSULTAR -->
                <div class="col d-flex justify-content-center align-items-center">

                    <button type="submit" name="submit" class="btn"
                        style="background-color: #4d000a; color: white; border: none;width: 150px;">
                        Consultar
                    </button>

                </div>

                <!-- LIMPAR -->
                <div class="col d-flex justify-content-center align-items-center">

                    <a href="parselect.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none;width: 150px;">
                            Limpar
                        </button>
                    </a>

                </div>

                <!-- INCLUIR -->
                <div class="col d-flex justify-content-center align-items-center">

                    <a href="parinsert.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none;width: 150px;">
                            Incluir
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
                        <th scope="col">Contato</th>
                        <th scope="col">Data de nascimento</th>
                        <th scope="col">Sexo</th>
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
                                <td>" . $row['contato'] . "</td>
                                <td>" . $row['data de nascimento'] . "</td>
                                <td>" . $row['sexo'] . "</td>

                                <td>

                                    <a href='parupdate.php?updateid={$row["id"]}'>
                                        <button type='button' class='btn-solid theme-inverse'>
                                            Alterar
                                        </button>
                                    </a>

                                    <a href='pardelete.php?deleteid={$row["id"]}'>
                                        <button type='button' class='btn-outline theme-danger'>
                                            Excluir
                                        </button>
                                    </a>

                                </td>
                            </tr>";
                        }
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>