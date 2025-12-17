<?php

use App\Http\Controllers\Admin\PageBuilder;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\MenuC;
use App\Http\Controllers\SubMenuController;
use App\Http\Controllers\Admin\SeoController;



// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout',[AuthController::class, 'logout'])->name('logout.get');


// Dashboards
// Route::middleware(['auth'])->get('/dashboard', function () {
//     return view('dashboard.index');
// })->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('admin.dashboard');

// routes/web.php

//frontend

// Route::get('/our-legacy', [FrontendController::class, 'ourLegacy'])->name('front.ourlegacy');
// Route::get('/our-core-values', [FrontendController::class, 'ourCoreValues'])->name('front.ourCoreValues');
// Route::get('/why-sapphire', [FrontendController::class, 'whySapphire'])->name('front.whySapphire');
// Route::get('/message-from-leaders', [FrontendController::class, 'leaderMessage'])->name('front.leaderMessage');
// Route::get('/awards-and-accolades', [FrontendController::class, 'awardsAccolades'])->name('front.awardsAccolades');
// Route::get('/curriculum-pedagogy', [FrontendController::class, 'curriculumPedagogy'])->name('front.curriculumPedagogy');

// Route::get('/learning-stages', [FrontendController::class, 'learningStages'])->name('front.learningStages');


Route::middleware(['auth', CheckRole::class])->group(function () {

    Route::get('/admin/schools',[UserManagementController::class,'school_list'])->name('school.list');
    Route::get('/admin/schools/create',[UserManagementController::class,'school_create'])->name('school.create');
    Route::post('/admin/schools/store',[UserManagementController::class,'school_store'])->name('school.store');
    Route::get('/admin/schools/check-slug',[UserManagementController::class,'checkSlug'])->name('school.check-slug');
    Route::get('/admin/schools/{school}/edit',[UserManagementController::class,'school_edit'])->name('school.edit');
    Route::put('/admin/schools/{school}',[UserManagementController::class,'school_update'])->name('school.update');
    Route::delete('/admin/schools/{school}',[UserManagementController::class,'school_delete'])->name('school.destroy');

    Route::get('/admin/users',[UserManagementController::class,'user_list'])->name('admin.user.list');
    Route::get('/admin/users/create', [UserManagementController::class, 'user_create'])->name('admin.user.create');
    Route::post('/admin/users', [UserManagementController::class, 'user_store'])->name('admin.user.store');
    Route::get('/admin/users/{user}/edit', [UserManagementController::class, 'user_edit'])->name('admin.user.edit');
    Route::put('/admin/users/{user}', [UserManagementController::class, 'user_update'])->name('admin.user.update');
    Route::delete('/admin/users/{user}', [UserManagementController::class, 'user_destroy'])->name('admin.user.destroy');

    Route::get('/admin/template/create',[PageBuilder::class,'template_create'])->name('admin.template.create');
    Route::post('admin/template',[PageBuilder::class,'template_store'])->name('admin.template.store');
    Route::get('/admin/template/list',[PageBuilder::class,'template_list'])->name('admin.template.list');
    Route::get('/admin/template/{template}/edit', [PageBuilder::class, 'template_edit'])->name('admin.template.edit');
    Route::put('/admin/template/{template}', [PageBuilder::class, 'template_update'])->name('admin.template.update');
    Route::delete('/admin/template/{template}', [PageBuilder::class, 'template_destroy'])->name('admin.template.destroy');


    Route::get('/admin/page/index',[PageBuilder::class,'page_index'])->name('admin.page.index');
    Route::get('/admin/page/create',[PageBuilder::class,'page_create'])->name('admin.page.create');
    Route::get('/admin/page/create/{template_slug}',[PageBuilder::class,'page_with_template'])->name('admin.page.with_template');
    Route::post('admin/page/store',[PageBuilder::class,'page_store'])->name('admin.page.store');
    Route::get('admin/page/{page}/edit', [PageBuilder::class, 'page_edit'])->name('admin.page.edit');
    Route::put('admin/page/{page}', [PageBuilder::class, 'page_update'])->name('admin.page.update');
    Route::delete('admin/page/{page}', [PageBuilder::class, 'page_destroy'])->name('admin.page.destroy');

    Route::get('admin/page-menu', [PageBuilder::class, 'page_menu'])->name('admin.page.menu');


    Route::resource('admin/contact-info', ContactInfoController::class, [
        'names' => [
            'index' => 'admin.contact-info.index',
            'create' => 'admin.contact-info.create',
            'store' => 'admin.contact-info.store',
            'show' => 'admin.contact-info.show',
            'edit' => 'admin.contact-info.edit',
            'update' => 'admin.contact-info.update',
            'destroy' => 'admin.contact-info.destroy',
        ]
    ]);

    Route::resource('admin/events', EventController::class, [
        'names' => [
            'index' => 'admin.events.index',
            'create' => 'admin.events.create',
            'store' => 'admin.events.store',
            'show' => 'admin.events.show',
            'edit' => 'admin.events.edit',
            'update' => 'admin.events.update',
            'destroy' => 'admin.events.destroy',
        ]
    ]);

    Route::resource('admin/stories', \App\Http\Controllers\StoryC::class, [
        'names' => [
            'index' => 'admin.stories.index',
            'create' => 'admin.stories.create',
            'store' => 'admin.stories.store',
            'show' => 'admin.stories.show',
            'edit' => 'admin.stories.edit',
            'update' => 'admin.stories.update',
            'destroy' => 'admin.stories.destroy',
        ]
    ]);

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::delete('/settings/social-media', [SettingController::class, 'removeSocialMedia'])->name('settings.remove-social-media');
    Route::delete('/settings/menu-item', [SettingController::class, 'removeMenuItem'])->name('settings.remove-menu-item');

    // Menu Management Routes
    Route::resource('admin/menu', MenuController::class);
    // Place specific school routes BEFORE the admin/menus resource to avoid being shadowed by {menu}
    Route::get('admin/menus/noida', [MenuC::class, 'index'])->name('admin.menus.noida');
    Route::get('admin/menus/crossings-republik', [MenuC::class, 'index1'])->name('admin.menus.crossings-republik');
    Route::get('admin/menus/anand-vihar-delhi', [MenuC::class, 'index2'])->name('admin.menus.anand-vihar-delhi');
    Route::resource('admin/menus', MenuC::class);
    Route::resource('admin/sub-menus', SubMenuController::class);

    // SEO Manager
    Route::get('admin/seo', [SeoController::class, 'index'])->name('admin.seo.index');
    Route::get('admin/seo/{school_slug}/{slug}/edit', [SeoController::class, 'edit'])->name('admin.seo.edit');
    Route::post('admin/seo/{school_slug}/{slug}', [SeoController::class, 'update'])->name('admin.seo.update');


    // Group Management Routes
    Route::get('admin/menu/group/{title}/edit', [MenuController::class, 'editGroup'])->name('admin.menu.group.edit');
    Route::put('admin/menu/group/{title}', [MenuController::class, 'updateGroup'])->name('admin.menu.group.update');
    Route::delete('admin/menu/group/{title}', [MenuController::class, 'deleteGroup'])->name('admin.menu.group.delete');

    Route::get('aa', function () {
        dd('test');
    });

});



