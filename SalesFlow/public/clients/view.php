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

    <div>

        <h2>
            <?= htmlspecialchars($client['first_name']) ?>
            <?= htmlspecialchars($client['last_name']) ?>
        </h2>

        <small class="text-muted">
            Cliente #<?= $client['id'] ?>
        </small>

    </div>

    <div>

        <a
            href="edit.php?id=<?= $client['id'] ?>"
            class="btn btn-warning">

            ✏️ Modifica

        </a>

        <a
            href="index.php"
            class="btn btn-secondary">

            ← Torna alla lista

        </a>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>Informazioni Cliente</strong>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <p>
                    <strong>Nome</strong><br>
                    <?= htmlspecialchars($client['first_name']) ?>
                </p>

                <p>
                    <strong>Cognome</strong><br>
                    <?= htmlspecialchars($client['last_name']) ?>
                </p>

                <p>
                    <strong>Telefono</strong><br>
                    <?= htmlspecialchars($client['phone']) ?>
                </p>

                <p>
                    <strong>Email</strong><br>
                    <?= htmlspecialchars($client['email']) ?>
                </p>

            </div>

            <div class="col-md-6">

                <p>
                    <strong>Città</strong><br>
                    <?= htmlspecialchars($client['city']) ?>
                </p>

                <p>
                    <strong>Indirizzo</strong><br>
                    <?= htmlspecialchars($client['address']) ?>
                </p>

                <p>
                    <strong>Stato</strong><br>

                    <?php
                    switch ($client['status']) {

                        case 'Attivo':
                            echo '<span class="badge bg-success">Attivo</span>';
                            break;

                        case 'Lead':
                            echo '<span class="badge bg-warning text-dark">Lead</span>';
                            break;

                        case 'Sospeso':
                            echo '<span class="badge bg-danger">Sospeso</span>';
                            break;

                        default:
                            echo '<span class="badge bg-secondary">N/D</span>';
                    }
                    ?>

                </p>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header">

        <strong>Note</strong>

    </div>

    <div class="card-body">

        <?php if (!empty($client['notes'])): ?>

            <?= nl2br(htmlspecialchars($client['notes'])) ?>

        <?php else: ?>

            <span class="text-muted">
                Nessuna nota disponibile.
            </span>

        <?php endif; ?>

    </div>

</div>

</div>

</body>

</html>