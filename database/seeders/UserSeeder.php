<?php

use App\Models\User;

$users = [
    [
        'name' => 'João Silva',
        'email' => 'joao@exemplo.com',
        'password' => password_hash('123456', PASSWORD_DEFAULT)
    ],
    [
        'name' => 'Maria Santos',
        'email' => 'maria@exemplo.com',
        'password' => password_hash('123456', PASSWORD_DEFAULT)
    ]
];

foreach ($users as $userData) {
    User::create($userData);
}
