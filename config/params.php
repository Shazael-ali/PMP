<?php
$env = require(dirname(__DIR__).DIRECTORY_SEPARATOR.'.env.php');

return [
    'adminEmail' => $env['email.admin'],
    'senderEmail' => $env['email.sender'],
    'senderName' => $env['email.sender.name'],
];
