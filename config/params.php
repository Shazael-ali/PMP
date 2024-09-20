<?php
$env = require(dirname(__DIR__).DIRECTORY_SEPARATOR.'.env.php');

return [
    'adminEmail' => $env['email.admin'],
    'senderEmail' => $env['email.sender'],
    'senderName' => $env['email.sender.name'],

      'bsDependencyEnabled' => false, // this will not load Bootstrap CSS and JS for all Krajee extensions
      // you need to ensure you load the Bootstrap CSS/JS manually in your view layout before Krajee CSS/JS assets
      //
      // other params settings below
      'bsVersion' => '5.x',

];
