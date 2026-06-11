<?php
session_start();

if (isset($_SESSION['korisnik_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/php/konekcija.php';
$poruka_register = "";

if (isset($_POST['register_btn'])) {
    $username = $_POST['reg_username'];
    $email = $_POST['reg_email'];
    $password = $_POST['reg_password']; 

    if ($username != "" && $email != "" && $password != "") {
        
        $izjava = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $izjava->bind_param("sss", $username, $email, $password);

        if ($izjava->execute()) {
            $poruka_register = "<div class='alert alert-success'>Uspešna registracija! <a href='login.php' class='alert-link'>Prijavite se ovde</a>.</div>";
        } else {
            $poruka_register = "<div class='alert alert-danger'>Greška: Korisničko ime ili email već postoje.</div>";
        }
        $izjava->close();
    } else {
        $poruka_register = "<div class='alert alert-danger'>Sva polja su obavezna!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija korisnika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .reg-kontejner {
        margin-top: 100px;
        max-width: 450px;
    }
    </style>
</head>

<body>

    <div class="container reg-kontejner">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white text-center py-3">
                <h4 class="mb-0 fw-bold">Kreirajte nalog</h4>
            </div>
            <div class="card-body p-4">
                <?php echo $poruka_register; ?>

                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label for="reg_username" class="form-label fw-bold">Korisničko ime</label>
                        <input type="text" class="form-control" id="reg_username" name="reg_username" required>
                    </div>
                    <div class="mb-3">
                        <label for="reg_email" class="form-label fw-bold">Email adresa</label>
                        <input type="email" class="form-control" id="reg_email" name="reg_email" required>
                    </div>
                    <div class="mb-3">
                        <label for="reg_password" class="form-label fw-bold">Lozinka</label>
                        <input type="password" class="form-control" id="reg_password" name="reg_password" required>
                    </div>
                    <button type="submit" name="register_btn" class="btn btn-success w-100 py-2 fw-bold mb-3">Registruj
                        se</button>

                    <div class="text-center">
                        <a href="index.php" class="text-muted d-block small mb-1">← Nazad na početnu</a>
                        <span class="small text-muted">Već imate nalog? <a href="login.php">Prijavite se</a></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>