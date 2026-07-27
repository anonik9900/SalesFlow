<?php

require_once("../../includes/auth.php");
require_once("../../config/database.php");

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$fiscal_code = trim($_POST['fiscal_code'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$city = trim($_POST['city'] ?? '');
$address = trim($_POST['address'] ?? '');
$notes = trim($_POST['notes'] ?? '');
$birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : null;
$province = strtoupper(trim($_POST['province'] ?? ''));
$zip_code = trim($_POST['zip_code'] ?? '');
$vat_number = trim($_POST['vat_number'] ?? '');
$status = $_POST['status'] ?? 'Lead';

if (empty($first_name) || empty($last_name)) {
    header("Location: index.php");
    exit;
}

if ($id) {

    $sql = "UPDATE clients SET
                first_name = :first_name,
                last_name = :last_name,
                fiscal_code = :fiscal_code,
                phone = :phone,
                email = :email,
                city = :city,
                address = :address,
                notes = :notes,
                birth_date = :birth_date,
                province = :province,
                zip_code = :zip_code,
                vat_number = :vat_number,
                status = :status
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'fiscal_code' => $fiscal_code,
        'phone' => $phone,
        'email' => $email,
        'city' => $city,
        'address' => $address,
        'notes' => $notes,
        'birth_date' => $birth_date,
        'province' => $province,
        'zip_code' => $zip_code,
        'vat_number' => $vat_number,
        'status' => $status,
        'id' => $id
    ]);

} else {

    $sql = "INSERT INTO clients (
                first_name,
                last_name,
                fiscal_code,
                phone,
                email,
                city,
                address,
                notes,
                birth_date,
                province,
                zip_code,
                vat_number,
                status
            ) VALUES (
                :first_name,
                :last_name,
                :fiscal_code,
                :phone,
                :email,
                :city,
                :address,
                :notes,
                :birth_date,
                :province,
                :zip_code,
                :vat_number,
                :status
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'fiscal_code' => $fiscal_code,
        'phone' => $phone,
        'email' => $email,
        'city' => $city,
        'address' => $address,
        'notes' => $notes,
        'birth_date' => $birth_date,
        'province' => $province,
        'zip_code' => $zip_code,
        'vat_number' => $vat_number,
        'status' => $status
    ]);

}

header("Location: index.php");
exit;