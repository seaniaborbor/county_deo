<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Public\HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * API ROUTES
 * --------------------------------------------------------------------
 */
$routes->get('api/stats', 'Api\StatsController::index');

/*
 * --------------------------------------------------------------------
 * PUBLIC ROUTES (No Authentication Required)
 * --------------------------------------------------------------------
 */
$routes->get('/', 'Public\HomeController::index');
$routes->get('about', 'Public\HomeController::about');
$routes->get('contact', 'Public\HomeController::contact');
$routes->post('contact/submit', 'Public\ContactController::submit');
$routes->get('terms', 'Public\HomeController::terms');
$routes->get('privacy', 'Public\HomeController::privacy');

// Verification Routes
$routes->get('verification', 'Public\VerificationController::index', ['as' => 'verification']);
$routes->post('verification/search', 'Public\VerificationController::search', ['as' => 'verification.search']);
$routes->get('verification/results', 'Public\VerificationController::results', ['as' => 'verification.results']);
$routes->get('verification/verify/(:num)', 'Public\VerificationController::verify/$1', ['as' => 'verification.verify']);
$routes->get('verification/certificate/(:num)', 'Public\VerificationController::certificate/$1', ['as' => 'verification.certificate']);
/*
 * --------------------------------------------------------------------
 * AUTHENTICATION ROUTES
 * --------------------------------------------------------------------
 */
$routes->get('login', 'Auth\AuthController::login', ['as' => 'login']);
$routes->post('login', 'Auth\AuthController::attemptLogin');
$routes->get('logout', 'Auth\AuthController::logout', ['as' => 'logout']);
$routes->get('forgot-password', 'Auth\AuthController::forgotPassword', ['as' => 'forgot-password']);
$routes->post('forgot-password', 'Auth\AuthController::attemptForgot');
$routes->get('reset-password/(:any)', 'Auth\AuthController::resetPassword/$1', ['as' => 'reset-password']);
$routes->post('reset-password/(:any)', 'Auth\AuthController::attemptReset/$1');

