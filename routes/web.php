<?php

use Illuminate\Support\Facades\Route;

Auth::routes(['login' => false, 'logout' => false]);

Route::prefix('admin')->middleware(['guest', 'cors', 'revalidate', 'nonce.csp', 'iawc.check', 'trusted.hosts'])->group(function () {
    Route::get('log_on', 'App\Http\Controllers\Auth\LoginController@login')->name('login');
	Route::post('post-login', 'App\Http\Controllers\Auth\LoginController@postLogin');

	Route::get('auth_otp', 'App\Http\Controllers\Auth\LoginController@otpView')->name('otp');
	Route::post('auth_otp', 'App\Http\Controllers\Auth\LoginController@otpValidate');
	Route::post('resend-otp', 'App\Http\Controllers\Auth\LoginController@resendOtp');

	Route::post('en_p', 'App\Http\Controllers\Auth\LoginController@enP');
	Route::get('/my-captcha','App\Http\Controllers\Auth\LoginController@myCaptcha');
    Route::post('/my-captcha','App\Http\Controllers\Auth\LoginController@myCaptchaPost');
    Route::get('/refresh_captcha','App\Http\Controllers\Auth\LoginController@refreshCaptcha');

	Route::get('/otp', 'App\Http\Controllers\Auth\LoginController@otp');
 	Route::post('/sendOtp','App\Http\Controllers\Auth\LoginController@sendOtp');
 	Route::post('/refreshOtp','App\Http\Controllers\Auth\LoginController@refreshOtp');
 	Route::post('otpValidate', 'App\Http\Controllers\Auth\LoginController@otpValidate');

});

Route::get('server-error', function () { return view('errors.server-error'); });

Route::group(['middleware' => ['cors', 'revalidate', 'block.urls', 'filter.xss', 'nonce.csp', 'iawc.check', 'trusted.hosts']], function () {
	Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
	Route::get('/lattest-news', [App\Http\Controllers\NewsController::class, 'list']);
	Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
	Route::get('areas-of-research', [App\Http\Controllers\HomeController::class, 'areaOfResearch'])->name('areas-of-research');
	Route::group(['prefix' => 'about'], function(){
		Route::get('/', [App\Http\Controllers\HomeController::class, 'about']);
		Route::get('team-a-web', [App\Http\Controllers\HomeController::class, 'teamAWeb'])->name('team-a-web');
		Route::get('india-a-web', [App\Http\Controllers\HomeController::class, 'indiaAWeb'])->name('india-a-web');
		Route::get('a-web-organisation', [App\Http\Controllers\HomeController::class, 'aWebOrganisation'])->name('a-web-organisation');
		Route::get('history', [App\Http\Controllers\HomeController::class, 'history'])->name('history');
		Route::get('iweb-history', [App\Http\Controllers\HomeController::class, 'iweb-history'])->name('iweb-history');
	});
	Route::group(['prefix' => 'events'], function(){
		Route::get('ievp2022', [App\Http\Controllers\EventController::class, 'ievp2022'])->name('ievp2022');
		Route::get('ievp2021', [App\Http\Controllers\EventController::class, 'ievp2021'])->name('ievp2021');
		Route::get('ievp2020', [App\Http\Controllers\EventController::class, 'ievp2020'])->name('ievp2020');
		Route::get('eep2021', [App\Http\Controllers\EventController::class, 'eep2021'])->name('eep2021');
		Route::get('eep2020', [App\Http\Controllers\EventController::class, 'eep2020'])->name('eep2020');

	});
	Route::get('resources/{s?}/{r?}/{e?}', [App\Http\Controllers\HomeController::class, 'resources']);
	Route::post('resources/load_more_data/{s?}/{r?}/{e?}', [App\Http\Controllers\HomeController::class, 'loadMoreResources']);
	Route::get('detail/{id}' , [App\Http\Controllers\HomeController::class, 'getResourceDetailPage']);
	Route::post('get-detail-downloads' , [App\Http\Controllers\HomeController::class, 'getDetailPageFiles']);
	Route::post('increase-downloads-count' , [App\Http\Controllers\HomeController::class, 'increaseDownloadsCount']);
	Route::get('contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');
	Route::get('files' , [App\Http\Controllers\HomeController::class, 'getDownloadsPage']);
	Route::get('events/{s?}', [App\Http\Controllers\EventController::class, 'getEventsPageFrontend'])->name('events');
	Route::get('gallery/{id}', [App\Http\Controllers\GalleryController::class, 'getGalleryPageFrontend']);
	Route::get('gallery', [App\Http\Controllers\GalleryController::class, 'getGalleryPageFrontendcategory'])->name('galleries');
	Route::get('gallery/single-gallery/{id}', [App\Http\Controllers\GalleryController::class, 'getsinglepagegallery']);
	Route::get('events/single-event/{id}', [App\Http\Controllers\EventController::class, 'getsinglepageevent']);
});

