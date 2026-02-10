<?php

use App\Http\Controllers\API\AidCommentsController;
use App\Http\Controllers\API\AidsController;
use App\Http\Controllers\API\AlbumFilesController;
use App\Http\Controllers\API\AlbumsController;
use App\Http\Controllers\API\AuthenticationController;
use App\Http\Controllers\API\ConfigurationController;
use App\Http\Controllers\API\CouponCategoriesController;
use App\Http\Controllers\API\CouponsController;
use App\Http\Controllers\API\CoursesController;
use App\Http\Controllers\API\DeathCasesController;
use App\Http\Controllers\API\DonationsController;
use App\Http\Controllers\API\FamiliesController;
use App\Http\Controllers\API\FamilyMembersController;
use App\Http\Controllers\API\FamilyPositionsController;
use App\Http\Controllers\API\FamilyTreeController;
use App\Http\Controllers\API\LibrariesController;
use App\Http\Controllers\API\MemberRequestsController;
use App\Http\Controllers\API\MembersController;
use App\Http\Controllers\API\MessageCommentsController;
use App\Http\Controllers\API\MessagesController;
use App\Http\Controllers\API\FamilyTreeStatisticsApiController;
use App\Http\Controllers\API\NewbornsController;
use App\Http\Controllers\API\NewsCommentsController;
use App\Http\Controllers\API\NewsController;
use App\Http\Controllers\API\NotificationsController;
use App\Http\Controllers\API\ServiceBeneficiariesController;
use App\Http\Controllers\API\ServicesController;
use App\Http\Controllers\API\ServicesStatisticsController;
use App\Http\Controllers\API\Tree\BranchController;
use App\Http\Controllers\API\Tree\GenerationsController;
use App\Http\Controllers\API\Tree\TreeController;
use App\Http\Controllers\API\VolunteerJobsController;
use App\Http\Controllers\API\VolunteersController;
use Illuminate\Support\Facades\Route;

