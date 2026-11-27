<?php
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/core/users.php';

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$user = findUserByEmail($email);

if ( $user !== null && $password === $user['password'])
{
	$welcome = 'Bienvenue, ' . $user['first_name'] . ' ' . $user['last_name'] . ' !';
	
	render('login', ['pageTitle' => 'login - Onzer', 'authLayout' => false, 'welcome' => $welcome]);
		
}
else
{
	render('login', ['pageTitle' => 'login - Onzer', 'authLayout' => false, 'error' => 'Identifiants incorrect', 'email' => $email]);
}


?>

