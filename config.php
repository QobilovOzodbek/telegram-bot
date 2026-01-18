<?php
$env = parse_ini_file(__DIR__ . '/.env');
$token = $env['BOT_TOKEN'];
$api = "https://api.telegram.org/bot$token/";

function tg($method, $data = [])
{
    global $api;
    $options = [
        'http' => [
            'header' => "Content-Type: application/json",
            'method' => 'POST',
            'content' => json_encode($data)
        ]
    ];
    return file_get_contents($api . $method, false, stream_context_create($options));
}
