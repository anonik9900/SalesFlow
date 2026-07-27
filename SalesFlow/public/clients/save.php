<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");

$sql = "INSERT INTO clients
(first_name,last_name,phone,email)
VALUES
(?,?,?,?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([

$_POST['first_name'],
$_POST['last_name'],
$_POST['phone'],
$_POST['email']

]);

header("Location:index.php");
exit;