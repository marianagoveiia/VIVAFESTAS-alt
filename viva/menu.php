<?php
include('verifica_login.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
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

    <div class="container"
        style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:10px;padding:10px;border-radius:15px;">

        <div class="row align-items-center">
            <div class="col">
                <img src="assets/img/logotransparente.png"
                    alt="Logo"
                    width="100">

            </div>

            <div class="col">
                <h1 style="color: white;">Menu Principal</h1>
            </div>

            <div class="col">

            </div>
        </div>

    </div>


    <div class="container"
        style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:10px;padding:10px;border-radius:15px;">




        <P></P>

        <div class="row row-cols-5">
            <div class="col">
                <a href="colselect.php">
                    <img src="assets/img/colaborador.png" alt="Colaborador" style="width: 150px; border-radius: 50px;">
                </a>
            </div>

            <div class="col">
                <a href="locselect.php">
                    <img src="assets/img/local.png" alt="Local" style="width: 150px; border-radius: 50px;">
                </a>
            </div>

            <div class="col">
                <a href="atiselect.php">
                    <img src="assets/img/atividade.png" alt="Atividade" style="width: 150px; border-radius: 50px;">
                </a>
            </div>

            <div class="col">
                <a href="parselect.php">
                    <img src="assets/img/participante.png" alt="Participante" style="width: 150px; border-radius: 50px;">
                </a>
            </div>

            <div class="col">
                <a href="atividade.html">
                    <img src="assets/img/inscricao.png" alt="Atividade" style="width: 150px; border-radius: 50px;">
                </a>
            </div>
        </div>
        <P style="color: white;"></P>

        <br>
        <hr>
        <a href="logout.php">
            <button type="button" name="sair" class="btn" style="background-color: #4d000a; color: white; border: none;width: 150px;">Logout</button>
        </a>

        <a href="troca_senha.php">
            <button type="button" name="trocarsenha" class="btn" style="background-color: #4d000a; color: white; border: none;width: 150px;">Trocar senha</button>
        </a>
    </div>

    </div>
</body>

</html>