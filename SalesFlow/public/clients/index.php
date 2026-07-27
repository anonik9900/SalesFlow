<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");


$countStmt = $pdo->query("SELECT COUNT(*) FROM clients");
$totalClients = $countStmt->fetchColumn();

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM clients WHERE 1=1";
$params = [];

if ($search !== '') {

    $sql .= " AND (
        first_name LIKE :search
        OR last_name LIKE :search
        OR phone LIKE :search
        OR email LIKE :search
    )";

    $params['search'] = "%{$search}%";
}

if ($status !== '') {

    $sql .= " AND status = :status";

    $params['status'] = $status;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include("../../includes/head.php"); ?>
<?php include("../../includes/sidebar.php"); ?>
<?php include("../../includes/header.php"); ?>
<form method="GET" class="row g-2 mb-4">

    <div class="col-md-6">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cerca cliente..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    </div>

    <div class="col-md-3">

        <select
            name="status"
            class="form-select">

            <option value="" <?= $status === '' ? 'selected' : '' ?>>Tutti</option>
            <option value="Lead" <?= $status === 'Lead' ? 'selected' : '' ?>>Lead</option>
            <option value="Attivo" <?= $status === 'Attivo' ? 'selected' : '' ?>>Attivo</option>
            <option value="Sospeso" <?= $status === 'Sospeso' ? 'selected' : '' ?>>Sospeso</option>

        </select>

    </div>

    <div class="col-md-3">

        <button class="btn btn-primary w-100">

            Filtra

        </button>

    </div>

</form>

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>👥 Clienti</h2>

    <a href="create.php" class="btn btn-primary">
        + Nuovo Cliente
    </a>

</div>

<p class="text-muted">
    Totale clienti:
    <strong><?= $totalClients ?></strong>
</p>

<table class="table table-hover">

    <thead>

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Telefono</th>
            <th>Email</th>
            <th>Città</th>
            <th>Stato</th>
            <th>Azioni</th>
        </tr>

    </thead>

    <tbody>

<?php foreach($clients as $client): ?>


<tr>

<td><?= $client["id"] ?></td>

<td>
<?= htmlspecialchars($client["first_name"]) ?>
<?= htmlspecialchars($client["last_name"]) ?>
</td>

<td><?= htmlspecialchars($client["phone"]) ?></td>

<td><?= htmlspecialchars($client["email"]) ?></td>

<td><?= htmlspecialchars($client["city"]) ?></td>

<td>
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
</td>

<td>

<a href="edit.php?id=<?= $client['id'] ?>"
class="btn btn-sm btn-warning">

✏️

</a>

<form action="delete.php" method="POST" class="d-inline"
      onsubmit="return confirm('Sei sicuro di voler eliminare questo cliente?');">

    <input
        type="hidden"
        name="id"
        value="<?= $client['id'] ?>">

    <button
        type="submit"
        class="btn btn-danger btn-sm">

        🗑️

    </button>

</form>

<a href="view.php?id=<?= $client['id'] ?>"
class="btn btn-sm btn-primary">

👁️

</a>

</td>




</tr>

<?php endforeach; ?>

</tbody>

</table>