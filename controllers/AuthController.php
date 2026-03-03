<?php
// controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $userModel;

    public function __construct($conn)
    {
        $this->userModel = new User($conn);
    }

    /* REGISTER */
    public function register($email, $password)
    {
        return $this->userModel->register($email, $password);
    }

    /* VERIFY */
    public function verify($code)
    {
        return $this->userModel->verify($code);
    }

    /* LOGIN (Email/Password) */
    public function login($email, $password)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $result = $this->userModel->login($email, $password);

        if (is_array($result)) {
            $_SESSION['user']  = $result['email'];
            $_SESSION['email'] = $result['email']; // optional (for consistency)
           header("Location: index.php?action=home");
            exit();
        }

        return $result;
    }

    /* LOGOUT */
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        header("Location: index.php?view=login");
        exit();
    }

    /* GOOGLE LOGIN */
    public function googleLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        require __DIR__ . '/../vendor/autoload.php';
        $google = require __DIR__ . '/../config/google.php';

        $client = new Google_Client();
        $client->setClientId($google['client_id']);
        $client->setClientSecret($google['client_secret']);
        $client->setRedirectUri($google['redirect_uri']);
        $client->addScope("email");
        $client->addScope("profile");

        $loginUrl = $client->createAuthUrl();
        header("Location: " . $loginUrl);
        exit();
    }

    /* GOOGLE CALLBACK */
   public function googleCallback()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require __DIR__ . '/../vendor/autoload.php';
    $google = require __DIR__ . '/../config/google.php';

    $client = new Google_Client();
    $client->setClientId($google['client_id']);
    $client->setClientSecret($google['client_secret']);
    $client->setRedirectUri($google['redirect_uri']);
    $client->addScope("email");
    $client->addScope("profile");

    if (!isset($_GET['code'])) {
        header("Location: index.php?action=login");
        exit();
    }

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        die("Google Login Error: " . $token['error']);
    }

    $client->setAccessToken($token['access_token']);
    $oauth2 = new Google_Service_Oauth2($client);
    $info = $oauth2->userinfo->get();

    $_SESSION['user']  = $info->email;
    $_SESSION['email'] = $info->email;
    $_SESSION['name']  = $info->name;

    header("Location: index.php?action=home");
    exit();
    }
}
