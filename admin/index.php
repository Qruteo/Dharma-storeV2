<?php
include '../includes/init.php';
include '../config/config.php';
$page = $_GET['page'] ?? 'home';
$file = "../pages/admin/" . $page . ".php";
$script = "assets/js/" . $page . ".js";
require_once '../actions/auth_admin.php'; // misalnya ada validasi admin login
?>

<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dharma Store V2</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link href="<?= $csspath ?>" rel="stylesheet">
</head>
<body class="bg-gray-100 flex flex-col min-h-screen font-sans">

  <?php include(COMPONENTS_URL . "admin/header.php");?>
  
  <main class="mx-auto content-center text-center w-full min-w-full flex flex-grow">
    <?php
    if(file_exists($file)) {
        include($file);
    } else {
        echo "<h1 class='text-2xl font-bold text-red-500'>404 - Halaman tidak ditemukan</h1>";
    }
    ?>
  </main>

  <?php include(COMPONENTS_URL . "user/footer.php");?>

  <script src="<?= $script ?>" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.0/dist/cdn.min.js" defer></script>

</body>
</html>