<?php
require_once 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId("GOOGLE_CLIENT_ID");
$client->setClientSecret("GOOGLE_CLIENT_SECRET");
$client->setRedirectUri("http://localhost:8000/callback.php");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    $oauth = new Google_Service_Oauth2($client);
    $user = $oauth->userinfo->get();

    echo "Hoş geldin: " . $user->name;
    echo "<br>Email: " . $user->email;
}
