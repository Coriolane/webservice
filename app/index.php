<?php

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/models/CommandeModel.php';

Flight::register('db', PDO::class, [
    'sqlite:' . __DIR__ . '/database.sqlite',
]);

Flight::route('GET /commandes', function () {
    Flight::json(CommandeModel::lister());
});

Flight::start();