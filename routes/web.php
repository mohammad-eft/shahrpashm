<?php

use App\Http\Controllers\CartsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DiscuntCodeController;
use App\Http\Controllers\StaticUserController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\checkAccess;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\MainStoryController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\FavoriteProductController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\SearchController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\RolePermisionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ShippingRatesController;
use App\Models\permision;
use App\Models\role;
use App\Models\role_permision;
Route::get('/permisions',function(){
    $permisions=permision::all();
    $role=role::where('en_title','owner')->first();
    foreach ($permisions as $permision) {
        role_permision::updateOrCreate(['role_id' => $role->id,'permision_id' => $permision->id,],[]);
    }
});
Route::get('/', [SettingController::class, 'home'])->name('home');

Route::get('/login', [UserController::class, 'login'])->name('login')->middleware(AuthMiddleware::class);
Route::get('/signup', [UserController::class, "create"])->name('signup')->middleware(AuthMiddleware::class);
Route::post('/check', [UserController::class, "checkAuth"])->name('checkAuth');
Route::get('/logout', [UserController::class, "logout"])->name('logout');
Route::get('/setPassword/{user}', [UserController::class, 'setPassword'])->name('setPassword');
Route::post('/savePassword/{user}', [UserController::class, 'savePassword'])->name('savePassword');

Route::get('/checkout', [CartsController::class, 'checkout'])->name('checkout');
Route::group([
    'prefix'=>'discuntCode',
    'as'=>'discuntCode.',
    'controller'=>DiscuntCodeController::class,
    'middleware'=>[AuthMiddleware::class],
],function(){
    Route::get('/create','create')->name('create')->middleware(checkAccess::class . ':create_discuntCode');
    Route::post('/store','store')->name('store')->middleware(checkAccess::class . ':create_discuntCode');
    Route::get('/list','list')->name('list')->middleware(checkAccess::class . ':list_discuntCode');
    Route::get('/edit/{discuntCode}','edit')->name('edit')->middleware(checkAccess::class . ':edit_discuntCode');
    Route::post('/update/{discuntCode}','update')->name('update')->middleware(checkAccess::class . ':edit_discuntCode');
    Route::get('/delete/{discuntCode}','delete')->name('delete')->middleware(checkAccess::class . ':delete_discuntCode');
    Route::get('/add_discunt_to_products_form','add_discunt_to_products_form')->name('add_discunt_to_products_form')->middleware(checkAccess::class . ':create_thirdPrice');
    Route::post('/add_discunt_to_products_store','add_discunt_to_products_store')->name('add_discunt_to_products_store')->middleware(checkAccess::class . ':create_thirdPrice');
    Route::get('/add_discunt_to_products_list','add_discunt_to_products_list')->name('add_discunt_to_products_list')->middleware(checkAccess::class . ':list_thirdPrice');
    Route::get('/add_discunt_to_products_editForm/{product}','add_discunt_to_products_editForm')->name('add_discunt_to_products_editForm')->middleware(checkAccess::class . ':edit_thirdPrice');
    Route::post('/add_discunt_to_products_update','add_discunt_to_products_update')->name('add_discunt_to_products_update')->middleware(checkAccess::class . ':edit_thirdPrice');
    Route::post('/add_discunt_to_products_delete','add_discunt_to_products_delete')->name('add_discunt_to_products_delete')->middleware(checkAccess::class . ':delete_thirdPrice');
    Route::post('/checkCode','checkCode')->name('checkCode')->withoutMiddleware([AuthMiddleware::class]);
});
Route::group([
    'prefix' => 'users',
    'controller' => UserController::class,
    'as' => 'user.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::post("/store", "store")->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::post("/check", "check")->name('check')->withoutMiddleware([AuthMiddleware::class]);
    Route::get("/logout", "logout")->name('logout');
    Route::get("/", "index")->name('list');
    Route::get("/panel/{user}", "panel")->name('panel');
    Route::get('/profile/{user?}', 'profile')->name('profile');
    Route::get('/show/{user}', 'show')->name('show')->middleware(checkAccess::class . ':single_user');
    Route::get("/edit/{user}", "edit")->name('edit')->middleware(checkAccess::class . ':edit_user');
    Route::post("/update", "update")->name('update')->middleware(checkAccess::class . ':edit_user');
    Route::get("/delete/{user}", "delete")->name('delete')->middleware(checkAccess::class . ':delete_user');
    Route::get('/compelete', 'compelete_form')->name('compelete_form');
    Route::post('/save', 'save')->name('save');
    Route::get('/setting', 'setting')->name('setting');
    Route::post('/set', 'set')->name('set');
    route::post('/set_order', 'set_order')->name('set_order');
    Route::get('/create_user', 'create_user')->name('create_user')->middleware(checkAccess::class . ':create_user');
    Route::post('/store_user', 'store_user')->name('store_user')->middleware(checkAccess::class . ':create_user');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
});

