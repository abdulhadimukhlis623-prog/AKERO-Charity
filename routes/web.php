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
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\Admin\SmtpSettingController;

// Admin routes
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    // Job management - Explicit routes
    Route::get('admin/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'show'])->name('admin.jobs.show');
    Route::get('/jobs', [App\Http\Controllers\Admin\JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [App\Http\Controllers\Admin\JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [App\Http\Controllers\Admin\JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'show'])->name('jobs.show');
    Route::get('/jobs/{job}/edit', [App\Http\Controllers\Admin\JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [App\Http\Controllers\Admin\JobController::class, 'destroy'])->name('jobs.destroy');
    Route::patch('/admin/jobs/{job}/toggle-status', [App\Http\Controllers\Admin\JobController::class, 'TogglseStatus'])
    ->name('admin.jobs.toggle-status');
    // Helper route for districts
    Route::get('/districts/{province}', [App\Http\Controllers\Admin\JobController::class, 'getDistricts'])->name('districts.get');
    
    // Application management
    Route::get('/applications', [App\Http\Controllers\Admin\JobApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [App\Http\Controllers\Admin\JobApplicationController::class, 'show'])->name('applications.show');
    Route::put('/applications/{application}/status', [App\Http\Controllers\Admin\JobApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::get('/applications/{application}/download', [App\Http\Controllers\Admin\JobApplicationController::class, 'downloadResume'])->name('applications.download');
});

// Frontend routes
Route::get('work-with-us', [App\Http\Controllers\Frontend\JobController::class, 'index'])->name('jobs.index');
Route::get('work-with-us/{slug}', [App\Http\Controllers\Frontend\JobController::class, 'show'])->name('jobs.show');
Route::get('work-with-us/{slug}/apply', [App\Http\Controllers\Frontend\JobController::class, 'apply'])->name('jobs.apply');
Route::post('work-with-us/{slug}/apply', [App\Http\Controllers\Frontend\JobController::class, 'storeApplication'])->name('jobs.application.store');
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
Route::get('/contact', [ContactController::class, 'ContactIndex'])->name('contact.page');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/donation', [FrontendController::class, 'Donationindex'])->name('donation.index');


Route::get('/procurement', [App\Http\Controllers\Frontend\ProcurementController::class, 'index'])->name('frontend.procurement.index');
Route::get('/procurement/{procurement}', [App\Http\Controllers\Frontend\ProcurementController::class, 'show'])->name('frontend.procurement.show');
Route::post('/procurement/{procurement}/proposal', [App\Http\Controllers\Frontend\ProcurementController::class, 'submitProposal'])->name('frontend.procurement.submit');

//////////////////...End Our FrontEnd Work...///////////////

Route::middleware(['auth', 'verified'])->group(function () {

Route::prefix('admin')->group(function () {
    Route::get('/procurement', [App\Http\Controllers\Admin\ProcurementController::class, 'index'])->name('admin.procurement.index');
    Route::get('/procurement/create', [App\Http\Controllers\Admin\ProcurementController::class, 'create'])->name('admin.procurement.create');
    Route::post('/procurement', [App\Http\Controllers\Admin\ProcurementController::class, 'store'])->name('admin.procurement.store');
    Route::get('/procurement/{procurement}/edit', [App\Http\Controllers\Admin\ProcurementController::class, 'edit'])->name('admin.procurement.edit');
    Route::put('/procurement/{procurement}', [App\Http\Controllers\Admin\ProcurementController::class, 'update'])->name('admin.procurement.update');
    Route::get('/procurement/{procurement}/proposals', [App\Http\Controllers\Admin\ProcurementController::class, 'proposals'])->name('admin.procurement.proposals');
    Route::post('/procurement/proposal/{proposal}/status', [App\Http\Controllers\Admin\ProcurementController::class, 'updateProposalStatus'])->name('admin.procurement.proposal.status');
    Route::post('/procurement/{procurement}/purchased', [App\Http\Controllers\Admin\ProcurementController::class, 'markAsPurchased'])->name('admin.procurement.purchased');
    Route::delete('/procurement/{procurement}', [App\Http\Controllers\Admin\ProcurementController::class, 'destroy'])->name('admin.procurement.destroy');
});

 //AdminDashboard All Route
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');
//End AdminDashboard All Route


// routes/web.php - Add these routes inside your admin middleware group


Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/image', [ProfileController::class, 'removeImage'])->name('profile.remove-image');
      Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('change-password.form');
    Route::put('/change-password', [ProfileController::class, 'updatePassword'])->name('change-password.update');
});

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



Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Staff routes
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}', [StaffController::class, 'show'])->name('staff.show');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::get('/get-districts/{provinceId}', [StaffController::class, 'getDistricts'])->name('get.districts');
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
// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/who-we-are/edit', [WhoWeAreController::class, 'edit'])->name('who-we-are.edit');
    Route::put('/who-we-are/update', [WhoWeAreController::class, 'update'])->name('who-we-are.update');
});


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


// routes/web.php - Add this route at the top for AJAX handling
Route::resource('leaders', LeaderController::class);
Route::post('/leaders/status/{id}', [LeaderController::class, 'changeStatus'])->name('leaders.status');

     //End About us Route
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

//End ProcurmentController all Route
//Start BlogController all Route




Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('blogs', BlogController::class);
});

