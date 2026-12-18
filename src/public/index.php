<?php

define('APP', __DIR__ . '/../app');
define('PUBLIC_DIR', __DIR__);

require APP . '/Core/helpers.php';
require APP . '/Core/Database.php';
require APP . '/Core/Session.php';
require APP . '/Core/Csrf.php';
require APP . '/Core/Validator.php';
require APP . '/Core/Mailer.php';
require APP . '/Core/View.php';
require APP . '/Core/Router.php';

require APP . '/Models/User.php';
require APP . '/Models/Token.php';
require APP . '/Models/Image.php';
require APP . '/Models/Like.php';
require APP . '/Models/Comment.php';

require APP . '/Controllers/AuthController.php';
require APP . '/Controllers/UserController.php';
require APP . '/Controllers/EditorController.php';
require APP . '/Controllers/ImageController.php';
require APP . '/Controllers/GalleryController.php';

Session::start();

$router = new Router();

$router->add('GET',  '/',        'GalleryController', 'index');
$router->add('GET',  '/gallery', 'GalleryController', 'index');
$router->add('POST', '/image/like',    'GalleryController', 'like');
$router->add('POST', '/image/comment', 'GalleryController', 'comment');

$router->add('GET',  '/register', 'AuthController', 'showRegister');
$router->add('POST', '/register', 'AuthController', 'register');
$router->add('GET',  '/verify',   'AuthController', 'verify');
$router->add('GET',  '/login',    'AuthController', 'showLogin');
$router->add('POST', '/login',    'AuthController', 'login');
$router->add('POST', '/logout',   'AuthController', 'logout');

$router->add('GET',  '/forgot',   'AuthController', 'showForgot');
$router->add('POST', '/forgot',   'AuthController', 'forgot');
$router->add('GET',  '/reset',    'AuthController', 'showReset');
$router->add('POST', '/reset',    'AuthController', 'reset');

$router->add('GET',  '/settings',          'UserController', 'settings');
$router->add('POST', '/settings/profile',  'UserController', 'updateProfile');
$router->add('POST', '/settings/password', 'UserController', 'updatePassword');

$router->add('GET',  '/editor',       'EditorController', 'index');
$router->add('POST', '/image/create', 'ImageController',  'create');
$router->add('POST', '/image/delete', 'ImageController',  'delete');

$router->dispatch();