// category routes
Route::group([
    'prefix' => 'category',
    'controller' => CategoryController::class,
    'as' => 'category.',
], function () {
    Route::get('/create', 'create')->name('create')->middleware(checkAccess::class . ':create_category');
    Route::post('/store', 'store')->name('store')->middleware(checkAccess::class . ':create_category');
    Route::get('/admin/list', 'adminIndex')->name('adminIndex')->middleware(checkAccess::class . ':list_category');
    Route::post('/admin/show', 'adminShow')->name('adminShow')->middleware(checkAccess::class . ':single_category');
    Route::post('/edit', 'edit')->name('edit')->middleware(checkAccess::class . ':edit_category');
    Route::post('/update', 'update')->name('update')->middleware(checkAccess::class . ':edit_category');
    Route::get('/delete/{id}', 'delete')->name('delete')->middleware(checkAccess::class . ':delete_category');
    Route::get('/list', 'index')->name('index');
    Route::get('/relatedProducts/{category}', 'relatedProducts')->missing(function () {
        return to_route('missing');

    })->name('relatedProducts');
    Route::get('/show' , 'show')->name('show');
    Route::delete('/bulk-delete', 'bulkDelete')->name('bulkDelete');

    // Route::get('/show/{category}', 'show')->withoutMiddleware(AdminMiddleware::class)->missing(function () {
    //     return to_route('missing');
    // })->name('show');
    // Route::post('/showSubCategories', 'showSubCats')->withoutMiddleware(AdminMiddleware::class)->name('showSubCats');
    // Route::post('/admin/deleteAll', 'deleteAll')->name('deleteAll');
});


// product routes
Route::group([
    'prefix' => 'product',
    'controller' => ProductController::class,
    'as' => 'product.',
    
], function () {
    Route::get('/create', 'create')->name('create')->middleware(checkAccess::class . ':create_product');
    Route::post('/store', 'store')->name('store')->middleware(checkAccess::class . ':create_product');
    Route::get('/admin/list', 'adminIndex')->name('adminIndex')->middleware(checkAccess::class . ':list_product');
    Route::post('/edit', 'edit')->name('edit')->middleware(checkAccess::class . ':edit_product');
    Route::post('/update', 'update')->name('update')->middleware(checkAccess::class . ':edit_product');
    Route::get('/delete/{id}', 'delete')->name('delete')->middleware(checkAccess::class . ':delete_product');
    Route::get('/show/{product}', 'show')->withoutMiddleware(AdminMiddleware::class)->missing(function () {
        return to_route('missing');
    })->name('show');
    Route::get('/list', 'index')->withoutMiddleware(AdminMiddleware::class)->name('index');
    Route::post('/filterRelatedProducts', 'filter')->withoutMiddleware(AdminMiddleware::class)->name('filter');
    Route::post('/search', 'search')->withoutMiddleware(AdminMiddleware::class)->name('search');
    Route::post('/searchResult', 'searchResult')->withoutMiddleware(AdminMiddleware::class)->name('searchResult');
    // Route::get('/admin/show/{product}', 'adminShow')->missing(function () {
    //     return to_route('missing');
    // })->name('adminShow');
    Route::post('/admin/deleteAll', 'deleteAll')->name('deleteAll');
});

