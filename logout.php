<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

logout_user();

$_SESSION['wallet_flash'] = [
    'message' => 'You have been signed out.',
    'type' => 'success',
];

header('Location: index.php');
exit;