// Frontend routes

// Home page route
Route::get('/', [FrontendController::class, 'landing'])->name('front.home');


Route::prefix('noida')->group(function () {
    Route::get('/', [FrontendController::class, 'home1'])->name('front.home1');
    Route::get('/faq', [FrontendController::class, 'faqList'])->name('faq.list');
});


Route::prefix('crossings-republik')->group(function () {
    Route::get('/', [FrontendController::class, 'home2'])->name('front.home2');
    Route::get('/faq', [FrontendController::class, 'faqList'])->name('faq.list');
});

Route::prefix('anand-vihar-delhi')->group(function () {
    Route::get('/', [FrontendController::class, 'home3'])->name('front.home3');
    Route::get('/faq', [FrontendController::class, 'faqList'])->name('faq.list');
});


// Global blog routes (common for all websites) - place BEFORE catch-all
// Route::get('/blogs', [FrontendController::class, 'blogList'])->name('blog.list');
// Route::get('/blog/{id}', [FrontendController::class, 'blogDetails'])->name('blog.details');

Route::get('{school_slug}/blogs', [FrontendController::class, 'blogList'])->name('blog.list');
Route::get('{school_slug}/blog/{slug}', [FrontendController::class, 'blogDetails'])
    ->name('blog.details');

// Optional global blog details route (without school prefix)
Route::get('/blog/{slug}', [FrontendController::class, 'blogDetails'])
    ->name('blog.details.global');

// You can keep a global FAQ too if needed
Route::get('/faq', [FrontendController::class, 'faqList'])->name('faq.list');

// Event/Blog details route (global)
Route::get('/event/{id}', [FrontendController::class, 'eventDetails'])->name('event.details');


// Catch-all route for CMS pages - MUST be before fallback
Route::get('/{school_slug}/{slug}', [FrontendController::class, 'cms_pages'])->name('front.cms_pages');


// Fallback route for 404 - MUST be the last defined route
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


// Route::middleware(['auth', 'role:super_admin'])->get('/super-admin/dashboard', fn() => view('dashboard.super'));
// Route::middleware(['auth', 'role:school_admin'])->get('/school-admin/dashboard', fn() => view('dashboard.school'));
// Route::middleware(['auth', 'role:editor'])->get('/team/dashboard', fn() => view('dashboard.team'));