Route::group([
    'prefix'=>'setting',
    'controller'=>SettingController::class,
    'middleware' => [AuthMiddleware::class],
    'as'=>'setting.'

], function(){
    Route::get('/headerSettings', 'headerSettings')->name('headerSettings')->middleware(checkAccess::class . ':setting');
    Route::post('/storeHeaderSetting', 'storeHeaderSetting')->name('storeHeaderSetting')->middleware(checkAccess::class . ':setting');
    Route::get('/bannerSettings', 'bannerSettings')->name('bannerSettings')->middleware(checkAccess::class . ':setting');
    Route::post('/storeBanners', 'storeBanners')->name('storeBanners')->middleware(checkAccess::class . ':setting');
    Route::get('/cardSettings', 'cardSettings')->name('cardSettings')->middleware(checkAccess::class . ':setting');
    Route::post('/cardStore', 'cardStore')->name('cardStore')->middleware(checkAccess::class . ':setting');
    Route::get('/serviceSettings', 'serviceSettings')->name('serviceSettings')->middleware(checkAccess::class . ':setting');
    Route::post('/serviceStore', 'serviceStore')->name('serviceStore')->middleware(checkAccess::class . ':setting');
    Route::get('/footerSettings', 'footerSettings')->name('footerSettings')->middleware(checkAccess::class . ':setting');
    Route::post('/footerStore', 'footerStore')->name('footerStore')->middleware(checkAccess::class . ':setting');
    Route::get('/packSetting', 'packSetting')->name('packSetting')->middleware(checkAccess::class . ':setting');
    Route::post('/storePackSetting', 'storePackSetting')->name('storePackSetting')->middleware(checkAccess::class . ':setting');
    Route::get('/shippingSetting', 'shippingSetting')->name('shippingSetting')->middleware(checkAccess::class . ':setting');
    Route::post('/storeInitialPrice', 'storeInitialPrice')->name('storeInitialPrice')->middleware(checkAccess::class . ':setting');
    Route::get('/login_singupPageSetting', 'login_singupPageSetting')->name('login_singupPageSetting')->middleware(checkAccess::class . ':setting');
    Route::post('/storeLogin_singupPageSetting', 'storeLogin_singupPageSetting')->name('storeLogin_singupPageSetting')->middleware(checkAccess::class . ':setting');
    Route::get('/contactUsSetting', 'contactUsSetting')->name('contactUsSetting')->middleware(checkAccess::class . ':setting');
    Route::post('/storeContactUsSetting', 'storeContactUsSetting')->name('storeContactUsSetting')->middleware(checkAccess::class . ':setting');
});

Route::group([
    'prefix'=>'search',
    'controller'=>SearchController::class,
    'as'=>'search.'
], function(){
    // Route::post('/', 'search')->name('search');
    Route::get('/', 'page')->name('page');
    Route::post('/getPaginatedFilters', 'getPaginatedFilters')->name('paginatedFilters');
});

Route::group([
    'prefix'=>'cart',
    'controller'=>CartsController::class,
    'as'=>'cart.'
], function(){
    Route::get('/', 'list')->name('list');
});

// aboutUs
Route::group([
    'prefix' => 'aboutUs',
    'controller' => AboutUsController::class,
    'as' => 'aboutUs.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::get('/create_edit', 'create_edit')->name('create_edit')->middleware(checkAccess::class . ':aboutUs');
    Route::post('/updateOrcreate', 'updateOrcreate')->name('updateOrcreate')->middleware(checkAccess::class . ':aboutUs');
    Route::get('/aboutUs', 'index')->name('list')->middleware(checkAccess::class . ':aboutUs');
    Route::get('/delete/{aboutUs}', 'delete')->name('delete')->middleware(checkAccess::class . ':aboutUs');
    Route::get('/clientList', 'clientList')->name('clientList')->withoutMiddleware([AuthMiddleware::class]);
});

