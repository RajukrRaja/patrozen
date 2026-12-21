<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadCsvController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectTaskController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\PublicInvoiceController;
use App\Http\Controllers\Api\ChatProxyController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\ServicePackageController;
use App\Http\Controllers\Admin\AiCallCOntroller;
use App\Http\Controllers\InstantContactController;
use App\Http\Controllers\PublicSeoController;

Route::post('/instant-contact', [InstantContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('instant-contact.store');

Route::post('/ai/chat', [AiCallCOntroller::class, 'chat'])
    ->middleware('throttle:ai-chat')->name('ai.chat');

Route::post('/chat', [ChatProxyController::class, 'chat'])->middleware('throttle:ai-chat');

Route::get('/', [ServiceController::class, 'welcome'])->middleware('public-cache')->name('home');

// Public, crawlable landing pages.
Route::controller(PublicSeoController::class)->middleware('public-cache')->group(function () {
    Route::get('/services', 'services')->name('services.index');
    Route::get('/services/{slug}', 'service')->where('slug', '[a-zA-Z0-9_-]+')->name('services.show');
    Route::get('/service-categories', 'categories')->name('service-categories.index');
    Route::get('/service-categories/{slug}', 'byCategory')->where('slug', '[a-zA-Z0-9_-]+')->name('service-categories.show');
    Route::get('/industries', 'industries')->name('industries.index');
    Route::get('/industries/{slug}', 'industry')->name('industries.show');
    Route::get('/blog', 'blog')->name('blog.index');
    Route::get('/blog/category/{category}', 'blogCategory')->name('blog.category');
    Route::get('/blog/tag/{tag}', 'blogTag')->name('blog.tag');
    Route::get('/blog/{slug}', 'article')->name('blog.show');
    Route::get('/case-studies', 'page')->name('case-studies.index');
    Route::get('/case-studies/{slug}', 'unavailable')->name('case-studies.show');
    Route::get('/team', 'page')->name('team.index');
    Route::get('/team/{slug}', 'unavailable')->name('team.show');

    Route::get('/website-development-company-in-noida', 'noida')->name('noida');
    Route::redirect('/locations/noida', '/website-development-company-in-noida', 301);
    Route::redirect('/website-development-company-noida', '/website-development-company-in-noida', 301);
    Route::get('/about', 'page')->name('about');
    Route::get('/contact', 'page')->name('contact');
    Route::get('/pricing', 'page')->name('pricing');
    Route::get('/faq', 'page')->name('faq');
    Route::get('/careers', 'page')->name('careers');
    Route::get('/portfolio', 'page')->name('portfolio');
    Route::get('/testimonials', 'page')->name('testimonials');
    Route::get('/how-we-work', 'page')->name('how-we-work');
    Route::get('/privacy-policy', 'page')->name('privacy');
    Route::get('/terms-and-conditions', 'page')->name('terms');
    Route::get('/cookie-policy', 'page')->name('cookies');
    Route::get('/refund-policy', 'page')->name('refund');
    Route::get('/delivery-policy', 'page')->name('delivery');
    Route::get('/payment-policy', 'page')->name('payment');
    Route::get('/project-guides', 'projectGuideIndex')->name('project-guides.index');
    Route::get('/project-guides/{topic}', 'projectGuideTopic')->where('topic', '[a-z0-9-]+')->name('project-guides.topic');
    Route::get('/project-guides/{topic}/{context}', 'projectGuideContext')->where(['topic'=>'[a-z0-9-]+','context'=>'[a-z0-9-]+'])->name('project-guides.context');
    Route::get('/project-guides/{topic}/{context}/{artifact}', 'projectGuide')->where(['topic'=>'[a-z0-9-]+','context'=>'[a-z0-9-]+','artifact'=>'[a-z0-9-]+'])->name('project-guides.show');
    Route::get('/sitemap/project-guides/{page}', 'projectGuideSitemap')->where('page', '[1-9][0-9]*')->name('sitemap.project-guides');
    Route::get('/sitemap', 'sitemap')->name('sitemap');
    Route::get('/sitemap.xml', 'xmlSitemap')->name('sitemap.xml');
});

Route::get('/invoice/{token}', [PublicInvoiceController::class, 'show'])
    ->name('public.invoices.show');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Administrator-only sign-in and dashboard; public registration never grants this role.
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:admin-login')->name('admin.login.store');
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/admin/notifications/read-all', function () { auth()->user()->unreadNotifications->markAsRead(); return back(); })->name('admin.notifications.read-all');

    Route::redirect('/admin', '/admin/dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/reports', [DashboardController::class, 'reports'])->name('admin.reports.index');
    Route::get('/admin/tasks', [DashboardController::class, 'tasks'])->name('admin.tasks.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'role:admin,staff,client,user'])->group(function () {
    Route::get('/account', [DashboardController::class, 'account'])->name('account');
    Route::patch('/account', [DashboardController::class, 'updateAccount'])->name('account.update');
    Route::patch('/account/password', [DashboardController::class, 'password'])->name('account.password');
    Route::post('/account/verify-email', [DashboardController::class, 'sendVerification'])->middleware('throttle:3,1')->name('verification.send');
    Route::get('/email/verify/{id}/{hash}', [DashboardController::class, 'verifyEmail'])->middleware(['signed','throttle:6,1'])->name('verification.verify');
    Route::get('/portal/projects', [DashboardController::class, 'projectIndex'])->name('portal.projects.index');
    Route::get('/portal/invoices', [DashboardController::class, 'invoiceIndex'])->name('portal.invoices.index');
    Route::get('/portal/projects/{project}', [DashboardController::class, 'project'])->name('portal.projects.show');
    Route::get('/portal/invoices/{invoice}', [DashboardController::class, 'invoice'])->name('portal.invoices.show');
});
Route::post('/admin/projects/{project}/clients', [DashboardController::class, 'assignClient'])->middleware(['auth','role:admin'])->name('admin.projects.clients.store');
Route::delete('/admin/projects/{project}/clients/{user}', [DashboardController::class, 'removeClient'])->middleware(['auth','role:admin'])->name('admin.projects.clients.destroy');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])
            ->name('index');

        Route::get('/create', [UserManagementController::class, 'create'])
            ->name('create');

        Route::post('/', [UserManagementController::class, 'store'])
            ->name('store');

        Route::get('/{user}', [UserManagementController::class, 'show'])
            ->whereNumber('user')
            ->name('show');

        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])
            ->whereNumber('user')
            ->name('edit');

        Route::put('/{user}', [UserManagementController::class, 'update'])
            ->whereNumber('user')
            ->name('update');

        Route::delete('/{user}', [UserManagementController::class, 'destroy'])
            ->whereNumber('user')
            ->name('destroy');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/leads')
    ->name('admin.leads.')
    ->group(function () {

        Route::get('/', [LeadController::class, 'index'])
            ->name('index');

        Route::get('/create', [LeadController::class, 'create'])
            ->name('create');

        Route::post('/', [LeadController::class, 'store'])
            ->name('store');

        Route::get('/export-csv', [LeadCsvController::class, 'exportCsv'])
            ->name('export-csv');

        Route::post('/import-csv', [LeadCsvController::class, 'importCsv'])
            ->name('import-csv');

        Route::get('/download-csv-template', [LeadCsvController::class, 'downloadCsvTemplate'])
            ->name('download-csv-template');

        Route::get('/stats', [LeadController::class, 'stats'])
            ->name('stats');

        Route::get('/upcoming-follow-ups', [LeadController::class, 'upcomingFollowUps'])
            ->name('upcoming-follow-ups');

        Route::get('/overdue-follow-ups', [LeadController::class, 'overdueFollowUps'])
            ->name('overdue-follow-ups');

        Route::get('/duplicate-check', [LeadController::class, 'duplicateCheck'])
            ->name('duplicate-check');

        Route::post('/bulk-assign', [LeadController::class, 'bulkAssign'])
            ->name('bulk-assign');

        Route::post('/bulk-update-status', [LeadController::class, 'bulkUpdateStatus'])
            ->name('bulk-update-status');

        Route::post('/bulk-update-priority', [LeadController::class, 'bulkUpdatePriority'])
            ->name('bulk-update-priority');

        Route::delete('/bulk-delete', [LeadController::class, 'bulkDelete'])
            ->name('bulk-delete');

        Route::post('/{lead}/send-email', [LeadController::class, 'sendEmail'])
            ->whereNumber('lead')
            ->name('send-email');

        Route::post('/{lead}/mark-contacted', [LeadController::class, 'markContacted'])
            ->whereNumber('lead')
            ->name('mark-contacted');

        Route::get('/{lead}/edit', [LeadController::class, 'edit'])
            ->whereNumber('lead')
            ->name('edit');

        Route::put('/{lead}', [LeadController::class, 'update'])
            ->whereNumber('lead')
            ->name('update');

        Route::delete('/{lead}', [LeadController::class, 'destroy'])
            ->whereNumber('lead')
            ->name('destroy');


        Route::get('/{lead}', [LeadController::class, 'show'])
            ->whereNumber('lead')
            ->name('show');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/projects')
    ->name('admin.projects.')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index'])
            ->name('index');

        Route::get('/create', [ProjectController::class, 'create'])
            ->name('create');

        Route::post('/', [ProjectController::class, 'store'])
            ->name('store');

        Route::get('/{project}', [ProjectController::class, 'show'])
            ->whereNumber('project')
            ->name('show');

        Route::get('/{project}/edit', [ProjectController::class, 'edit'])
            ->whereNumber('project')
            ->name('edit');

        Route::put('/{project}', [ProjectController::class, 'update'])
            ->whereNumber('project')
            ->name('update');

        Route::delete('/{project}', [ProjectController::class, 'destroy'])
            ->whereNumber('project')
            ->name('destroy');

        Route::prefix('{project}/tasks')
            ->name('tasks.')
            ->whereNumber('project')
            ->group(function () {
                Route::get('/', [ProjectTaskController::class, 'index'])
                    ->name('index');

                Route::get('/create', [ProjectTaskController::class, 'create'])
                    ->name('create');

                Route::post('/', [ProjectTaskController::class, 'store'])
                    ->name('store');

                Route::get('/{task}', [ProjectTaskController::class, 'show'])
                    ->whereNumber('task')
                    ->name('show');

                Route::get('/{task}/edit', [ProjectTaskController::class, 'edit'])
                    ->whereNumber('task')
                    ->name('edit');

                Route::put('/{task}', [ProjectTaskController::class, 'update'])
                    ->whereNumber('task')
                    ->name('update');

                Route::delete('/{task}', [ProjectTaskController::class, 'destroy'])
                    ->whereNumber('task')
                    ->name('destroy');
            });
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/invoices')
    ->name('admin.invoices.')
    ->controller(InvoiceController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('index');

        Route::get('/create', 'create')
            ->name('create');

        Route::post('/', 'store')
            ->name('store');

        Route::get('/pending', 'pending')
            ->name('pending');

        Route::get('/paid', 'paid')
            ->name('paid');

        Route::get('/{invoice}/edit', 'edit')
            ->whereNumber('invoice')
            ->name('edit');

        Route::get('/{invoice}', 'show')
            ->whereNumber('invoice')
            ->name('show');

        Route::put('/{invoice}', 'update')
            ->whereNumber('invoice')
            ->name('update');

        Route::delete('/{invoice}', 'destroy')
            ->whereNumber('invoice')
            ->name('destroy');

        Route::patch('/{invoice}/mark-sent', 'markSent')
            ->whereNumber('invoice')
            ->name('mark-sent');

        Route::patch('/{invoice}/mark-paid', 'markPaid')
            ->whereNumber('invoice')
            ->name('mark-paid');

        Route::post('/{invoice}/send-email', 'sendEmail')
            ->whereNumber('invoice')
            ->name('send-email');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::prefix('service-categories')
            ->name('admin.service-categories.')
            ->controller(ServiceCategoryController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{serviceCategory}/edit', 'edit')->whereNumber('serviceCategory')->name('edit');
                Route::put('/{serviceCategory}', 'update')->whereNumber('serviceCategory')->name('update');
                Route::get('/{serviceCategory}', 'show')->whereNumber('serviceCategory')->name('show');
                Route::delete('/{serviceCategory}', 'destroy')->whereNumber('serviceCategory')->name('destroy');
            });

        Route::prefix('services')
            ->name('admin.services.')
            ->controller(ServiceController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{service}/edit', 'edit')->whereNumber('service')->name('edit');
                Route::put('/{service}', 'update')->whereNumber('service')->name('update');
                Route::get('/{service}', 'show')->whereNumber('service')->name('show');
                Route::delete('/{service}', 'destroy')->whereNumber('service')->name('destroy');
            });

        Route::prefix('pricing-plans')
            ->name('admin.pricing-plans.')
            ->controller(PricingPlanController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{pricing_plan}/edit', 'edit')->whereNumber('pricing_plan')->name('edit');
                Route::put('/{pricing_plan}', 'update')->whereNumber('pricing_plan')->name('update');
                Route::get('/{pricing_plan}', 'show')->whereNumber('pricing_plan')->name('show');
                Route::delete('/{pricing_plan}', 'destroy')->whereNumber('pricing_plan')->name('destroy');
            });

        Route::prefix('service-packages')
            ->name('admin.service-packages.')
            ->controller(ServicePackageController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::put('/{servicePackage}/items', 'syncItems')->whereNumber('servicePackage')->name('items.sync');
                Route::get('/{servicePackage}/edit', 'edit')->whereNumber('servicePackage')->name('edit');
                Route::put('/{servicePackage}', 'update')->whereNumber('servicePackage')->name('update');
                Route::get('/{servicePackage}', 'show')->whereNumber('servicePackage')->name('show');
                Route::delete('/{servicePackage}', 'destroy')->whereNumber('servicePackage')->name('destroy');
            });
    });

