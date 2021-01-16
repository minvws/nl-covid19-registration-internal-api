<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/vaccinations', 'VaccinationController@unSynchronised');
$router->get('/vaccinations/synchronised', 'VaccinationController@synchronised');

$router->get('/random/vaccination', 'VaccinationController@random');

$router->get('/vaccination/{id}', 'VaccinationController@vaccination');
$router->post('/mark/{id}', 'VaccinationController@markRead');

$router->get('/vaccinations/count', 'VaccinationController@unSynchronisedCount');
$router->get('/vaccinations/synchronised/count', 'VaccinationController@synchronisedCount');

$router->post('/notification', 'UserNotificationController@create');

/**
 * Administrator
 */
$router->get('/account_requests/count', 'AccountRequestController@unSynchronisedCount');
$router->get('/account_requests/synchronised/count', 'AccountRequestController@synchronisedCount');

$router->get('/random/account_request', 'AccountRequestController@random');

$router->get('/account_request/{id}', 'AccountRequestController@accountRequest');
$router->post('/account_request/mark/{id}', 'AccountRequestController@markRead');

/**
 * Administrator
 */
$router->post('/administrator', 'UserController@create');
