<?php
// Set session lifetime to 5 hours
$lifetime = 18000; // 5 hours 
ini_set('session.gc_maxlifetime', $lifetime);
session_set_cookie_params($lifetime);
session_start();

include("view/header.php");
include("config/db-config.php");
require_once 'dbFunctions.php';
require_once 'autoloadFunctions.php';
use citation\User;

// for error display
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$message = "";

// REGISTER
if (isset($_POST['register'])) {

    $login = htmlentities($_POST['login']);
    $email = htmlentities($_POST['email']);
    $password = $_POST['password'];

    if (!empty($login) && !empty($email) && !empty($password)) {

        $user = SignUp($conn, $login, $email, $password);

        if ($user instanceof User) {
            $_SESSION['user'] = $user->getLogin();
            $_SESSION['email'] = $user->getEmail();
            $message = "Inscription réussie!\nVous pouvez maintenant ajouter des citations.";
        } else {
            $message = "Inscription échouée.";
        }

    } else {
        $message = "Tous les champs sont requis.";
    }
}

// SIGNIN
if (isset($_POST['signin'])) {

    $email = htmlentities($_POST['email_signin']);
    $password = $_POST['password_signin'];

    $user = SignIn($conn, $email, $password);

    if ($user instanceof User) {
            $_SESSION['user'] = $user->getLogin();
            $_SESSION['email'] = $user->getEmail();
            $message = "Bienvenue " . $user->getLogin() . "!\nVous pouvez maintenant ajouter des citations.";
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
} 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Authentication</title>
    <style>
        body { font-family: Arial; }
        .container { display: flex; gap: 50px; margin-top: 50px; }
        form { border: 1px solid #ccc; padding: 20px; width: 250px; }
        input { display: block; width: 100%; margin-bottom: 10px; padding: 5px; }
        button { padding: 5px 10px; }
        .message { margin-top: 20px; color: green; }
    </style>
</head>
<body>

<h2>Authentifiez vous avant d'ajouter des Citations..</h2>

<div class="container">

    <!-- REGISTER FORM -->
    <form method="post">
        <h3>Register</h3>
        <input type="text" name="login" placeholder="Login" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <!-- SignIN FORM -->
    <form method="post">
        <h3>Sign In</h3>
        <input type="email" name="email_signin" placeholder="Email" required>
        <input type="password" name="password_signin" placeholder="Password" required>
        <button type="submit" name="signin">Sign In</button>
    </form>

</div>

<?php if (!empty($message)) : ?>
    <div class="message"><?php echo $message; ?></div>
<?php endif; ?>

</body>
</html>