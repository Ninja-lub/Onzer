<?php
function getUsers(): array
{
    return [
        ['first_name' => 'Alain', 'last_name' => 'Ministration', 'email' => 'admin@onzer.local', 'password' => 'Admin123!', 'is_admin' => true],
        ['first_name' => 'Ulysse', 'last_name' => 'Sateur', 'email' => 'user@onzer.local', 'password' => 'User123!', 'is_admin' => false],
    ];
}

function findUserByEmail(string $email): ?array
{
    foreach (getUsers() as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return $user;
        }
    }

    return null;
}
