
<?php

require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/core/users.php';

// Récupération des données du formulaire
$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$passwordConfirmation = $_POST['password_confirmation'] ?? '';

$error = null;
$success = null;

// Règle 1 : prénom ou nom vide
if ($firstName === '' || $lastName === '') {
    $error = 'Saisissez votre prénom et votre nom.';
}

// Règle 2 : prénom ou nom de plus de 100 caractères
elseif (mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100) {
    $error = 'Le prénom et le nom ne peuvent pas dépasser 100 caractères.';
}

// Règle 3 : adresse email invalide
elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $error = 'Saisissez une adresse email valide.';
}

// Règle 4 : mot de passe de moins de 8 caractères
elseif (mb_strlen($password) < 8) {
    $error = 'Le mot de passe doit contenir au moins 8 caractères.';
}

// Règle 5 : confirmation différente du mot de passe
elseif ($password !== $passwordConfirmation) {
    $error = 'Les deux mots de passe ne correspondent pas.';
}

// Règle 6 : adresse email déjà utilisée
elseif (findUserByEmail($email) !== null) {
    $error = 'Cette adresse email est déjà utilisée.';
}

// Inscription réussie
else {
    $success = "Compte créé pour $firstName $lastName.";
}

// Affichage de la vue
render('create_user', [
    'pageTitle' => 'Inscription — Onzer',
    'authLayout' => false,
    'firstName' => $firstName,
    'lastName' => $lastName,
    'email' => $email,
    'error' => $error,
    'success' => $success
]);

?>

