<?php

    /** @var \Laravel\Lumen\Routing\Router $router */

    /**
     * Vaccinations
     */

    $router->get('/vaccinations/unsynchronised', 'VaccinationController@unSynchronised');
    $router->get('/vaccinations/synchronised', 'VaccinationController@synchronised');
    $router->get('/vaccinations/random', 'VaccinationController@random');
    $router->get('/vaccinations/entry/{id}', 'VaccinationController@vaccination');
    $router->post('/vaccinations/entry/{id}/mark', 'VaccinationController@markRead');
    $router->get('/vaccinations/count/unsynchronised', 'VaccinationController@unSynchronisedCount');
    $router->get('/vaccinations/count/synchronised', 'VaccinationController@synchronisedCount');

    $router->get('/vaccinations', 'VaccinationController@unSynchronised');  // Legacy
    $router->get('/random/vaccination', 'VaccinationController@random');  // Legacy
    $router->get('/vaccination/{id}', 'VaccinationController@vaccination'); // Legacy
    $router->post('/mark/{id}', 'VaccinationController@markRead');  // Legacy
    $router->get('/vaccinations/count', 'VaccinationController@unSynchronisedCount');  // Legacy
    $router->get('/vaccinations/synchronised/count', 'VaccinationController@synchronisedCount'); // Legacy


    /**
     * Notifications
     */
    $router->post('/notifications', 'UserNotificationController@create');
    $router->post('/notification', 'UserNotificationController@create');    // Legacy


    /**
     * Vaccine Batch
     */
    $router->get('/vaccine-batches', 'VaccineBatchController@list');
    $router->post('/vaccine-batches', 'VaccineBatchController@add');

    $router->get('/vaccine-batch', 'VaccineBatchController@list');      // Legacy
    $router->post('/vaccine-batch', 'VaccineBatchController@add');      // Legacy

    /**
     * Inspection requests
     */
    $router->get('/inspection-requests/random', 'InspectionRequestController@random');
    $router->post('/inspection-requests', 'InspectionRequestController@update');
    $router->get('/inspection-requests/count/unsynchronised', 'InspectionRequestController@unSynchronisedCount');
    $router->get('/inspection-requests/count/synchronised', 'InspectionRequestController@synchronisedCount');

    $router->post('/inspection-requests/mark/{id}', 'VaccinationController@markRead'); // Legacy
    $router->get('/inspection-requests/count', 'InspectionRequestController@unSynchronisedCount'); // Legacy
    $router->get('/inspection-requests/synchronised/count', 'InspectionRequestController@synchronisedCount'); // Legacy

    /**
     * Audit trails
     */
    $router->get('/audit-trails/random', 'AuditTrailRequestController@random');
    $router->post('/audit-trails', 'AuditTrailRequestController@update');
    $router->get('/audit-trails/count/unsynchronised', 'AuditTrailRequestController@unSynchronisedCount');
    $router->get('/audit-trails/count/synchronised', 'AuditTrailRequestController@synchronisedCount');

    /**
     * ZKVI requests
     */
    $router->get('/dossiers/entry/{id}', 'ZkviController@retrieve');
    $router->post('/dossiers/entry/{id}/mark', 'ZkviController@markRead');
    $router->get('/dossiers/count/unsynchronised', 'ZkviController@unsynchronisedCount');
    $router->get('/dossiers/count/synchronised', 'ZkviController@synchronisedCount');

    $router->get('/dossiers/count', 'ZkviController@unsynchronisedCount'); // Legacy
    $router->get('/dossiers/synchronised/count', 'ZkviController@synchronisedCount'); // Legacy


    /**
     * Account requests
     */
    $router->get('/account_requests/random', 'AccountRequestController@random');
    $router->get('/account_requests/entry/{id}', 'AccountRequestController@accountRequest');
    $router->post('/account_requests/entry/{id}/mark', 'AccountRequestController@markRead');
    $router->get('/account_requests/count/unsynchronised', 'AccountRequestController@unSynchronisedCount');
    $router->get('/account_requests/count/synchronised', 'AccountRequestController@synchronisedCount');

    $router->get('/account_requests/count', 'AccountRequestController@unSynchronisedCount'); // Legacy
    $router->get('/account_requests/synchronised/count', 'AccountRequestController@synchronisedCount'); // Legacy
    $router->get('/random/account_request', 'AccountRequestController@random'); // Legacy
    $router->get('/account_request/{id}', 'AccountRequestController@accountRequest'); // Legacy
    $router->post('/account_request/mark/{id}', 'AccountRequestController@markRead'); // Legacy


    /**
     * User
     */
    $router->post('/user', 'UserController@create');
    $router->post('/user/reset', 'UserController@reset');
    $router->post('/user/2fa-reset', 'UserController@mfareset');
    $router->post('/user/activate', 'UserController@activate');
    $router->post('/user/deactivate', 'UserController@deactivate');
    $router->get('/user/account_jobs', 'UserController@getRandomAccountJob');
    $router->post('/user/account_jobs', 'UserController@resolveAccountJob');


    /**
     * Organisation
     */
    $router->post('/organisation', 'OrganisationController@create');
    $router->post('/organisation/entry/{id}', 'OrganisationController@update');


    /**
     * Registrants
     */
    $router->get('/registrants/random', 'RegistrantController@random');
    $router->post('/registrants/entry/{id}/mark', 'RegistrantController@markRead');

    $router->post('/registrants', 'RegistrantController@random'); // Legacy
    $router->post('/registrants/{id}', 'RegistrantController@markRead'); // Legacy
