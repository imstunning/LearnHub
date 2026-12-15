<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// LearnHub initialization: development preview only.
if (ENVIRONMENT === 'development') {
    $routes->get('dev/learnhub', 'LearnHubPreview::index', ['as' => 'learnhub.dev.preview']);
}

require APPPATH . 'Config/LearnHubAuthRoutes.php';

require APPPATH . 'Config/LearnHubBackendRoutes.php';
