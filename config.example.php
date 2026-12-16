<?php
// Database settings. Copy this file to config.php, then adapt it to your server.
// config.php is ignored by Git: your password never ends up on GitHub.
//
//            XAMPP        WAMP         MAMP
// port       3306         3306 (*)     8889
// password   '' (empty)   '' (empty)   'root'
//
// (*) WAMP installs MySQL and MariaDB: use the one on port 3306 (right-click the WAMP icon, Tools).

return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'dbname' => 'pokedex',
    'user' => 'root',
    'password' => '',
];
