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

switch ($client['status']) {
    case 'Attivo':
        $badge = 'success';
        break;

    case 'Sospeso':
        $badge = 'danger';
        break;

    default:
        $badge = 'warning';
        break;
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

    <div>

        <h2>
            <?= htmlspecialchars($client['first_name']) ?>
            <?= htmlspecialchars($client['last_name']) ?>
        </h2>

        <span class="badge bg-<?= $badge ?>">
            <?= htmlspecialchars($client['status']) ?>
        </span>

    </div>

    <div>

        <a href="edit.php?id=<?= $client['id'] ?>" class="btn btn-primary">
            Modifica
        </a>

        <a href="index.php" class="btn btn-secondary">
            Torna alla lista
        </a>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Informazioni personali</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <strong>Nome</strong><br>
                <?= htmlspecialchars($client['first_name']) ?>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Cognome</strong><br>
                <?= htmlspecialchars($client['last_name']) ?>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Data di nascita</strong><br>
                <?= !empty($client['birth_date']) ? htmlspecialchars($client['birth_date']) : '-' ?>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Codice Fiscale</strong><br>
                <?= !empty($client['fiscal_code']) ? htmlspecialchars($client['fiscal_code']) : '-' ?>
            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Contatti</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <strong>Telefono</strong><br>
                <?= !empty($client['phone']) ? htmlspecialchars($client['phone']) : '-' ?>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Email</strong><br>
                <?= !empty($client['email']) ? htmlspecialchars($client['email']) : '-' ?>
            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Indirizzo</strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <strong>Indirizzo</strong><br>
                <?= !empty($client['address']) ? htmlspecialchars($client['address']) : '-' ?>
            </div>

            <div class="col-md-3 mb-3">
                <strong>Città</strong><br>
                <?= !empty($client['city']) ? htmlspecialchars($client['city']) : '-' ?>
            </div>

            <div class="col-md-1 mb-3">
                <strong>Prov.</strong><br>
                <?= !empty($client['province']) ? htmlspecialchars($client['province']) : '-' ?>
            </div>

            <div class="col-md-2 mb-3">
                <strong>CAP</strong><br>
                <?= !empty($client['zip_code']) ? htmlspecialchars($client['zip_code']) : '-' ?>
            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">
        <strong>Dati fiscali</strong>
    </div>

    <div class="card-body">

        <strong>Partita IVA</strong><br>

        <?= !empty($client['vat_number']) ? htmlspecialchars($client['vat_number']) : '-' ?>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header">
        <strong>Note</strong>
    </div>

    <div class="card-body">

        <?= !empty($client['notes'])
            ? nl2br(htmlspecialchars($client['notes']))
            : '<em>Nessuna nota disponibile.</em>' ?>

    </div>

</div>

</div>

</body>

</html>