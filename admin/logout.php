<?php

declare(strict_types=1);

require __DIR__ . '/../lib/bootstrap.php';

logout_admin();
header('Location: login.php');
exit;
