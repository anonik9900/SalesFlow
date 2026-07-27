<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");

$id = $_POST['id'] ?? null;

$first_name = trim($_POST['first_name']);
$last_name  = trim($_POST['last_name']);
$phone      = trim($_POST['phone']);
$email      = trim($_POST['email']);

if ($id) {

    $sql = "
        UPDATE clients
        SET
            first_name = :first_name,
            last_name = :last_name,
            phone = :phone,
            email = :email
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'phone'      => $phone,
        'email'      => $email,
        'id'         => $id
    ]);

} else {

    $sql = "
        INSERT INTO clients
        (first_name,last_name,phone,email)
        VALUES
        (:first_name,:last_name,:phone,:email)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'phone'      => $phone,
        'email'      => $email
    ]);

}

header("Location: index.php");
exit;