<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/asesor', 'Asesor::index');
$routes->get('/profil', 'Profil::index');
$routes->get('/skema', 'Skema::index');
$routes->get('/skema/(:segment)', 'Skema::detail/$1');
$routes->get('/informasi', 'Informasi::index');
$routes->get('/galeri', 'Galeri::index');
$routes->get('/berita', 'Berita::index');
$routes->get('/berita/(:segment)', 'Berita::detail/$1');
$routes->get('/asesi', 'Asesi::index');
$routes->match(['get', 'post'], '/asesi/cari', 'Asesi::cari');
$routes->get('/sitemap.xml', 'Seo::sitemap');

/*
 * ──────────────────────────────────────────────────────────────
 * Admin routes
 * ──────────────────────────────────────────────────────────────
 */

// Auth — guest only
$routes->group('admin', ['filter' => 'adminGuest', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('login',  'Auth::login');
    $routes->post('login', 'Auth::attemptLogin');
});

// Protected admin area
$routes->group('admin', ['filter' => 'adminAuth', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Logout (must be logged in to logout — protects against logout-CSRF abuse on guests)
    $routes->post('logout', 'Auth::logout');

    // News
    $routes->get('news',                'News::index');
    $routes->match(['get','post'], 'news/create',     'News::create');
    $routes->match(['get','post'], 'news/edit/(:num)', 'News::edit/$1');
    $routes->post('news/delete/(:num)', 'News::delete/$1');

    // Asesi
    $routes->get('asesi',                  'Asesi::index');
    $routes->get('asesi/template',         'Asesi::downloadTemplate'); // Download Excel template
    $routes->match(['get','post'], 'asesi/import', 'Asesi::importExcel'); // Import dari Excel
    $routes->match(['get','post'], 'asesi/create',     'Asesi::create');
    $routes->match(['get','post'], 'asesi/edit/(:num)', 'Asesi::edit/$1');
    $routes->post('asesi/delete/(:num)', 'Asesi::delete/$1');

    // TUK
    $routes->get('tuks',                'Tuks::index');
    $routes->match(['get','post'], 'tuks/create',     'Tuks::create');
    $routes->match(['get','post'], 'tuks/edit/(:num)', 'Tuks::edit/$1');
    $routes->post('tuks/delete/(:num)', 'Tuks::delete/$1');

    // Asesor
    $routes->get('asesors',                'Asesors::index');
    $routes->match(['get','post'], 'asesors/create',     'Asesors::create');
    $routes->match(['get','post'], 'asesors/edit/(:num)', 'Asesors::edit/$1');
    $routes->post('asesors/delete/(:num)', 'Asesors::delete/$1');

    // Company (single row + nested legalitas)
    $routes->match(['get','post'], 'company/edit', 'Company::edit');
    $routes->match(['get','post'], 'company/legalitas/create',     'Company::legalitasCreate');
    $routes->match(['get','post'], 'company/legalitas/edit/(:num)','Company::legalitasEdit/$1');
    $routes->post('company/legalitas/delete/(:num)',               'Company::legalitasDelete/$1');

    // Schemes (with nested units & requirements via form)
    $routes->get('schemes',                'Schemes::index');
    $routes->match(['get','post'], 'schemes/create',     'Schemes::create');
    $routes->match(['get','post'], 'schemes/edit/(:num)', 'Schemes::edit/$1');
    $routes->post('schemes/delete/(:num)', 'Schemes::delete/$1');

    // Partners
    $routes->get('partners',                'Partners::index');
    $routes->match(['get','post'], 'partners/create',     'Partners::create');
    $routes->match(['get','post'], 'partners/edit/(:num)', 'Partners::edit/$1');
    $routes->post('partners/delete/(:num)', 'Partners::delete/$1');

    // Testimonials
    $routes->get('testimonials',                'Testimonials::index');
    $routes->match(['get','post'], 'testimonials/create',     'Testimonials::create');
    $routes->match(['get','post'], 'testimonials/edit/(:num)', 'Testimonials::edit/$1');
    $routes->post('testimonials/delete/(:num)', 'Testimonials::delete/$1');

    // Information (3 sub-resources: flow, req, ro)
    $routes->get('information', 'Information::index');

    $routes->match(['get','post'], 'information/flow/create',     'Information::flowCreate');
    $routes->match(['get','post'], 'information/flow/edit/(:num)','Information::flowEdit/$1');
    $routes->post('information/flow/delete/(:num)',               'Information::flowDelete/$1');

    $routes->match(['get','post'], 'information/req/create',     'Information::reqCreate');
    $routes->match(['get','post'], 'information/req/edit/(:num)','Information::reqEdit/$1');
    $routes->post('information/req/delete/(:num)',               'Information::reqDelete/$1');

    $routes->match(['get','post'], 'information/ro/create',     'Information::roCreate');
    $routes->match(['get','post'], 'information/ro/edit/(:num)','Information::roEdit/$1');
    $routes->post('information/ro/delete/(:num)',               'Information::roDelete/$1');

    // Gallery
    $routes->get('gallery',                'Gallery::index');
    $routes->match(['get','post'], 'gallery/create',     'Gallery::create');
    $routes->match(['get','post'], 'gallery/edit/(:num)', 'Gallery::edit/$1');
    $routes->post('gallery/delete/(:num)', 'Gallery::delete/$1');

    // Account (self-service: profile + password)
    $routes->match(['get','post'], 'account/profile',  'Account::profile');
    $routes->match(['get','post'], 'account/password', 'Account::password');

    // Users management (superadmin only — enforced di controller)
    $routes->get('users',                  'Users::index');
    $routes->match(['get','post'], 'users/create',     'Users::create');
    $routes->match(['get','post'], 'users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/delete/(:num)',   'Users::delete/$1');
});
