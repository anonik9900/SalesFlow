<?php
require_once("../../includes/auth.php");
require_once("../../config/database.php");


$search = trim($_GET['search'] ?? '');

if ($search === '') {

    $stmt = $pdo->query("
        SELECT *
        FROM clients
        ORDER BY created_at DESC
    ");

} else {

    $stmt = $pdo->prepare("
        SELECT *
        FROM clients
        WHERE first_name LIKE :search
           OR last_name LIKE :search
        ORDER BY created_at DESC
    ");

    $stmt->execute([
        'search' => "%{$search}%"
    ]);
}

$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cerca cliente..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

        <button class="btn btn-primary" type="submit">
            Cerca
        </button>
    </div>
</form>

<a href="create.php" class="btn btn-primary mb-3">
    + Nuovo Cliente
</a>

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

<a href="delete.php?id=<?= $client['id'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Eliminare questo cliente?')">

🗑️

</a>

<a href="view.php?id=<?= $client['id'] ?>"
class="btn btn-sm btn-primary">

👁️

</a>

</td>




</tr>

<?php endforeach; ?>

</tbody>

</table>