Route::middleware(['auth','role:admin'])->prefix('admin/blog')->name('admin.blog.')->controller(\App\Http\Controllers\Admin\BlogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::post('/images', 'uploadImage')->middleware('throttle:20,1')->name('images');
    Route::put('/publishing-settings', 'updatePublishingLimits')->name('publishing-settings');
    Route::post('/import/{slug}', 'import')->where('slug','[a-z0-9-]+')->name('import');
    Route::get('/{blog}/edit', 'edit')->whereNumber('blog')->name('edit');
    Route::get('/{blog}/preview', 'preview')->whereNumber('blog')->name('preview');
    Route::put('/{blog}', 'update')->whereNumber('blog')->name('update');
    Route::patch('/{blog}/archive', 'archive')->whereNumber('blog')->name('archive');
});

Route::prefix('visitor-analytics')
    ->name('visitor-analytics.')
    ->controller(\App\Http\Controllers\VisitorAnalyticsController::class)
    ->group(function () {
        Route::get('/bootstrap', 'bootstrap')->middleware('throttle:analytics-bootstrap')->name('bootstrap');
        Route::post('/consent', 'consent')->middleware('throttle:analytics-consent')->name('consent');
        Route::post('/event', 'event')->middleware('throttle:analytics-event')->name('event');
    });

Route::middleware(['auth', 'role:admin', 'throttle:analytics-admin'])
    ->prefix('admin/analytics')
    ->name('admin.analytics.')
    ->controller(\App\Http\Controllers\Admin\VisitorAnalyticsController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/summary', 'summary')->name('summary');
        Route::get('/live', 'live')->name('live');
        Route::get('/google', 'google')->middleware('throttle:analytics-google')->name('google');
        Route::get('/export', 'export')->name('export');
    });
