<?php
require_once 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId("GOOGLE_CLIENT_ID");
$client->setClientSecret("GOOGLE_CLIENT_SECRET");
$client->setRedirectUri("http://localhost:8000/callback.php");

$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();
?>

<a href="<?= $login_url ?>">
    Google ile Giriş Yap
</a>
