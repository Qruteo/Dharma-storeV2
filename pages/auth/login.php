<?php
require_once __DIR__ . '/../../config/env.php';

// Ganti dengan client_id dan redirect URI milikmu
$client_id = $_ENV['CLIENT_ID'];
$redirect_uri = $_ENV['REDIRECT_URI'];
$scope = 'email profile openid';

$auth_url = "https://accounts.google.com/o/oauth2/v2/auth?"
          . "client_id={$client_id}"
          . "&redirect_uri=" . urlencode($redirect_uri)
          . "&response_type=code"
          . "&scope=" . urlencode($scope)
          . "&access_type=offline";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login with Google</title>
    <link rel="stylesheet" href="../../src/css/output.css">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="p-6 bg-white rounded-xl shadow-md text-center space-y-4">
        <h1 class="text-xl font-semibold">Login dengan Google</h1>
        <p>Harap login dengan google agar dapat menggunakan fitur.</p>
        <a href="<?= $auth_url ?>" class="inline-block px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600 transition">
            Login with Google
        </a>
    </div>
</body>
</html>