Route::prefix('v2')->group(function () {
    // Authentication Routes.
    Route::controller(AuthenticationController::class)->group(function () {
        Route::post('login', 'login');
        Route::post('register', 'register');
        Route::post('logout', 'logout')->middleware('auth:api');
        Route::post('refresh', 'refresh')->middleware('auth:api');
    });

    // Members Routes.
    Route::prefix('members')->controller(MembersController::class)->group(function () {
        Route::get('authenticated', 'getAuthenticatedUser')
            ->middleware('auth:api');
        Route::post('authenticated', 'update')
            ->middleware('auth:api');
        Route::post('reset-password', 'resetPassword');
        Route::post('otp/send', 'sendOTP');
        Route::post('otp/verify', 'verifyOTP');

        Route::middleware('auth:api')->group(function () {
            // Extra-Info APIs
            Route::post('update-social-media-accounts', 'updateSocialMediaAccounts');
            Route::post('update-bio', 'updateBio');
            Route::post('toggle-hide-phone', 'toggleHidePhone');
            Route::post('change-password', 'changePassword');
            Route::post('update-notification-alarms', 'updateNotificationAlarms');
            Route::delete('delete', 'destroy');

            // Courses Route.
            Route::resource('courses', CoursesController::class)->only(['index', 'store', 'destroy']);
        });
    });

    // Other Routes.
    Route::middleware('auth:api')->group(callback: function () {
        Route::get('family-statistics', [\App\Http\Controllers\API\MockApiController::class, 'familyStatistics']);
        Route::get('lineage-marriage', [\App\Http\Controllers\API\MockApiController::class, 'lineageAndMarriage']);
        Route::get('cities-population', [\App\Http\Controllers\API\MockApiController::class, 'citiesAndPopulation']);

        // notifications Route.
        Route::prefix('notifications')->controller(NotificationsController::class)->group(function () {
            Route::get('/', 'index');
            Route::post('{notification}/mark-as-read', "markAsRead");
        });

        // Settings Route.
        Route::get('settings', [ConfigurationController::class, 'index'])->withoutMiddleware('auth:api');

        // Contact Us Route.
        Route::post('contact-us', [ConfigurationController::class, 'contact'])->withoutMiddleware('auth:api');

        // Messages Routes.
        Route::resource('messages', MessagesController::class)->only(['index', 'show']);
        Route::resource('messages.comments', MessageCommentsController::class)->only(['store']);

        // News Routes.
        Route::resource('news', NewsController::class)->only(['index', 'store', 'show'])->withoutMiddleware(['auth:api']);
        Route::resource('news.comments', NewsCommentsController::class)->only(['store', 'destroy']);

        // Libraries Route.
        Route::resource('libraries', LibrariesController::class)->only('index');

        // Albums Route.
        Route::post("albums/{album}/comments/add", [AlbumsController::class, "addComment"]);
        Route::resource('libraries.albums', AlbumsController::class)->only(['index', 'show']);

        // Files Route.
        Route::resource('albums.files', AlbumFilesController::class)->only('index');

        // Volunteer jobs' Routes.
        Route::resource('volunteer-jobs', VolunteerJobsController::class)->only(['index', 'show']);
        Route::resource('volunteer-jobs.volunteers', VolunteersController::class)->only(['store']);

        // Aids' Routes.
        Route::resource('aids', AidsController::class)->only(['index', 'show', "store"]);
        Route::post("aids/{aid}/delete", [AidsController::class, "destroy"]);
        Route::resource('aids.comments', AidCommentsController::class)->only(['store']);

        // Donation Types' Routes.
        Route::get('donation-types', [\App\Http\Controllers\API\DonationTypesController::class, 'index']);

        // Bank Accounts' Routes.
        Route::get('bank-accounts', [\App\Http\Controllers\API\BankAccountsController::class, 'index']);

        // Donations' Routes.
        Route::prefix('donations')->controller(DonationsController::class)->group(function () {
            Route::get('/', 'index');
            Route::get('{id}', 'show');
            Route::post('/', 'store');
        });

        // Product Types' Routes.
        Route::get('product-types', [\App\Http\Controllers\API\ProductTypesController::class, 'index']);

        // Products' Routes.
        Route::prefix('products')->controller(\App\Http\Controllers\API\ProductsController::class)->group(function () {
            Route::get('/', 'index');
            Route::get('{id}', 'show');
            Route::post('/', 'store');
            Route::post('{id}', 'update');
        });

        // Orders' Routes.
        Route::prefix('orders')->controller(\App\Http\Controllers\API\OrdersController::class)->group(function () {
            Route::get('/', 'index');
            Route::get('{id}', 'show');
            Route::post('/', 'store');
        });

        // Family Positions Route.
        Route::resource('family-positions', FamilyPositionsController::class)->only(['index', 'show']);

        // Family Members Route.
        Route::resource('family-members', FamilyMembersController::class)
            ->only(['index', 'show'])
            ->withoutMiddleware('auth:api');

        // Family Tree Route.
        Route::get('family-tree', [FamilyTreeController::class, 'index']);

        // Services' Routes.
        Route::get("services/statistics", [ServicesStatisticsController::class, "index"]);
        Route::prefix("services/{type}")->group(function () {
            Route::get("/", [ServicesController::class, "index"]);
            Route::post("/store", [ServicesController::class, "store"]);
            Route::prefix("{service}")->group(function () {
                Route::get("show", [ServicesController::class, "show"]);
                Route::post("update", [ServicesController::class, "update"]);
                Route::post("delete", [ServicesController::class, "destroy"]);
            });
        });
        Route::resource('services.beneficiaries', ServiceBeneficiariesController::class)->only('store');

        // Coupons' Routes
        Route::resource('coupons', CouponsController::class)->only(['index', 'show']);
        Route::resource('coupon-categories', CouponCategoriesController::class)->only(['index']);

        // Newborns Route.
        Route::resource('newborns', NewbornsController::class)->only(['index', 'store']);

        // DeathCases Route.
        Route::resource('death-cases', DeathCasesController::class)->only(['index', 'store']);

        // Family routes
        Route::group(["prefix" => "family"], function () {
            Route::apiResource("requests", MemberRequestsController::class)->only("index", "show");
            Route::get("wives", [FamiliesController::class, "listWives"]);
            Route::prefix('wives')->group(function () {
                Route::post("add", [FamiliesController::class, "addWife"]);
                Route::post("{wife}/update", [FamiliesController::class, "updateWife"]);
                Route::post("{wife}/delete", [FamiliesController::class, "deleteWife"]);
            });
            Route::prefix('children')->group(function () {
                Route::post("add", [FamiliesController::class, "addChild"]);
                Route::post("{child}/update", [FamiliesController::class, "updateChild"]);
                Route::post("{child}/delete", [FamiliesController::class, "deleteChild"]);
            });
        });
    });

    //Route::get('profile', [TreeController::class, "profile"]);
    //Tree routes
    Route::group(["prefix" => "tree"], function () {
        Route::get("/", [TreeController::class, "index"]);
        Route::get("/search", [TreeController::class, "search"]);
        Route::get("/branches", [BranchController::class, "index"]);
        // Generations Route.
        Route::get('generations', [GenerationsController::class, 'index']);
    });
    Route::post("/downloadPdf", [TreeController::class, "DownloadPDF"]);
    Route::post("/ImageToPdf", [TreeController::class, "upload"]);
    Route::post("/UrlToPdf", [TreeController::class, "GetWithUrl"]);
});
