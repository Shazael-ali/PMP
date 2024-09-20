<?php

$env = require(dirname(__DIR__).DIRECTORY_SEPARATOR.'.env.php');

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname='.$env['db.name'],
    'username' => $env['db.user'],
    'password' => $env['db.pwd'],
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
