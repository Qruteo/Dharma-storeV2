<?php
include '../includes/init.php';
include '../config/config.php';
$page = $_GET['page'] ?? 'home';
$file = "../pages/user/" . $page . ".php";
$script = "assets/js/" . $page . ".js";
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
<body class="bg-gray-200 flex flex-col min-h-screen min-w-full font-sans">

  <?php include(COMPONENTS_URL . "user/header.php");?>
  
  <main class="bg-gray-100 mx-auto w-full min-w-full flex-grow">
    <?php
    $logged = isset($_SESSION['user_id']);

    if(file_exists($file) && $logged) {
      include($file);
    } else {
      include("../pages/auth/login.php");
    }
    ?>
  </main>

  <?php include(COMPONENTS_URL . "user/footer.php");?>

  <script src="<?= $script ?>" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.0/dist/cdn.min.js" defer></script>

</body>
</html>