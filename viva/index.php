<?php
session_start();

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

<body style="background-color: #4d000a;border-radius: 50px;">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">




        <div class="container"
            style="
        background-color: rgba(0, 0, 0, 0.4);
        text-align: center;
        width: 480px;
        margin: 100px auto;
        padding: 50px;
        border-radius: 20px;
    ">

            <img src="assets/img/logobranca_letra.png" alt="" style="border-radius: 70px;width: 200px;">
            <br>
            <br>




            <form action="login.php" method="post">
                <label class="form-label mb-2" style="color:white;">E-mail</label>
                <input type="email" class="form-control mx-auto d-block" name="email" id="email" style="width: 300px; border-radius: 10px;">
                <br>

                <label class="form-label mb-2" style="color:white">Senha</label>
                <input type="password" class="form-control mx-auto d-block" id="senha" name="senha" style="width: 300px; border-radius: 10px;">
                <br>



                <?php
                if (isset($_SESSION['nao_autenticado'])) {
                ?>


                    <div class="alert theme-danger mx-auto d-block" role="alert" style="width: 300px; ">
                        <p>ERROR: Usúario ou senha inválidos</p>
                    </div>


                <?php
                };
                unset($_SESSION['nao_autenticado']);
                ?>



                <br>



                <button type="submit" name="submit" class="btn-outline theme-secondary" style="background-color: #4d000a; color: white; border: none;width: 100px;">Conectar</button>
            </form>



        </div>

    </div>

    </div>
</body>

</html>