/*
 * --------------------------------------------------------------------
 * ADMIN ROUTES (DEO Super Administrator Only)
 * --------------------------------------------------------------------
 */
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'Admin\DashboardController::index', ['as' => 'admin.dashboard']);
    
    // School Management
    $routes->get('schools', 'Admin\SchoolController::index', ['as' => 'admin.schools']);
    $routes->get('schools/create', 'Admin\SchoolController::create', ['as' => 'admin.schools.create']);
    $routes->post('schools/store', 'Admin\SchoolController::store', ['as' => 'admin.schools.store']);
    $routes->get('schools/view/(:num)', 'Admin\SchoolController::view/$1', ['as' => 'admin.schools.view']);
    $routes->get('schools/edit/(:num)', 'Admin\SchoolController::edit/$1', ['as' => 'admin.schools.edit']);
    $routes->post('schools/update/(:num)', 'Admin\SchoolController::update/$1', ['as' => 'admin.schools.update']);
    $routes->get('schools/approve/(:num)', 'Admin\SchoolController::approve/$1', ['as' => 'admin.schools.approve']);
    $routes->get('schools/reject-form/(:num)', 'Admin\SchoolController::rejectForm/$1', ['as' => 'admin.schools.reject-form']);
    $routes->post('schools/reject/(:num)', 'Admin\SchoolController::reject/$1', ['as' => 'admin.schools.reject']);
    $routes->get('schools/suspend-form/(:num)', 'Admin\SchoolController::suspendForm/$1', ['as' => 'admin.schools.suspend-form']);
    $routes->post('schools/suspend/(:num)', 'Admin\SchoolController::suspend/$1', ['as' => 'admin.schools.suspend']);
    $routes->get('schools/reinstate/(:num)', 'Admin\SchoolController::reinstate/$1', ['as' => 'admin.schools.reinstate']);
    $routes->get('schools/resend-credentials/(:num)', 'Admin\SchoolController::resendCredentials/$1', ['as' => 'admin.schools.resend-credentials']);
    $routes->delete('schools/delete/(:num)', 'Admin\SchoolController::delete/$1', ['as' => 'admin.schools.delete']);
    $routes->post('schools/upload-logo/(:num)', 'Admin\SchoolController::uploadLogo/$1', ['as' => 'admin.schools.upload-logo']);
    
    // Academic Years
    $routes->get('academic-years', 'Admin\AcademicYearController::index', ['as' => 'admin.academic-years']);
    $routes->get('academic-years/create', 'Admin\AcademicYearController::create', ['as' => 'admin.academic-years.create']);
    $routes->post('academic-years/store', 'Admin\AcademicYearController::store', ['as' => 'admin.academic-years.store']);
    $routes->get('academic-years/edit/(:num)', 'Admin\AcademicYearController::edit/$1', ['as' => 'admin.academic-years.edit']);
    $routes->post('academic-years/update/(:num)', 'Admin\AcademicYearController::update/$1', ['as' => 'admin.academic-years.update']);
    $routes->get('academic-years/activate/(:num)', 'Admin\AcademicYearController::activate/$1', ['as' => 'admin.academic-years.activate']);
    $routes->get('academic-years/deactivate/(:num)', 'Admin\AcademicYearController::deactivate/$1', ['as' => 'admin.academic-years.deactivate']);
    $routes->delete('academic-years/delete/(:num)', 'Admin\AcademicYearController::delete/$1', ['as' => 'admin.academic-years.delete']);
    
    // User Management
    $routes->get('users', 'Admin\UserController::index', ['as' => 'admin.users']);
    $routes->get('users/create', 'Admin\UserController::create', ['as' => 'admin.users.create']);
    $routes->post('users/store', 'Admin\UserController::store', ['as' => 'admin.users.store']);
    $routes->get('users/edit/(:num)', 'Admin\UserController::edit/$1', ['as' => 'admin.users.edit']);
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1', ['as' => 'admin.users.update']);
    $routes->delete('users/delete/(:num)', 'Admin\UserController::delete/$1', ['as' => 'admin.users.delete']);
    $routes->post('users/assign-role/(:num)', 'Admin\UserController::assignRole/$1', ['as' => 'admin.users.assign-role']);
    $routes->post('users/remove-role/(:num)', 'Admin\UserController::removeRole/$1', ['as' => 'admin.users.remove-role']);
    $routes->post('users/toggle-status/(:num)', 'Admin\UserController::toggleStatus/$1', ['as' => 'admin.users.toggle-status']);
    
    // Message Routes
    $routes->get('messages', 'Admin\MessageController::index', ['as' => 'admin.messages']);
    $routes->get('messages/sent', 'Admin\MessageController::sent', ['as' => 'admin.messages.sent']);
    $routes->get('messages/send', 'Admin\MessageController::send', ['as' => 'admin.messages.send']);
    $routes->post('messages/store', 'Admin\MessageController::store', ['as' => 'admin.messages.store']);
    $routes->get('messages/view/(:num)', 'Admin\MessageController::view/$1', ['as' => 'admin.messages.view']);
    $routes->delete('messages/delete/(:num)', 'Admin\MessageController::delete/$1', ['as' => 'admin.messages.delete']);
    $routes->post('messages/archive/(:num)', 'Admin\MessageController::archive/$1', ['as' => 'admin.messages.archive']);
    
    // Settings
    $routes->get('settings', 'Admin\SettingController::index', ['as' => 'admin.settings']);
    $routes->post('settings/update-general', 'Admin\SettingController::updateGeneral', ['as' => 'admin.settings.update-general']);
    $routes->post('settings/update-email', 'Admin\SettingController::updateEmail', ['as' => 'admin.settings.update-email']);
    $routes->post('settings/update-upload', 'Admin\SettingController::updateUpload', ['as' => 'admin.settings.update-upload']);
    $routes->post('settings/update-features', 'Admin\SettingController::updateFeatures', ['as' => 'admin.settings.update-features']);
    $routes->post('settings/upload-logo', 'Admin\SettingController::uploadLogo', ['as' => 'admin.settings.upload-logo']);
    $routes->post('settings/test-email', 'Admin\SettingController::testEmail', ['as' => 'admin.settings.test-email']);
    
    // Reports
    $routes->get('reports', 'Admin\ReportController::index', ['as' => 'admin.reports']);
    $routes->get('reports/schools', 'Admin\ReportController::schools', ['as' => 'admin.reports.schools']);
    $routes->get('reports/instructors', 'Admin\ReportController::instructors', ['as' => 'admin.reports.instructors']);
    $routes->get('reports/students', 'Admin\ReportController::students', ['as' => 'admin.reports.students']);
    $routes->get('reports/school-summary/(:num)', 'Admin\ReportController::schoolSummary/$1', ['as' => 'admin.reports.school-summary']);
    $routes->post('reports/instructors/verify/(:num)', 'Admin\ReportController::verifyInstructor/$1', ['as' => 'admin.reports.instructors.verify']);
    $routes->post('reports/instructors/unverify/(:num)', 'Admin\ReportController::unverifyInstructor/$1', ['as' => 'admin.reports.instructors.unverify']);
    $routes->post('reports/students/verify/(:num)', 'Admin\ReportController::verifyStudent/$1', ['as' => 'admin.reports.students.verify']);
    $routes->post('reports/students/unverify/(:num)', 'Admin\ReportController::unverifyStudent/$1', ['as' => 'admin.reports.students.unverify']);
    
    // Audit Trail
    $routes->get('audit', 'Admin\AuditController::index', ['as' => 'admin.audit']);
    $routes->get('audit/view/(:num)', 'Admin\AuditController::view/$1', ['as' => 'admin.audit.view']);
    $routes->post('audit/clear-old', 'Admin\AuditController::clearOld', ['as' => 'admin.audit.clear-old']);
    $routes->get('audit/export', 'Admin\AuditController::export', ['as' => 'admin.audit.export']);
});

