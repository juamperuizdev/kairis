<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Login y logout de la aplicación
$routes->get('/', 'Auth');
$routes->post('login', 'Auth::logIn');
$routes->get('logout', 'Auth::logOut');

// Test de email
$routes->post('test/email', 'Dashboard::testMail', ['filter' => 'SessionFilter']);

// Recuperación de credenciales
$routes->get('recovery', 'Auth::recoveryForm');
$routes->post('recovery', 'Auth::recoveryTry');
$routes->get('recovery/reset/(:any)', 'Auth::recoveryNewCredentials/$1');

// Dashboard
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'SessionFilter']);

// Administrators
$routes->group('administrators', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Administrator');
    $routes->get('new', 'Administrator::form');
    $routes->get('(:num)/form', 'Administrator::form/$1');
    $routes->post('save', 'Administrator::save');
    $routes->post('delete', 'Administrator::delete');
    $routes->post('delete-image', 'Administrator::deleteImage');
    $routes->post('status', 'Administrator::status');
    $routes->post('search/(:num)', 'Administrator::search/$1');
    $routes->post('search', 'Administrator::search');
});

// Clients
$routes->group('clients', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Client');
    $routes->get('new', 'Client::form');
    $routes->get('(:num)/form', 'Client::form/$1');
    $routes->post('save', 'Client::save');
    $routes->post('delete', 'Client::delete');
    $routes->post('delete-image', 'Client::deleteImage');
    $routes->post('status', 'Client::status');
    $routes->post('search/(:num)', 'Client::search/$1');
    $routes->post('search', 'Client::search');
});

// Contacts
$routes->group('contacts', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Contact');
    $routes->get('new', 'Contact::form');
    $routes->get('(:num)/form', 'Contact::form/$1');
    $routes->post('save', 'Contact::save');
    $routes->post('delete', 'Contact::delete');
    $routes->post('search/(:num)', 'Contact::search/$1');
    $routes->post('search', 'Contact::search');
});

// Projects
$routes->group('projects', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Project');
    $routes->get('new', 'Project::form');
    $routes->get('(:num)/form', 'Project::form/$1');
    $routes->post('save', 'Project::save');
    $routes->post('delete', 'Project::delete');
    $routes->post('search/(:num)', 'Project::search/$1');
    $routes->post('search', 'Project::search');
});

// Tasks
$routes->group('tasks', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Task');
    $routes->get('new', 'Task::form');
    $routes->get('(:num)/form', 'Task::form/$1');
    $routes->post('save', 'Task::save');
    $routes->post('delete', 'Task::delete');
    $routes->post('search/(:num)', 'Task::search/$1');
    $routes->post('search', 'Task::search');
});

// Providers
$routes->group('providers', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Provider');
    $routes->get('new', 'Provider::form');
    $routes->get('(:num)/form', 'Provider::form/$1');
    $routes->post('save', 'Provider::save');
    $routes->post('delete', 'Provider::delete');
    $routes->post('delete-image', 'Provider::deleteImage');
    $routes->post('status', 'Provider::status');
    $routes->post('search/(:num)', 'Provider::search/$1');
    $routes->post('search', 'Provider::search');
});

// Services
$routes->group('services', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Service');
    $routes->get('new', 'Service::form');
    $routes->get('(:num)/form', 'Service::form/$1');
    $routes->get('(:num)/renewals', 'Service::form/$1/renewals');
    $routes->get('(:num)/renewals/new', 'Renewal::formForService/$1');
    $routes->get('(:num)/renewals/(:num)/form', 'Renewal::formForService/$1/$2');
    $routes->post('(:num)/renewals/save', 'Renewal::save/$1');
    $routes->post('(:num)/renewals/delete', 'Renewal::delete/$1');
    $routes->post('save', 'Service::save');
    $routes->post('delete', 'Service::delete');
    $routes->post('status', 'Service::status');
    $routes->post('search/(:num)', 'Service::search/$1');
    $routes->post('search', 'Service::search');
});

// Audit
$routes->group('audit', ['filter' => 'SessionFilter'], function ($routes) {
    $routes->get('', 'Audit');
    $routes->post('search/(:num)', 'Audit::search/$1');
    $routes->post('search', 'Audit::search');
});