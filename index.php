<?php
session_start();

if (isset($_SESSION['korisnik_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem za komunalne probleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .glavni-kontejner {
        margin-top: 150px;
    }
    </style>
</head>

<body>

    <div class="container glavni-kontejner text-center">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Sistem za praćenje komunalnih problema</h1>
                <p class="col-md-8 fs-4 mx-auto text-muted mb-5">
                    Dobrodošli u zvaničnu evidenciju gradskih problema. Izaberite opciju ispod da biste nastavili.
                </p>
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="login.php" class="btn btn-primary btn-lg px-5 fw-bold">Prijavi se</a>
                    <a href="register.php" class="btn btn-outline-success btn-lg px-5 fw-bold">Registruj se</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>