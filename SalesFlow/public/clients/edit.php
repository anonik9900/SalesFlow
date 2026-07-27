<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM clients
    WHERE id = :id
");

$stmt->execute([
    'id' => $id
]);

$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="it">

<head>

<?php include("../../includes/head.php"); ?>

</head>

<body>

<?php include("../../includes/sidebar.php"); ?>

<div class="content">

<?php include("../../includes/header.php"); ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Modifica Cliente</h2>

    <a href="index.php" class="btn btn-secondary">
        ← Torna alla lista
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-header">

        <strong>Dati Cliente</strong>

    </div>

    <div class="card-body">

        <form action="save.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $client['id'] ?>">

            <?php include("../../includes/client-form.php"); ?>

            <hr>

            <button
                type="submit"
                class="btn btn-primary">

                💾 Salva Modifiche

            </button>

            <a
                href="index.php"
                class="btn btn-light">

                Annulla

            </a>

        </form>

    </div>

</div>

</div>

</body>

</html>