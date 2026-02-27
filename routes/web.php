 <?php

    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\Admin\AdminMainController;
    use App\Http\Controllers\Admin\CategoryController;
    use App\Http\Controllers\Admin\SubCategoryController;
    use App\Http\Controllers\Admin\ProductController;
    use App\Http\Controllers\Admin\ProductAttributeController;
    use App\Http\Controllers\Admin\ProductDiscountController;


    use App\Http\Controllers\Seller\SellerMainController;
    use App\Http\Controllers\Seller\SellerProductController;
    use App\Http\Controllers\Seller\SellerStoreController;


    use App\Http\Controllers\Customer\CustomerMainController;
    use App\Http\Controllers\HomePageController;
    use App\Http\Controllers\MasterCategoryController;
    use App\Http\Controllers\MasterSubCategoryController;
    use App\Livewire\CartComponent;
    use App\Livewire\HomepageComponent;
    use Illuminate\Support\Facades\Route;



    // Home Page Route
    Route::get('/', HomepageComponent::class)->name('home');


    Route::get('/cart', CartComponent::class)->name('product.cart');



    // Admin Routes
    Route::middleware(['auth', 'verified', 'rolemanager:admin'])->group(function () {
        Route::prefix('admin')->group(function () {
            Route::controller(AdminMainController::class)->group(function () {
                Route::get('/dashboard', 'index')->name('admin');
                Route::get('/settings', 'settings')->name('admin.settings');
                Route::get('/manage/users', 'manage_user')->name('admin.manage.user');
                Route::get('/manage/stores', 'manage_stores')->name('admin.manage.store');
                Route::get('/cart/history', 'cart_history')->name('admin.cart.history');
                Route::get('/order/history', 'order_history')->name('admin.order.history');
            });

            Route::controller(CategoryController::class)->group(function () {
                Route::get('/category/create', 'index')->name('category.create');
                Route::get('/category/manage', 'manage')->name('category.manage');
            });

            Route::controller(SubCategoryController::class)->group(function () {
                Route::get('/subcategory/create', 'index')->name('subcategory.create');
                Route::get('/subcategory/manage', 'manage')->name('subcategory.manage');
            });

            Route::controller(ProductController::class)->group(function () {
                Route::get('/product/manage', 'index')->name('product.manage');
                Route::get('/product/review/manage', 'manage_review')->name('product.review.manage');
            });

            Route::controller(ProductAttributeController::class)->group(function () {
                Route::get('/product_attribute/create', 'index')->name('productAttribute.create');
                Route::get('/product_attribute/manage', 'manage')->name('productAttribute.manage');
                Route::post('/default_attribute/create', 'createAttribute')->name('defaultAttribute.create');

                Route::get('/default_attribute/{id}', 'showAttribute')->name('show.attribute');
                Route::put('/default_attribute/update/{id}', 'updateAttribute')->name('update.attribute');
                Route::delete('/default_attribute/delete/{id}', 'deleteAttribute')->name('delete.attribute');
            });

            Route::controller(ProductDiscountController::class)->group(function () {
                Route::get('/discount/create', 'index')->name('discount.create');
                Route::get('/discount/manage', 'manage')->name('discount.manage');
            });


            Route::controller(MasterCategoryController::class)->group(function () {
                Route::post('/store/category', 'storeCat')->name('store.cat');
                Route::get('/category/{id}', 'showCat')->name('show.cat');
                Route::put('/category/update/{id}', 'updateCat')->name('update.cat');
                Route::delete('/category/delete/{id}', 'deleteCat')->name('delete.cat');
            });

            Route::controller(MasterSubCategoryController::class)->group(function () {
                Route::post('/store/subcategory', 'storeSubCat')->name('store.subcat');

                Route::get('/subcategory/{id}', 'showSubCat')->name('show.subcat');
                Route::put('/subcategory/update/{id}', 'updateSubCat')->name('update.subcat');
                Route::delete('/subcategory/delete/{id}', 'deleteSubCat')->name('delete.subcat');
            });
        });
    });





    // Seller Routes
    Route::middleware(['auth', 'verified', 'rolemanager:vendor'])->group(function () {
        Route::prefix('vendor')->group(function () {
            Route::controller(SellerMainController::class)->group(function () {
                Route::get('/dashboard', 'index')->name('vendor');
                Route::get('/order/history', 'order_history')->name('vendor.order.history');
            });

            Route::controller(SellerStoreController::class)->group(function () {
                Route::get('/store/create', 'index')->name('vendor.store');
                Route::get('/store/manage', 'manage')->name('vendor.store.manage');
                Route::post('/store/publish', 'store')->name('create.store');

                Route::get('/store/{id}', 'showStore')->name('show.store');
                Route::put('/store/update/{id}', 'updateStore')->name('update.store');
                Route::delete('/store/delete/{id}', 'deleteStore')->name('delete.store');
            });

            Route::controller(SellerProductController::class)->group(function () {
                Route::get('/product/create', 'index')->name('vendor.product');
                Route::post('/product/store', 'storeProduct')->name('vendor.product.store');

                Route::get('/product/manage', 'manage')->name('vendor.product.manage');

                Route::get('/product/{id}', 'showProduct')->name('show.product');
                Route::put('/product/update/{id}', 'updateProduct')->name('update.product');
                Route::delete('/product/delete/{id}', 'deleteProduct')->name('delete.product');
            });
        });
    });




    // Customer Routes
    Route::middleware(['auth', 'verified', 'rolemanager:customer'])->group(function () {
        Route::prefix('user')->group(function () {
            Route::controller(CustomerMainController::class)->group(function () {
                Route::get('/dashboard', 'index')->name('dashboard');
                Route::get('/order/history', 'history')->name('customer.history');
                Route::get('/settings/payment', 'payment')->name('customer.payment');
                Route::get('/affiliate', 'affiliate')->name('customer.affiliate');
            });
            Route::controller(CustomerMainController::class)->group(function () {
                Route::get('/customer/profile', 'profile')->name('customer.profile');
            });
        });
    });



    Route::get('/manager/dashboard', function () {
        return view('Manager');
    })->middleware(['auth', 'verified', 'rolemanager:mamager'])->name('Manager');

    Route::get('/editor/dashboard', function () {
        return view('Editor');
    })->middleware(['auth', 'verified', 'rolemanager:editor'])->name('editor');


    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    require __DIR__ . '/auth.php';