// API Routes
$routes->get('api/stats', 'Api\DashboardController::stats');
$routes->get('api/blog/latest', 'Api\BlogApiController::latest');

// Blog Routes
$routes->get('blog', 'Public\BlogController::index');
$routes->get('blog/search', 'Public\BlogController::search');
$routes->get('blog/(:any)', 'Public\BlogController::show/$1');

// Admin Blog Routes (add inside admin group)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    // Blog Management
    $routes->get('blog', 'Admin\BlogController::index', ['as' => 'admin.blog']);
    $routes->get('blog/create', 'Admin\BlogController::create', ['as' => 'admin.blog.create']);
    $routes->post('blog/store', 'Admin\BlogController::store', ['as' => 'admin.blog.store']);
    $routes->get('blog/edit/(:num)', 'Admin\BlogController::edit/$1', ['as' => 'admin.blog.edit']);
    $routes->post('blog/update/(:num)', 'Admin\BlogController::update/$1', ['as' => 'admin.blog.update']);
    $routes->delete('blog/delete/(:num)', 'Admin\BlogController::delete/$1', ['as' => 'admin.blog.delete']);
});

// School Statistics Routes (add to school group)
$routes->group('school', ['filter' => 'auth'], function($routes) {
    // ... existing routes ...
    
    // Statistics & Permits
    $routes->get('statistics/permit', 'School\StatisticsController::permit', ['as' => 'school.statistics.permit']);
    $routes->post('statistics/submit-permit', 'School\StatisticsController::submitPermit', ['as' => 'school.statistics.submit-permit']);
    $routes->get('statistics/statistics', 'School\StatisticsController::statistics', ['as' => 'school.statistics.statistics']);
    $routes->post('statistics/submit-statistics', 'School\StatisticsController::submitStatistics', ['as' => 'school.statistics.submit-statistics']);
});

// Admin Report Review Routes (add to admin group)
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    // ... existing routes ...
    
    // Report Review
    $routes->get('reports/review', 'Admin\ReportReviewController::index', ['as' => 'admin.reports.review']);
    $routes->get('reports/review/view/(:any)/(:num)', 'Admin\ReportReviewController::view/$1/$2', ['as' => 'admin.reports.review.view']);
    $routes->post('reports/review/approve/(:any)/(:num)', 'Admin\ReportReviewController::approve/$1/$2', ['as' => 'admin.reports.review.approve']);
    $routes->post('reports/review/reject/(:any)/(:num)', 'Admin\ReportReviewController::reject/$1/$2', ['as' => 'admin.reports.review.reject']);
    $routes->get('reports/review/export/(:any)', 'Admin\ReportReviewController::export/$1', ['as' => 'admin.reports.review.export']);
});

