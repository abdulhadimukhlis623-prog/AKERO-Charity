<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\DonorController;

use App\Http\Controllers\VillageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\DirectorMessageController;
use App\Http\Controllers\LeaderController;
use App\Http\Controllers\LeadershipGroupController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WhoWeAreController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\frontend\HeroSliderController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ReportController;

//////////////////...Start Our FrontEnd Work...///////////////
Route::get('/', [FrontendController::class,'index'])
    ->name('frontend.index');
//Start about FrontEnd Route

Route::get('/about', [FrontendController::class,'AboutUsPage'])->name('about.index');
//End about FrontEnd Route

//Start Leadership FrontEnd Route

Route::get('/leadership', [FrontendController::class, 'LeaderShips'])->name('leadership.index');
Route::get('/leadership/{leader}', [FrontendController::class, 'LeaderShipShow'])->name('leadership.show');

//End Leadership FrontEnd Route
//End director-message FrontEnd Route
Route::get('/Director-Message', [FrontendController::class, 'DirectorMessage'])
    ->name('director.message');
//End director-message FrontEnd Route


//Start Policy FrontEnd Route
 
Route::get('/policies', [FrontendController::class, 'Policyindex'])->name('policies.index');
Route::get('/policies/filter', [FrontendController::class, 'Policyfilter'])->name('policies.filter');
//End Policy FrontEnd Route

//Start categoryProjects FrontEnd Route

Route::get('/what-we-do/{slug}', 
    [FrontendController::class,'categoryProjects']
)->name('category.projects');

Route::get('/project/{slug}', 
    [FrontendController::class,'projectDetails']
)->name('project.details');

Route::get('/category/{slug}/search', 
    [FrontendController::class,'searchProjects']
)->name('category.search');


//End categoryProjects FrontEnd Route
//Start Donors FrontEnd Route
Route::get('/Donors', [FrontendController::class,'DonersIndex'])->name('donors.front');
//End Donors FrontEnd Route
//Start procurements FrontEnd Route
Route::get('/Procurements', [FrontendController::class,'PrcurmentsFrontEndIndex'])->name('procurements.front');
Route::get('/procurements/search', [FrontendController::class,'ProcurementSearch'])
        ->name('procurements.search');
//End procurements FrontEnd Route


//Start blog FrontEnd Route

Route::get('/blog', [FrontendController::class,'BlogFrontEndIndex'])->name('blog.index');
Route::get('/blog/{slug}', [FrontendController::class,'BlogFrontendShow'])->name('blog.show');

//End blog FrontEnd Route
//Start reports FrontEnd Route
 
Route::get('/reports',[FrontendController::class,'ReportIndex'])->name('reports.index');

Route::get('/reports/{id}',[FrontendController::class,'ReportShow'])->name('reports.show');

Route::get('/reports/download/{id}',[FrontendController::class,'ReportDownload'])->name('reports.download');
//End reports FrontEnd Route



Route::post('/logout', [FrontendController::class, 'logout'])->name('logout');

