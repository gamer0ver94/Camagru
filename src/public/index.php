<?php
// Front controller: EVERY request comes here (see nginx config).

// Paths to the "app" and "public" folders
// DEFINE(): CREATES A CONSTANT (A NAMED VALUE THAT NEVER CHANGES)
// __DIR__: PHP CONSTANT, THE FOLDER OF THIS FILE
define('APP', __DIR__ . '/../app');
define('PUBLIC_DIR', __DIR__);

// Small helper functions used everywhere (like e() for escaping)
// REQUIRE: LOADS AND RUNS ANOTHER PHP FILE (FATAL ERROR IF MISSING)
require APP . '/Core/helpers.php';

// Autoloader: when a class is used, find its file in one of these folders
// SPL_AUTOLOAD_REGISTER(): GIVES PHP A FUNCTION TO CALL WHEN A CLASS IS NOT LOADED YET
spl_autoload_register(function ($class) {
    foreach (['Core', 'Controllers', 'Models'] as $folder) {
        $file = APP . "/$folder/$class.php";
        // FILE_EXISTS(): TRUE IF THE FILE IS THERE
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// Start the session (needed for login and CSRF)
Session::start();

// List of pages: method, URL, controller, function
$router = new Router();

// Gallery
$router->add('GET',  '/',        'GalleryController', 'index');
$router->add('GET',  '/gallery', 'GalleryController', 'index');
$router->add('POST', '/image/like',    'GalleryController', 'like');
$router->add('POST', '/image/comment', 'GalleryController', 'comment');

// Account: sign up, confirm email, login, logout
$router->add('GET',  '/register', 'AuthController', 'showRegister');
$router->add('POST', '/register', 'AuthController', 'register');
$router->add('GET',  '/verify',   'AuthController', 'verify');
$router->add('GET',  '/login',    'AuthController', 'showLogin');
$router->add('POST', '/login',    'AuthController', 'login');
$router->add('POST', '/logout',   'AuthController', 'logout');

// Forgot / reset password
$router->add('GET',  '/forgot',   'AuthController', 'showForgot');
$router->add('POST', '/forgot',   'AuthController', 'forgot');
$router->add('GET',  '/reset',    'AuthController', 'showReset');
$router->add('POST', '/reset',    'AuthController', 'reset');

// Settings of the logged-in user
$router->add('GET',  '/settings',          'UserController', 'settings');
$router->add('POST', '/settings/profile',  'UserController', 'updateProfile');
$router->add('POST', '/settings/password', 'UserController', 'updatePassword');

// Editor: make and delete pictures
$router->add('GET',  '/editor',       'EditorController', 'index');
$router->add('POST', '/image/create', 'ImageController',  'create');
$router->add('POST', '/image/delete', 'ImageController',  'delete');

// Find the page that matches this request and run it
$router->dispatch();