///contactUs
Route::group([
    'prefix' => 'contactUs',
    'controller' => contactUsController::class,
    'as' => 'contactUs.',
    'middleware' => [AuthMiddleware::class]
], function () {
    Route::get('/create', 'create')->name('create')->withoutMiddleware([AuthMiddleware::class]);
    Route::post('/store', 'store')->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/myMessage', 'myMessage')->name('myMessage');
    Route::get('/contactUs', 'index')->name('list')->middleware(checkAccess::class . ':all_ticket_list');
    Route::get('/single/{contactUs}', 'single')->name('single');
    Route::get('/clientSingle/{contactUs}', 'clientSingle')->name('show');
    Route::get('/edit/{contactUs}', 'edit')->name('edit')->middleware(checkAccess::class . ':all_ticket_list');
    Route::post('/update', 'update')->name('update')->middleware(checkAccess::class . ':all_ticket_list');
    Route::get('/delete/{contactUs}', 'delete')->name('delete')->middleware(checkAccess::class . ':all_ticket_list');
    Route::post('/deleteAll', 'deleteAll')->name('deleteAll')->middleware(checkAccess::class . ':all_ticket_list');
});

Route::group([
    'prefix'=>'order',
    'controller'=>OrdersController::class,
    'middleware'=>AuthMiddleware::class,
    'as'=>'order.'
], function(){
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/index', 'index')->name('index')->middleware(checkAccess::class . ':list_order');
    Route::get('/userOrders', 'userOrders')->name('userOrders');
});

Route::group([
    'prefix'=>'pack',
    'controller'=>PackController::class,
    'middleware'=>[AuthMiddleware::class],
    'as'=>'pack.'
], function(){
    Route::get('/create', 'create')->name('create')->middleware(checkAccess::class . ':create_pack');
    Route::Post('/store', 'store')->name('store')->middleware(checkAccess::class . ':create_pack');
    Route::get('/edit/{pack}', 'edit')->name('edit')->middleware(checkAccess::class . ':edit_pack');
    Route::post('/update/{pack}', 'update')->name('update')->middleware(checkAccess::class . ':edit_pack');
    Route::get('/delete/{pack}', 'delete')->name('delete')->middleware(checkAccess::class . ':delete_pack');
    Route::get('/', 'index')->name('index')->middleware(checkAccess::class . ':list_pack');
    Route::get('/list', 'list')->name('list')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/single/{pack}', 'single')->name('single')->withoutMiddleware([AuthMiddleware::class]);
});



route::group([
    'prefix'=>'brand',
    'as'=>'brand.',
    'controller'=>BrandController::class,
    'middleware'=>[AuthMiddleware::class],
],function(){
    Route::get('/create','create')->name('create')->middleware(checkAccess::class . ':create_brand');
    Route::post('/store','store')->name('store')->middleware(checkAccess::class . ':create_brand');
    Route::get('/list','list')->name('list')->middleware(checkAccess::class . ':list_brand');
    Route::get('/single/{brand}','single')->name('single')->middleware(checkAccess::class . ':single_brand');
    Route::get('/edit/{brand}','edit')->name('edit')->middleware(checkAccess::class . ':edit_brand');
    Route::post('/update/{brand}','update')->name('update')->middleware(checkAccess::class . ':edit_brand');
    Route::get('/delete/{brand}','delete')->name('delete')->middleware(checkAccess::class . ':delete_brand');
});
Route::group([
    'prefix'=>'role',
    'as'=>'role.',
    'controller'=>RoleController::class,
    'middleware'=>[AuthMiddleware::class],
],function(){
    Route::get('/create','create')->name('create')->middleware(checkAccess::class . ':create_role');
    Route::post('/store','store')->name('store')->middleware(checkAccess::class . ':create_role');
    Route::get('/list','list')->name('list')->middleware(checkAccess::class . ':list_role');
    Route::post('/update','update')->name('update')->middleware(checkAccess::class . ':edit_role');
    Route::get('/delete/{role}','delete')->name('delete')->middleware(checkAccess::class . ':delete_role');
    Route::get('/getRole/{role}','getRole')->name('getRole')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/get/role/users/{role}','getUsers')->name('getUsers')->withoutMiddleware([AuthMiddleware::class]);
    Route::get('/get/role/permisions/{role}','getpermisions')->name('getpermisions')->withoutMiddleware([AuthMiddleware::class]);
});
route::group([
    'prefix'=>'staticUser',
    'as'=>'staticUser.',
    'controller'=>StaticUserController::class,
],function(){
    Route::get('/create','create')->name('create')->middleware(checkAccess::class . ':staticUser');
    Route::post('/store','store')->name('store')->middleware(checkAccess::class . ':staticUser');
    Route::get('/list','list')->name('list')->middleware(checkAccess::class . ':staticUser');
    Route::get('/edit/{staticUser}','edit')->name('edit')->middleware(checkAccess::class . ':staticUser');
    Route::post('/update/{staticUser}','update')->name('update')->middleware(checkAccess::class . ':staticUser');
    Route::get('/delete/{staticUser}','delete')->name('delete')->middleware(checkAccess::class . ':staticUser');
});
route::group([
    'prefix'=>'favoriteProduct',
    'as'=>'favoriteProduct.',
    'controller'=>FavoriteProductController::class,
],function(){
    Route::get('/add/{product}','add')->name('add');
    Route::get('/remove/{product}','remove')->name('remove');
    Route::get('/list','list')->name('list')->middleware([AuthMiddleware::class]);
});

