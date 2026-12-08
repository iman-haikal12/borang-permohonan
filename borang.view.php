
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permohonan Biasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <!-- BUTTON SESSION COOKIES MYSQL -->
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="index.php?papar=session"
               class="btn btn-success">
                Session
            </a>

            <a href="index.php?papar=cookies"
               class="btn btn-warning">
                Cookies
            </a>

            <a href="index.php?papar=sql"
               class="btn btn-info">
                MySQL
            </a>

        </div>

        <!-- TAJUK -->
        <h2 class="text-center mb-4">
            Permohonan Biasiswa
        </h2>

        <!-- BORANG -->
        <form action="proses.php" method="POST"
              id="borang" novalidate>

            <!-- NAMA -->
            <div class="mb-4">

                <label class="form-label">
                    Nama <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan nama"
                       value="<?php echo htmlspecialchars($data['nama']); ?>"
                       required>

                <small class="text-danger error-message"></small>

            </div>

            <!-- NO MATRIKS -->
            <div class="mb-4">

                <label class="form-label">
                    No Matriks <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="matrik"
                       class="form-control"
                       placeholder="Masukkan no matriks"
                       value="<?php echo htmlspecialchars($data['matrik']); ?>"
                       required>

                <small class="text-danger error-message"></small>

            </div>

            <!-- KURSUS -->
            <div class="mb-4">

                <label class="form-label">
                    Nama Kursus <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="kursus"
                       class="form-control"
                       placeholder="Masukkan nama kursus"
                       value="<?php echo htmlspecialchars($data['kursus']); ?>"
                       required>

                <small class="text-danger error-message"></small>

            </div>

            <!-- UNIVERSITI -->
            <div class="mb-4">

                <label class="form-label">
                    Nama Uni / Poli <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="universiti"
                       class="form-control"
                       placeholder="Masukkan nama universiti"
                       value="<?php echo htmlspecialchars($data['universiti']); ?>"
                       required>

                <small class="text-danger error-message"></small>

            </div>

            <p class="text-danger small">
                * Wajib diisi
            </p>

            <button type="submit"
                    class="btn btn-primary w-100">
                Submit
            </button>

        </form>

    </div>

</div>

<!-- VALIDATION -->
<script>

document.getElementById("borang").addEventListener("submit", function(event) {

    let inputs = this.querySelectorAll("input[required]");
    let valid = true;

    inputs.forEach(function(input) {

        let error = input.parentElement.querySelector(".error-message");

        if (input.value.trim() === "") {

            error.textContent = "Ruangan ini wajib diisi";
            valid = false;

        } else {

            error.textContent = "";

        }

    });

    if (!valid) {
        event.preventDefault();
    }

});

document.querySelectorAll("#borang input").forEach(function(input) {

    input.addEventListener("input", function() {

        let error = this.parentElement.querySelector(".error-message");

        if (this.value.trim() !== "") {
            error.textContent = "";
        }

    });

});

</script>

</body>
</html>
