<?php
session_start();

// Se in futuro l'utente è già autenticato
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SalesFlow | Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/variables.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="logo">

            <div class="logo-circle">
                SF
            </div>

            <h1>SalesFlow</h1>

            <p>Smart Dealer Management</p>

        </div>

        <form action="#" method="POST">

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    class="form-control"
                    placeholder="nome@email.it"
                    required>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input
                    type="password"
                    class="form-control"
                    placeholder="********"
                    required>

            </div>

            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox">

                <label class="form-check-label">

                    Ricordami

                </label>

            </div>

            <button class="btn btn-primary w-100">

                Accedi

            </button>

        </form>

        <div class="copyright">

            SalesFlow © 2026

        </div>

    </div>

</div>

<script src="../assets/js/login.js"></script>

</body>

</html>