Route::group(['middleware' => ['auth', 'session.owner', 'cors', 'revalidate', 'nonce.csp', 'iawc.check', 'trusted.hosts']], function () {
    Route::post('logout', 'App\Http\Controllers\Auth\LoginController@logout');
	Route::group(['prefix' => 'admin'], function () {
		Route::get('dashboard', [App\Http\Controllers\HomeController::class, 'getDashboard'])->name('dashboard');
		//
		Route::group(['prefix' => 'resources'], function(){
			Route::get('add-resource' , ['uses' => 'App\Http\Controllers\ResourceController@getAddResource', 'as' => 'add-resource']);
			Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\ResourceController@getEditResource']);
			Route::post('post-resource' , ['uses' => 'App\Http\Controllers\ResourceController@postResource', 'as' => 'post-resource'])->middleware('atomic.lock');
			Route::post('update-resource/{id}' , ['uses' => 'App\Http\Controllers\ResourceController@updateResource']);
			Route::post('delete-resource-attachment', ['uses' => 'App\Http\Controllers\ResourceController@deleteResourceAttachment', 'as' => 'delete-resource-attachment']);
			Route::get('list/{s?}', ['uses' => 'App\Http\Controllers\ResourceController@index', 'as' => 'list']);
			Route::post('list/load_more_data', 'App\Http\Controllers\ResourceController@loadMoreData');
			Route::post('get-resource-sub-categories', ['uses' => 'App\Http\Controllers\ResourceController@getResourceTypeSubCategories', 'as' => 'get-resource-sub-categories']);
			Route::post('soft_delete_resource' , ['uses' => 'App\Http\Controllers\ResourceController@softDeleteResource']);
			Route::post('approve-resource' , ['uses' => 'App\Http\Controllers\ResourceController@approveResource']);
			Route::post('unpublish-resource' , ['uses' => 'App\Http\Controllers\ResourceController@backToUnpublishResource']);
			Route::post('feature-resource' , ['uses' => 'App\Http\Controllers\ResourceController@featureResource']);
			Route::post('unfeature-resource' , ['uses' => 'App\Http\Controllers\ResourceController@unFeatureResource']);
            Route::post('tmce-upload-image' , ['uses' => 'App\Http\Controllers\BannerImageController@tinyMceUploadImage']);
		});
		Route::group(['prefix' => 'news'], function(){
			Route::get('add-news', [App\Http\Controllers\NewsController::class, 'add'])->name('addnews');
			Route::post('post-news', [App\Http\Controllers\NewsController::class, 'postnewsdata'])->middleware('atomic.lock');
			Route::get('newslist', [App\Http\Controllers\NewsController::class, 'adminnewslist'])->name('newslist');
			Route::get('get-edit-news/{id}', [App\Http\Controllers\NewsController::class, 'getadminnewslistedit']);
			Route::post('post-edit-news/{id}', [App\Http\Controllers\NewsController::class, 'postadminnewslistedit']);
			Route::post('soft_delete_news', ['uses' => 'App\Http\Controllers\NewsController@softDeleteNews']);
		});
		Route::group(['prefix' => 'events'], function(){
			Route::get('add-event' , ['uses' => 'App\Http\Controllers\EventController@getAddEvent' , 'as' => 'add-event']);
			Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\EventController@getEditEvent']);
			Route::post('post-event' , ['uses' => 'App\Http\Controllers\EventController@postEvent' , 'as' => 'post-event'])->middleware('atomic.lock');
			Route::post('update-event/{id}' , ['uses' => 'App\Http\Controllers\EventController@updateEvent']);
			Route::post('edit/delete-event-attachment', ['uses' => 'App\Http\Controllers\EventController@deleteEventAttachment']);
			Route::get('list/{s?}' , ['uses' => 'App\Http\Controllers\EventController@index' , 'as' => 'list']);
			Route::post('soft_delete_event', ['uses' => 'App\Http\Controllers\EventController@softDeleteEvent']);
			Route::post('approve-event' , ['uses' => 'App\Http\Controllers\EventController@approveEvent']);
			Route::post('unpublish-event' , ['uses' => 'App\Http\Controllers\EventController@backToUnpublishEvent']);
            Route::post('tmce-upload-image' , ['uses' => 'App\Http\Controllers\BannerImageController@tinyMceUploadImage']);
			});
		Route::group(['prefix' => 'galleries'], function(){
			Route::get('add-gallery' , ['uses' => 'App\Http\Controllers\GalleryController@getAddGallery' , 'as' => 'add-gallery']);
			Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\GalleryController@getEditGallery']);
			Route::post('post-gallery' , ['uses' => 'App\Http\Controllers\GalleryController@postGallery' , 'as' => 'post-gallery'])->middleware('atomic.lock');
			Route::post('update-gallery/{id}' , ['uses' => 'App\Http\Controllers\GalleryController@updateGallery']);
			Route::post('edit/delete-gallery-attachment', ['uses' => 'App\Http\Controllers\GalleryController@deleteGalleryAttachment']);
			Route::get('list/{s?}' , ['uses' => 'App\Http\Controllers\GalleryController@index' , 'as' => 'list']);
			Route::post('soft_delete_gallery', ['uses' => 'App\Http\Controllers\GalleryController@softDeleteGallery']);
            Route::post('tmce-upload-image' , ['uses' => 'App\Http\Controllers\BannerImageController@tinyMceUploadImage']);

		});
        Route::group(['prefix' => 'banner_images'], function(){
			Route::get('add-banner' , ['uses' => 'App\Http\Controllers\BannerImageController@getAddBannerImage' , 'as' => 'add-banner']);
		Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\BannerImageController@getEditBannerImage', 'as' => 'edit-banner']);
			Route::post('post-banner' , ['uses' => 'App\Http\Controllers\BannerImageController@postBannerImage' , 'as' => 'post-banner']);
			Route::post('update-banner/{id}' , ['uses' => 'App\Http\Controllers\BannerImageController@updateBannerImage','as' => 'update-banner']);
			
			Route::get('list/{s?}' , ['uses' => 'App\Http\Controllers\BannerImageController@index' , 'as' => 'bannerlist']);



            Route::post('approve-banner' , ['uses' => 'App\Http\Controllers\BannerImageController@approveBanner']);
			Route::post('unpublish-banner' , ['uses' => 'App\Http\Controllers\BannerImageController@backToUnpublishBanner']);
            Route::post('tmce-upload-image' , ['uses' => 'App\Http\Controllers\BannerImageController@tinyMceUploadImage']);

		});
		Route::group(['prefix' => 'tags'], function(){
			Route::get('add-tag' , ['uses' => 'App\Http\Controllers\TagController@getAddTag' , 'as' => 'add-tag']);
			Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\TagController@getEditTag']);
			Route::post('post-tag' , ['uses' => 'App\Http\Controllers\TagController@postTag' , 'as' => 'post-tag'])->middleware('atomic.lock');
			Route::post('update-tag/{id}' , ['uses' => 'App\Http\Controllers\TagController@updateTag']);
			Route::get('list/{s?}' , ['uses' => 'App\Http\Controllers\TagController@index' , 'as' => 'list']);
			Route::post('soft_delete_tag', ['uses' => 'App\Http\Controllers\TagController@softDeleteTag']);
			Route::post('approve-tag' , ['uses' => 'App\Http\Controllers\TagController@approveTag']);
			Route::post('unpublish-tag' , ['uses' => 'App\Http\Controllers\TagController@backToUnpublishTag']);
		});
        Route::group(['prefix' => 'users'], function(){
			Route::get('add-user' , ['uses' => 'App\Http\Controllers\UserController@getAddUser' , 'as' => 'add-user']);
			Route::get('edit/{id}' , ['uses' => 'App\Http\Controllers\UserController@getEditUser']);
			Route::post('post-user' , ['uses' => 'App\Http\Controllers\UserController@postUser' , 'as' => 'post-user'])->middleware('atomic.lock');
			Route::post('update-user/{id}' , ['uses' => 'App\Http\Controllers\UserController@updateUser']);
			Route::get('list/{s?}' , ['uses' => 'App\Http\Controllers\UserController@index' , 'as' => 'list']);
			Route::post('soft_delete_user', ['uses' => 'App\Http\Controllers\UserController@softDeleteUser']);
			Route::post('approve-user' , ['uses' => 'App\Http\Controllers\UserController@approveUser']);
			Route::post('unpublish-user' , ['uses' => 'App\Http\Controllers\UserController@backToUnpublishUser']);

            Route::get('profile' , ['uses' => 'App\Http\Controllers\UserController@getProfile' , 'as' => 'profile']);
			Route::post('profile/update/{id}', ['uses' => 'App\Http\Controllers\UserController@profileUpdate']);
            Route::post('profile/en_p', ['uses' => 'App\Http\Controllers\UserController@enP']);
		});
    });
});