Route::get('/gallery', [FrontendController::class, 'FrontEndGallery'])->name('frontend.gallery');
Route::get('/contact-us', [ContactController::class, 'ContactIndex'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1') // 5 requests per minute
    ->name('contact.store');
//////////////////...End Our FrontEnd Work...///////////////


Route::middleware(['auth', 'verified'])->group(function () {
 //AdminDashboard All Route
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');
//End AdminDashboard All Route

//Start of Province Route

Route::resource('provinces', ProvinceController::class);
Route::post('provinces/status/{id}', [ProvinceController::class, 'changeStatus'])->name('provinces.status');
//Start of Province Route
//Start Category Route
Route::resource('categories', CategoryController::class);
Route::post('categories/status/{id}', [CategoryController::class,'changeStatus'])->name('categories.status');
//End Category Route

//Start District Route

Route::resource('districts', DistrictController::class);
Route::post('districts/status/{id}', [DistrictController::class, 'changeStatus']);
//Start Vellage Route
    Route::resource('villages', VillageController::class);
//End Vellage Route

Route::get('/get-districts/{province}', [VillageController::class, 'getDistricts'])
    ->name('get.districts');

Route::get('/test', function () {
    return 'Laravel is working';
});
//Start Staff All Route

Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('staff', StaffController::class);

    Route::get('get-districts/{province}', 
        [StaffController::class, 'getDistricts']
    )->name('get.districts');

});

//End Staff All Route

// routes/web.php

// routes/web.php

//Start Doner Route

Route::resource('donors', DonorController::class);
Route::post('/donors/status/{id}', [App\Http\Controllers\DonorController::class, 'changeStatus']);
Route::prefix('admin')->group(function () {
    Route::get('donation-settings', [DonorController::class, 'DonationSettingEdit'])
        ->name('donation.settings.edit');

    Route::put('donation-settings', [DonorController::class, 'DonationSettingUpdate'])
        ->name('donation.settings.update');
});
//End Doner Route

//Start of project Route
//Start of project Route
 Route::resource('projects', ProjectController::class);

//End of project Route
//Start of who-we-are Route
Route::get('who-we-are', [WhoWeAreController::class,'edit'])->name('who-we-are.edit');
Route::put('who-we-are', [WhoWeAreController::class,'update'])->name('who-we-are.update');;
//End of project who-we-are Route

//Start About-us all Route
Route::get('about-us',[AboutUsController::class,'edit'])->name('about-us.edit');
Route::put('about-us',[AboutUsController::class,'update'])->name('about-us.update');

Route::post('about-us/principle',[AboutUsController::class,'storePrinciple'])->name('principle.store');
Route::delete('about-us/principle/{id}',[AboutUsController::class,'deletePrinciple'])->name('principle.delete');

Route::post('about-us/achievement',[AboutUsController::class,'storeAchievement'])->name('achievement.store');
Route::delete('about-us/achievement/{id}',[AboutUsController::class,'deleteAchievement'])->name('achievement.delete');

Route::resource('leadership-groups', LeadershipGroupController::class);
Route::post('leadership-groups/status/{id}', [LeadershipGroupController::class,'changeStatus']);

// ✅ Resource Routes
Route::resource('leaders', LeaderController::class);

// ✅ Status Toggle (AJAX)
Route::post('/leaders/status/{id}', [LeaderController::class, 'changeStatus'])
     ->name('leaders.status');//End About us Route
//start Director message all route
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('director-message', [DirectorMessageController::class, 'edit'])
        ->name('director-message.edit');

    Route::post('director-message', [DirectorMessageController::class, 'update'])
        ->name('director-message.update');
});
//start Director message all route


//start policy message all route

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('policies', PolicyController::class);
});
//start policy message all route

//Sart Site Setting All Route
Route::prefix('admin')->group(function () {
    Route::get('/site-settings', [SiteSettingController::class, 'edit'])->name('site.settings.edit');
    Route::put('/site-settings', [SiteSettingController::class, 'update'])->name('site.settings.update');
});
//End sit Setting All Route
//Start ProcurmentController all Route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('procurements', ProcurementController::class);
});
//End ProcurmentController all Route
//Start BlogController all Route




Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('blogs', BlogController::class);
});

//End BlogController all Route
//Start ReportController all Route


Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('reports',ReportController::class);

    Route::get('reports/{report}/download',
        [ReportController::class, 'download']
    )->name('reports.download');
});

//End ReportController all Route
//Start HeroSlider all Route

Route::prefix('admin')->group(function(){

Route::resource('hero',HeroSliderController::class);

});
//End HeroSlider all Route
//Start GalleryController all Route

Route::prefix('admin')->group(function(){

    Route::resource('gallery', GalleryController::class);

    // AJAX route to get projects by category
    Route::get('get-projects/{category_id}', [GalleryController::class,'getProjects'])
        ->name('admin.get.projects');
});
//End GalleryController all Route

Route::prefix('admin')->group(function(){

    Route::get('/messages', [ContactController::class, 'index'])->name('admin.messages.index');

    Route::get('/messages/{id}', [ContactController::class, 'show'])->name('admin.messages.show');

    // ✅ DELETE ROUTE
    Route::delete('/messages/{id}', [ContactController::class, 'destroy'])
        ->name('admin.messages.destroy');

});

Route::post('/admin/messages/{id}/reply', [ContactController::class, 'reply'])
    ->name('admin.messages.reply');




Route::get('/admin/notifications', [ContactController::class, 'notifications']);
Route::post('/admin/messages/{id}/mark-read', [ContactController::class, 'markAsRead']);

});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
