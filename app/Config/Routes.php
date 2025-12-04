<?php

namespace Config;

$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
 * --------------------------------------------------------------------
 * Admin Routes (App\Controllers\Admin)
 * --------------------------------------------------------------------
 */
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Dashboard::index');

    // Reports
    $routes->get('reports', 'Reports::index');
    $routes->get('upload-report', 'UploadReport::index');
    $routes->post('upload-report/save', 'UploadReport::save');

    // Contact Users
    $routes->get('contact-user', 'ContactUser::index');
    $routes->post('contact-user/send', 'ContactUser::send');
    $routes->get('contact-user/info/(:num)', 'ContactUser::getClientInfo/$1');

    // Settings
    $routes->get('settings', 'AdminSetting::index');

    // Change Password
    $routes->get('change-password', 'AdminSetting::changePassword');
    $routes->post('change-password/update', 'AdminSetting::updatePassword');
});

/*
 * --------------------------------------------------------------------
 * Admin Authentication (Signup / Login)
 * --------------------------------------------------------------------
 */
$routes->group('admin', ['namespace' => 'App\Controllers'], function ($routes) {

    // Signup
    $routes->get('signup', 'Admin::signup');
    $routes->post('saveSignup', 'Admin::saveSignup');

    // Authentication
    $routes->get('login', 'Admin::login');
    $routes->post('authenticate', 'Admin::authenticate');
    $routes->get('logout', 'Admin::logout');

    // Dashboard
    // $routes->get('dashboard', 'Admin::dashboard');
});

/*
 * --------------------------------------------------------------------
 * Client Routes
 * --------------------------------------------------------------------
 */
$routes->group('client', ['namespace' => 'App\Controllers'], function ($routes) {

    $routes->get('dashboard', 'ClientController::dashboard');
    $routes->get('reports', 'ClientController::reports');
    $routes->get('profile', 'ClientController::profile');
    $routes->post('saveProfile', 'ClientController::saveProfile');
    $routes->get('settings', 'ClientController::settings');
    $routes->get('logout', 'LoginController::logout');
});

/*
 * --------------------------------------------------------------------
 * General Login (Non-Admin)
 * --------------------------------------------------------------------
 */
$routes->get('/login', 'LoginController::index');
$routes->post('/login', 'LoginController::authenticate');
$routes->get('/logout', 'LoginController::logout');

/*
 * --------------------------------------------------------------------
 * Admin Client Routes (App\Controllers)
 * --------------------------------------------------------------------
 */
$routes->group('admin', ['namespace' => 'App\Controllers'], function ($routes) {

    // Show all clients
    $routes->get('users', 'Clients::index');

});
// $routes->get('users', 'Clients::index');

/*
 * --------------------------------------------------------------------
 * OTP Login (Admin)
 * --------------------------------------------------------------------
 */
$routes->get('otp-login', 'OtpLoginController::loginForm');
$routes->post('otp-login/sendOtp', 'OtpLoginController::sendOtp');
$routes->post('otp-login/verifyOtp', 'OtpLoginController::verifyOtp');
$routes->get('otp-login/logout', 'OtpLoginController::logout');


// Admin Dashboard (fixed)
$routes->get('admin/dashboard', 'Admin::dashboard');


$routes->get('admin/contact-user/info/(:num)', 'Admin\ContactUser::getClientInfo/$1');


$routes->get('admin/upload-report', 'Admin\UploadReport::index');
$routes->post('admin/upload-report/save', 'Admin\UploadReport::save');


$routes->get('admin/all-client-reports', 'Admin\AllClientReports::index');

$routes->get('admin/all-client-reports/view/(:num)', 'Admin\AllClientReports::view/$1');
$routes->get('admin/all-client-reports/download/(:num)', 'Admin\AllClientReports::download/$1');

$routes->get('admin/CreateClients', 'Admin\CreateUser::index');
$routes->post('admin/CreateClients/save', 'Admin\CreateUser::save');


$routes->get('admin/view-client/(:num)', 'Admin\ViewClient::details/$1');
$routes->get('admin/view-client', 'Admin\ViewClient::index');

//$routes->get('admin/all-clients', 'Admin\AdminAllClients::index');

// app/Config/Routes.php
$routes->post('otp-client-login/sendOtp', 'OtpClientLogin::sendOtp');
$routes->post('otp-client-login/verifyOtp', 'OtpClientLogin::verifyOtp');


$routes->get('admin/view-clients', 'AllClientReports::index');
$routes->get('admin/view-file/(:any)', 'AllClientReports::viewFile/$1');
$routes->get('admin/download-file/(:any)', 'AllClientReports::downloadFile/$1');

$routes->get('admin/all-client-reports', 'AllClientReports::index');
//$routes->get('admin/all-clients', 'Admin\AdminAllClients::index');
$routes->get('admin/view-client/(:num)', 'Admin\AdminAllClients::viewClient/$1');
// Removed download-client-reports route since individual PDFs are opened directly
$routes->get('admin/download-all-reports', 'Admin\AdminAllClients::downloadAllReports');
$routes->get('admin/download-report-file/(:any)', 'Admin\AdminAllClients::downloadReportFile/$1');


// $routes->get('admin/all-clients/searchByName', 'Admin\AdminAllClients::searchByName');
$routes->get('admin/clients/search', 'Admin\AdminClientSearch::index');


$routes->get('admin/view-profile', 'AdminClientProfile::viewProfile');