Route::group([
    'prefix' => 'story',
    'as' => 'story.',
    'controller' => StoryController::class,
    'middleware'=>[AuthMiddleware::class],
] , function(){
    Route::get('/create' , 'create')->name('create')->middleware(checkAccess::class . ':create_story');
    Route::post('/store' , 'store')->name('store')->middleware(checkAccess::class . ':create_story');
    Route::get('/index' , 'index')->name('index')->middleware(checkAccess::class . ':list_story');
    Route::get('/edit/{story}' , 'edit')->name('edit')->middleware(checkAccess::class . ':edit_story');
    Route::post('/update' , 'update')->name('update')->middleware(checkAccess::class . ':edit_story');
    Route::get('/delete/{story}' , 'delete')->name('delete')->middleware(checkAccess::class . ':delete_story');
});
// ->middleware(checkAccess::class . ':story_media_create')
// ->middleware(checkAccess::class . ':story_media_list')
// ->middleware(checkAccess::class . ':story_media_create')
// ->middleware(checkAccess::class . ':story_media_delete')
// ->middleware(checkAccess::class . ':story_media_edit')
// ->middleware(checkAccess::class . ':story_media_edit')

Route::group([
    'prefix' => 'main_story',
    'as' => 'main_story.',
    'controller' => MainStoryController::class,
        'middleware'=>[AuthMiddleware::class],
    ] , function(){
        Route::get('/create' , 'create')->name('create')->middleware(checkAccess::class . ':create_story');
        Route::post('/store' , 'store')->name('store')->middleware(checkAccess::class . ':create_story');
        Route::get('/delete/{main_story}' , 'delete')->name('delete')->middleware(checkAccess::class . ':delete_story');
        Route::get('/index' , 'index')->name('index')->middleware(checkAccess::class . ':list_story');
        Route::get('/edit/{main_story}' , 'edit')->name('edit')->middleware(checkAccess::class . ':edit_story');
        Route::post('/update' , 'update')->name('update')->middleware(checkAccess::class . ':edit_story');
        Route::post('/add/story' , 'add_store')->name('add_store')->withoutMiddleware([AuthMiddleware::class]);
        Route::get('/story/content/{main_story}' , 'store_content')->name('store_content')->withoutMiddleware([AuthMiddleware::class]);
});
// ->middleware(checkAccess::class . ':story_create')
// ->middleware(checkAccess::class . ':story_create')
// ->middleware(checkAccess::class . ':story_delete')
// ->middleware(checkAccess::class . ':story_list')
// ->middleware(checkAccess::class . ':story_edit')
// ->middleware(checkAccess::class . ':story_edit')
// ->middleware(checkAccess::class . ':story_add_store')