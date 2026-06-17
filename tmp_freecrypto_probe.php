<?php

declare(strict_types=1);

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 8,
        'header' => "Accept: application/json\r\nAuthorization: Bearer epk9ogfb3ypoygfb6yh4\r\nUser-Agent: AtlasBTCWallet/1.0\r\n",
    ],
]);

$result = @file_get_contents('https://api.freecryptoapi.com/v1/getData?symbol=BTC', false, $context);

var_dump($result);
var_dump(error_get_last());
