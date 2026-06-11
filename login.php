<?php
session_start();

if (isset($_SESSION['korisnik_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/php/konekcija.php';
$poruka_login = "";

if (isset($_POST['login_btn'])) {
    $username = $_POST['login_username'];
    $password = $_POST['login_password'];

    if ($username != "" && $password != "") {
        
        $izjava = $conn->prepare("SELECT id, username FROM users WHERE username = ? AND password = ?");
        $izjava->bind_param("ss", $username, $password);
        $izjava->execute();
        $rezultat = $izjava->get_result();

        if ($rezultat->num_rows === 1) {
            $korisnik = $rezultat->fetch_assoc();
            
            $_SESSION['korisnik_id'] = $korisnik['id'];
            $_SESSION['korisnik_ime'] = $korisnik['username'];

            header("Location: dashboard.php");
            exit();
        } else {
            $poruka_login = "<div class='alert alert-danger'>Pogrešno korisničko ime ili lozinka!</div>";
        }
        $izjava->close();
    } else {
        $poruka_login = "<div class='alert alert-danger'>Unesite korisničko ime i lozinku!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava na sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .login-kontejner {
        margin-top: 100px;
        max-width: 450px;
    }
    </style>
</head>

<body>

    <div class="container login-kontejner">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0 fw-bold">Prijava korisnika</h4>
            </div>
            <div class="card-body p-4">
                <?php echo $poruka_login; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="login_username" class="form-label fw-bold">Korisničko ime</label>
                        <input type="text" class="form-control" id="login_username" name="login_username" required>
                    </div>
                    <div class="mb-3">
                        <label for="login_password" class="form-label fw-bold">Lozinka</label>
                        <input type="password" class="form-control" id="login_password" name="login_password" required>
                    </div>
                    <button type="submit" name="login_btn" class="btn btn-primary w-100 py-2 fw-bold mb-3">Prijavi
                        se</button>

                    <div class="text-center">
                        <a href="index.php" class="text-muted d-block small mb-1">← Nazad na početnu</a>
                        <span class="small text-muted">Nemate nalog? <a href="register.php">Registrujte se</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>