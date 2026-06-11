<?php
session_start();

if (!isset($_SESSION['korisnik_id'])) {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/php/konekcija.php';
require_once __DIR__ . '/classes/Prijava.php';

$prijavaObjekat = new Prijava($conn);

if (isset($_POST['dodaj_problem_btn'])) {
    $korisnikId = $_SESSION['korisnik_id'];
    $vrstaId    = $_POST['vrsta_id'];
    $lokacija   = $_POST['lokacija'];
    $opis       = $_POST['opis'];

    if ($lokacija != "" && $opis != "" && $vrstaId != "") {
        $podaci = [
            'user_id'  => $korisnikId,
            'vrsta_id' => $vrstaId,
            'lokacija' => $lokacija,
            'opis'     => $opis
        ];

        if ($prijavaObjekat->create($podaci)) {
            header("Location: dashboard.php");
            exit();
        }
    }
}

if (isset($_POST['azuriraj_prijavu_btn'])) {
    $idProblema = $_POST['id_problema'];
    $noviStatus = $_POST['novi_status'];
    $noviRadnik = $_POST['novi_radnik'];

    if ($noviRadnik == "") {
        $noviRadnik = "Nije dodeljen";
    }

    $podaciZaIzmenu = [
        'status' => $noviStatus,
        'radnik' => $noviRadnik
    ];
    
    if ($prijavaObjekat->update($idProblema, $podaciZaIzmenu)) {
        header("Location: dashboard.php");
        exit();
    }
}

if (isset($_GET['obrisi'])) {
    $idZaBrisanje = $_GET['obrisi'];
    if ($prijavaObjekat->delete($idZaBrisanje)) {
        header("Location: dashboard.php");
        exit();
    }
}

$sve_prijave = $prijavaObjekat->read();
$vrste_iz_baze = $conn->query("SELECT * FROM vrste_problema");
?>
<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrolna tabla - Glavna Evidencija</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f4f6f9;
    }

    .glavni-sadrzaj {
        margin-top: 25px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-info" href="dashboard.php">Komunalni Sistem v1.0</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Ulogovani ste kao: <strong><?php echo $_SESSION['korisnik_ime']; ?></strong>
                </span>
                <a href="php/logout.php" class="btn btn-outline-danger btn-sm fw-bold">Odjavi se</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 glavni-sadrzaj">

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-2">
                        <h6 class="mb-0 fw-bold">Prijavi novi komunalni problem u gradu</h6>
                    </div>
                    <div class="card-body p-3">
                        <form action="dashboard.php" method="POST" class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label for="vrsta_id" class="form-label small fw-bold mb-1">Kategorija problema</label>
                                <select class="form-select form-select-sm" id="vrsta_id" name="vrsta_id" required>
                                    <option value="">-- Izaberite kategoriju --</option>
                                    <?php 
                                if($vrste_iz_baze) {
                                    while($vrsta = $vrste_iz_baze->fetch_assoc()) { 
                                ?>
                                    <option value="<?php echo $vrsta['id']; ?>"><?php echo $vrsta['naziv']; ?></option>
                                    <?php 
                                    } 
                                }
                                ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="lokacija" class="form-label small fw-bold mb-1">Lokacija / Adresa</label>
                                <input type="text" class="form-control form-control-sm" id="lokacija" name="lokacija"
                                    placeholder="Unesite ulicu i broj" required>
                            </div>
                            <div class="col-md-4">
                                <label for="opis" class="form-label small fw-bold mb-1">Opis razloga prijave</label>
                                <input type="text" class="form-control form-control-sm" id="opis" name="opis"
                                    placeholder="Kratak opis situacije na terenu..." required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="dodaj_problem_btn"
                                    class="btn btn-primary btn-sm w-100 fw-bold py-1.5">
                                    Upiši u evidenciju
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-secondary text-white py-2.5">
                        <h5 class="mb-0 fw-bold">Glavna baza podataka i evidencija prijava</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 15%">Kategorija</th>
                                        <th style="width: 15%">Lokacija / Adresa</th>
                                        <th style="width: 20%">Kratak Opis</th>
                                        <th style="width: 10%">Datum Prijave</th>
                                        <th style="width: 10%">Prijavio</th>
                                        <th style="width: 25%">Ažuriranje (Status i Radnik)</th>
                                        <th style="width: 5%" class="text-center">Akcija</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($sve_prijave && $sve_prijave->num_rows > 0) { ?>
                                    <?php while($red = $sve_prijave->fetch_assoc()) { ?>
                                    <tr>
                                        <td><strong>#<?php echo $red['id']; ?></strong></td>
                                        <td><span
                                                class="badge bg-info text-dark w-100"><?php echo $red['vrsta_naziv']; ?></span>
                                        </td>
                                        <td><small class="fw-medium text-dark"><?php echo $red['lokacija']; ?></small>
                                        </td>
                                        <td><span class="text-muted small"><?php echo $red['opis']; ?></span></td>
                                        <td>
                                            <small class="text-secondary fw-bold">
                                                <?php echo $red['datum_prijave']; ?>
                                            </small>
                                        </td>
                                        <td><span
                                                class="text-primary small font-monospace">@<?php echo $red['korisnik_ime']; ?></span>
                                        </td>

                                        <td>
                                            <form action="dashboard.php" method="POST"
                                                class="row g-1 align-items-center">
                                                <input type="hidden" name="id_problema"
                                                    value="<?php echo $red['id']; ?>">

                                                <div class="col-4">
                                                    <select name="novi_status" class="form-select form-select-sm"
                                                        style="font-size: 0.8rem; padding: 2px 5px;">
                                                        <option value="Na čekanju"
                                                            <?php if($red['status'] == 'Na čekanju') echo 'selected'; ?>>
                                                            Na čekanju</option>
                                                        <option value="U procesu"
                                                            <?php if($red['status'] == 'U procesu') echo 'selected'; ?>>
                                                            U procesu</option>
                                                        <option value="Rešen"
                                                            <?php if($red['status'] == 'Rešen') echo 'selected'; ?>>
                                                            Rešen</option>
                                                    </select>
                                                </div>

                                                <div class="col-5">
                                                    <input type="text" name="novi_radnik"
                                                        class="form-control form-control-sm"
                                                        style="font-size: 0.8rem; padding: 2px 5px;"
                                                        value="<?php echo $red['radnik']; ?>"
                                                        placeholder="Radnik/Ekipa">
                                                </div>

                                                <div class="col-2">
                                                    <button type="submit" name="azuriraj_prijavu_btn"
                                                        class="btn btn-success btn-sm py-0 w-100"
                                                        title="Sačuvaj izmene">✓</button>
                                                </div>
                                            </form>
                                        </td>

                                        <td class="text-center">
                                            <a href="dashboard.php?obrisi=<?php echo $red['id']; ?>"
                                                class="btn btn-outline-danger btn-sm py-0 px-2">
                                                Obriši
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    <?php } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center p-5 text-muted fs-5">
                                            Baza podataka je trenutno prazna. Nema unetih prijava komunalnih problema.
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>