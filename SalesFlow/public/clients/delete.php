<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {

    header("Location: index.php");
    exit;

}

$stmt = $pdo->prepare("
    DELETE FROM clients
    WHERE id = :id
");

$stmt->execute([
    'id' => $id
]);

header("Location: index.php");
exit;