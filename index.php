<?php
require_once 'config/config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title><?php echo APP_NAME; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="assets/css/style.css">

</head>

<body>

    <div class="container mt-5">

        <div class="card header-card shadow mb-4">

            <div class="card-body text-center">

                <h1>🌤 <?php echo APP_NAME; ?></h1>

                <p class="text-muted">
                    Informasi Cuaca Menggunakan Open-Meteo API
                </p>

            </div>

        </div>

        <div class="card shadow mb-4">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-9 mb-2">

                        <input
                            type="text"
                            id="kota"
                            class="form-control"
                            placeholder="Masukkan nama kota">

                    </div>

                    <div class="col-md-3 mb-2">

                        <button
                            class="btn btn-primary w-100"
                            onclick="cekCuaca()">

                            Cari Cuaca

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <div id="hasil"></div>

        <div class="footer">
            © 2026 Weather App
        </div>

    </div>

    <script src="assets/js/app.js"></script>

</body>

</html>