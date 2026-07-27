<?php
session_start();

require_once("../config/database.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user"] = [
            "id" => $user["id"],
            "name" => $user["first_name"] . " " . $user["last_name"],
            "role" => $user["role"]
        ];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Email o password non validi.";

    }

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

        <form method="POST">

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="nome@email.it"
                    required>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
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

                <?php if($error): ?>

                    <div class="alert alert-danger">

                            <?= htmlspecialchars($error) ?>

                    </div>

                    <?php endif; ?>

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