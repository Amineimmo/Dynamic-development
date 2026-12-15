<?php 

return [
    'GET' => [
        '/' => ['UserController', 'index'],
        '/users' => ['UserController', 'index'],
        '/users/create' => ['UserController', 'create'],
    ],
    'POST' => [
        '/users/create' => ['UserController', 'store'],
    ],
];