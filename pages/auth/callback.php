<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php'; // Pastikan composer ter-setup dengan Google Client
require_once __DIR__ . '/../../includes/connection.php';
require_once __DIR__ . '/../../config/env.php';

$client = new Google_Client();
$client->setClientId($_ENV['CLIENT_ID']);
$client->setClientSecret($_ENV['CLIENT_SECRET']);
$client->setRedirectUri($_ENV['REDIRECT_URI']); // ganti sesuai path hosting
$client->addScope("openid");
$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    
    if (!isset($token['error'])) {
        $client->setAccessToken($token['access_token']);
        $oauth = new Google_Service_Oauth2($client);
        $userData = $oauth->userinfo->get();

        // Data user dari Google
        $google_id = $userData->id;
        $email = $userData->email;
        $name = $userData->name;

        // Cek user sudah ada
        $check = $conn->query("SELECT * FROM users WHERE google_id = '$google_id'");
        if ($check->num_rows > 0) {
            $_SESSION['user_id'] = $google_id;
        } else {
            $stmt = $conn->prepare("INSERT INTO users (google_id, email, username) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $google_id, $email, $name);
            $stmt->execute();
            $_SESSION['user_id'] = $google_id;
        }

        header("Location: ../../public/"); // atau redirect ke halaman utama
        exit;
    } else {
        echo "Login gagal. Error: " . $token['error'];
    }
} else {
    echo "Tidak ada kode autentikasi.";
}
?>