//End BlogController all Route
//Start ReportController all Route


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('reports/{id}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('reports/{id}', [ReportController::class, 'update'])->name('reports.update');
    Route::get('reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::delete('reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('reports/{id}/download', [ReportController::class, 'download'])->name('reports.download');
});

//End ReportController all Route
//Start HeroSlider all Route

Route::prefix('admin')->group(function(){

Route::resource('hero',HeroSliderController::class);
    Route::patch('hero/{id}/toggle-status', [HeroSliderController::class, 'toggleStatus'])->name('hero.toggle-status');

});
//End HeroSlider all Route
//Start GalleryController all Route

Route::prefix('admin')->group(function(){
    Route::resource('gallery', GalleryController::class);
    
    // AJAX routes for gallery
    Route::get('get-projects/{category_id}', [GalleryController::class, 'getProjects'])->name('admin.get.projects');
    Route::get('gallery-data/{id}', [GalleryController::class, 'getGalleryData']);
    Route::post('gallery-store', [GalleryController::class, 'ajaxStore']);
    Route::put('gallery-update/{id}', [GalleryController::class, 'ajaxUpdate']);
    Route::delete('gallery-delete/{id}', [GalleryController::class, 'ajaxDelete']);
    Route::delete('gallery-remove-image/{galleryId}/{imageIndex}', [GalleryController::class, 'removeImage']);
});
// Admin Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/messages', [ContactController::class, 'index'])->name('messages.index');
    Route::get('/messages/export', [ContactController::class, 'export'])->name('messages.export');
    Route::get('/messages/{id}', [ContactController::class, 'show'])->name('messages.show');
    Route::post('/messages/{id}/reply', [ContactController::class, 'reply'])->name('messages.reply');
    Route::post('/messages/{id}/quick-reply', [ContactController::class, 'quickReply'])->name('messages.quick-reply');
    Route::delete('/messages/{id}', [ContactController::class, 'destroy'])->name('messages.destroy');
    Route::post('/messages/bulk-delete', [ContactController::class, 'bulkDelete'])->name('messages.bulk-delete');
    Route::get('/notifications', [ContactController::class, 'notifications'])->name('notifications');
    Route::post('/messages/{id}/mark-read', [ContactController::class, 'markAsRead'])->name('messages.mark-read');
});



Route::prefix('admin')->name('admin.')->group(function () {

    // Beneficiary routes
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
    Route::get('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->name('beneficiaries.show');
    Route::get('/beneficiaries/{beneficiary}/edit', [BeneficiaryController::class, 'edit'])->name('beneficiaries.edit');
    Route::put('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update'])->name('beneficiaries.update');
    Route::delete('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'destroy'])->name('beneficiaries.destroy');
    
    // AJAX routes
    Route::get('/beneficiaries/get-districts/{provinceId}', [BeneficiaryController::class, 'getDistricts']);
    Route::get('/beneficiaries/get-villages/{districtId}', [BeneficiaryController::class, 'getVillages']);


    // routes/web.php - Find your existing admin group that contains the staff route
Route::prefix('admin')->middleware(['auth'])->group(function () {

    // ADD SMTP ROUTES HERE - inside the same group
    Route::get('/smtp-settings', [SmtpSettingController::class, 'index'])->name('admin.smtp-settings');
    Route::put('/smtp-settings', [SmtpSettingController::class, 'update'])->name('admin.smtp-settings.update');
    Route::post('/smtp-settings/test', [SmtpSettingController::class, 'test'])->name('admin.smtp-settings.test');
});


});


// Add these routes for AJAX searching
Route::get('/admin/search-beneficiaries', [App\Http\Controllers\ProjectController::class, 'searchBeneficiaries'])->name('admin.search.beneficiaries');
Route::get('/admin/search-staff', [App\Http\Controllers\ProjectController::class, 'searchStaff'])->name('admin.search.staff');
Route::patch('/admin/hero/{id}/toggle-status', [HeroSliderController::class, 'toggleStatus'])->name('hero.toggle-status');
});

require __DIR__.'/auth.php';