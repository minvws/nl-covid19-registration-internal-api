<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/vaccinations', 'VaccinationController@unSynchronised');
$router->get('/vaccinations/synchronised', 'VaccinationController@synchronised');

$router->get('/random/vaccination', 'VaccinationController@random');

$router->get('/vaccination/{id}', 'VaccinationController@vaccination');
$router->post('/mark/{id}', 'VaccinationController@markRead');

$router->get('/vaccinations/count', 'VaccinationController@unSynchronisedCount');
$router->get('/vaccinations/synchronised/count', 'VaccinationController@synchronisedCount');

/**
 * Notifications
 */
$router->post('/notification', 'UserNotificationController@create');

/**
 * Vaccine Batch
 */
$router->get('/vaccine-batch', 'VaccineBatchController@list');
$router->post('/vaccine-batch', 'VaccineBatchController@add');

/**
 * Inspection requests
 */
$router->post('/inspection-requests', 'InspectionRequestController@update');

$router->get('/inspection-requests/random', 'InspectionRequestController@random');
$router->post('/inspection-requests/mark/{id}', 'VaccinationController@markRead');

$router->get('/inspection-requests/count', 'InspectionRequestController@unSynchronisedCount');
$router->get('/inspection-requests/synchronised/count', 'InspectionRequestController@synchronisedCount');

/**
 * ZKVI requests
 */
$router->get('/zkvi/entry/{id}', 'ZkviController@retrieve');
$router->post('/zkvi/entry/{id}', 'ZkviController@markRead');

$router->get('/zkvi/count', 'ZkviController@unsynchronisedCount');
$router->get('/zkvi/synchronised/count', 'ZkviController@synchronisedCount');

/**
 * Account requests
 */
$router->get('/account_requests/count', 'AccountRequestController@unSynchronisedCount');
$router->get('/account_requests/synchronised/count', 'AccountRequestController@synchronisedCount');

$router->get('/random/account_request', 'AccountRequestController@random');

$router->get('/account_request/{id}', 'AccountRequestController@accountRequest');
$router->post('/account_request/mark/{id}', 'AccountRequestController@markRead');

/**
 * User
 */
$router->post('/user', 'UserController@create');
$router->post('/user/reset', 'UserController@reset');
$router->post('/user/2fa-reset', 'UserController@mfareset');
$router->post('/user/activate', 'UserController@activate');
$router->post('/user/deactivate', 'UserController@deactivate');

/**
 * Registrants
 */
$router->get('/registrants', 'RegistrantController@random');
$router->post('/registrants/{id}', 'RegistrantController@markRead');