/*
 * --------------------------------------------------------------------
 * SCHOOL ROUTES (School Administrator Only)
 * --------------------------------------------------------------------
 */
$routes->group('school', ['filter' => 'auth'], function($routes) {
    // Dashboard
    $routes->get('dashboard', 'School\DashboardController::index', ['as' => 'school.dashboard']);
    
    // Profile
    $routes->get('profile', 'School\DashboardController::profile', ['as' => 'school.profile']);
    $routes->post('profile/update', 'School\DashboardController::updateProfile', ['as' => 'school.profile.update']);
    $routes->post('profile/logo', 'School\DashboardController::uploadLogo', ['as' => 'school.profile.logo']);
    $routes->get('change-password', 'School\DashboardController::changePassword', ['as' => 'school.change-password']);
    $routes->post('change-password/update', 'School\DashboardController::updatePassword', ['as' => 'school.change-password.update']);
    
    // Instructors
    $routes->get('instructors', 'School\InstructorController::index', ['as' => 'school.instructors']);
    $routes->get('instructors/create', 'School\InstructorController::create', ['as' => 'school.instructors.create']);
    $routes->post('instructors/store', 'School\InstructorController::store', ['as' => 'school.instructors.store']);
    $routes->get('instructors/edit/(:num)', 'School\InstructorController::edit/$1', ['as' => 'school.instructors.edit']);
    $routes->post('instructors/update/(:num)', 'School\InstructorController::update/$1', ['as' => 'school.instructors.update']);
    $routes->delete('instructors/delete/(:num)', 'School\InstructorController::delete/$1', ['as' => 'school.instructors.delete']);
    $routes->get('instructors/import', 'School\InstructorController::import', ['as' => 'school.instructors.import']);
    $routes->post('instructors/upload', 'School\InstructorController::upload', ['as' => 'school.instructors.upload']);
    $routes->get('instructors/template', 'School\InstructorController::downloadTemplate', ['as' => 'school.instructors.template']);
    
    // Students
    $routes->get('students', 'School\StudentController::index', ['as' => 'school.students']);
    $routes->get('students/create', 'School\StudentController::create', ['as' => 'school.students.create']);
    $routes->post('students/store', 'School\StudentController::store', ['as' => 'school.students.store']);
    $routes->get('students/edit/(:num)', 'School\StudentController::edit/$1', ['as' => 'school.students.edit']);
    $routes->post('students/update/(:num)', 'School\StudentController::update/$1', ['as' => 'school.students.update']);
    $routes->delete('students/delete/(:num)', 'School\StudentController::delete/$1', ['as' => 'school.students.delete']);
    $routes->post('students/photo/(:num)', 'School\StudentController::uploadPhoto/$1', ['as' => 'school.students.photo']);
    $routes->delete('students/delete-photo/(:num)', 'School\StudentController::deletePhoto/$1', ['as' => 'school.students.delete-photo']);
    $routes->get('students/import', 'School\StudentController::import', ['as' => 'school.students.import']);
    $routes->post('students/upload', 'School\StudentController::upload', ['as' => 'school.students.upload']);
    $routes->get('students/template', 'School\StudentController::downloadTemplate', ['as' => 'school.students.template']);
    
    // Messages
    $routes->get('messages', 'School\MessageController::index', ['as' => 'school.messages']);
    $routes->get('messages/sent', 'School\MessageController::sent', ['as' => 'school.messages.sent']);
    $routes->get('messages/send', 'School\MessageController::send', ['as' => 'school.messages.send']);
    $routes->post('messages/store', 'School\MessageController::store', ['as' => 'school.messages.store']);
    $routes->get('messages/view/(:num)', 'School\MessageController::view/$1', ['as' => 'school.messages.view']);
    $routes->delete('messages/delete/(:num)', 'School\MessageController::delete/$1', ['as' => 'school.messages.delete']);
    
    // Reports
    $routes->get('reports', 'School\ReportController::index', ['as' => 'school.reports']);
    $routes->get('reports/instructors', 'School\ReportController::instructors', ['as' => 'school.reports.instructors']);
    $routes->get('reports/students', 'School\ReportController::students', ['as' => 'school.reports.students']);
    $routes->get('reports/summary', 'School\ReportController::summary', ['as' => 'school.reports.summary']);
});
