<?php

require_once("../../includes/auth.php");

$client = [];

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

<h2>Nuovo Cliente</h2>

<div class="card shadow-sm">

    <div class="card-body">

        <form action="save.php" method="POST">

            <?php include("../../includes/client-form.php"); ?>

            <button class="btn btn-primary">
                Salva Cliente
            </button>

        </form>

    </div>

</div>

</div>

</body>

</html>