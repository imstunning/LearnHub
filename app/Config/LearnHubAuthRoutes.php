<?php
// Loaded by existing Routes.php after development preview declarations.
$routes->setAutoRoute(false);
$routes->get('login','AuthController::form',['as'=>'login.form','filter'=>'lh-account:guest']);
$routes->post('login','AuthController::login',['as'=>'login.submit','filter'=>'lh-account:guest']);
$routes->post('logout','AuthController::logout',['as'=>'logout','filter'=>'lh-account:required']);
$routes->get('password/change','AuthController::passwordForm',['as'=>'password.form','filter'=>'lh-account:required']);
$routes->post('password/change','AuthController::changePassword',['as'=>'password.change','filter'=>'lh-account:required']);
$routes->group('explorer',['filter'=>'lh-account:explorer'],static function($routes){
    $routes->get('','ExplorerAccountController::dashboard',['as'=>'dashboard']);
    $routes->get('onboarding','ExplorerAccountController::onboarding',['as'=>'onboarding']);
    $routes->get('progress','ExplorerAccountController::progress',['as'=>'explorer.progress']);
    $routes->get('profile','ExplorerAccountController::profile',['as'=>'profile']);
    $routes->post('profile','ExplorerAccountController::updateProfile',['as'=>'profile.update']);
});
$routes->group('admin',['filter'=>'lh-account:admin'],static function($routes){
    $routes->get('','AdminUserController::dashboard',['as'=>'admin.dashboard']);
    $routes->get('profile','AuthController::adminProfile',['as'=>'admin.profile']);
    $routes->get('users','AdminUserController::index',['as'=>'users.index']);
    $routes->get('users/new','AdminUserController::create',['as'=>'users.create']);
    $routes->post('users','AdminUserController::store',['as'=>'users.store']);
    $routes->get('users/(:num)','AdminUserController::show/$1',['as'=>'users.show']);
    $routes->post('users/(:num)','AdminUserController::update/$1',['as'=>'users.update']);
    foreach(['reset','deactivate','reactivate','delete'] as $action)$routes->post('users/(:num)/'.$action,'AdminUserController::'.$action.'/$1',['as'=>'users.'.$action]);
});
