<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Front routes
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post'); 
Route::get('register', [AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [AuthController::class, 'postRegistration'])->name('register.post'); 
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/',[WebsiteController::class,'index']);
Route::get('category',[WebsiteController::class,'category'])->name('category');
Route::get('contact',[WebsiteController::class,'contact'])->name('contact');
Route::post('contact',[WebsiteController::class,'contactSubmit'])->name('contactSubmit');
Route::get('blogDetail/{id}/{slug}',[WebsiteController::class,'blogDetail'])->name('blogDetail');
Route::post('/blogs/{blogId}/comments', [WebsiteController::class, 'storeComment'])->name('comment.store');
Route::post('/blogs/{blogId}/replies/{commentId}', [WebsiteController::class, 'storeReply'])->name('replies.store');
Route::post('/blogs/{blog}/like', [WebsiteController::class, 'like'])->name('blogs.like');
Route::get('/blogs/category/{category_id}', [WebsiteController::class, 'blogsByCategory'])->name('blogsByCategory');
Route::get('blog',[WebsiteController::class,'blog'])->name('blog');
Route::get('popCategories',[WebsiteController::class,'popCategories']);
Route::get('/admin/delete-like/{like}', [WebsiteController::class, 'deleteLike'])->name('admin.likes.delete');
Route::post('/blogs/update-status', [BlogController::class,'updateStatus'])->name('blogs.update-status');
Route::post('/blogs/update-popularity', [BlogController::class,'updatePopularity'])->name('blogs.update-popularity');
Route::post('/categories/update-status', [CategoryController::class,'updateStatus'])->name('categories.update-status');
Route::post('/categories/update-popularity', [CategoryController::class,'updatePopularity'])->name('categories.update-popularity');
// Dashboard Routes
Route::get('dashboard',[AdminController::class,'dashboard']);
Route::get('user-profile',[AdminController::class,'userProfile']);
Route::post('/admin/update-registration/{userId}', [AdminController::class, 'updateRegistration'])->name('admin.update.registration');
Route::resource('categories', CategoryController::class);
Route::resource('blogs', BlogController::class);
Route::delete('/blogs/{blogId}/media/{mediaId}/delete', [BlogController::class, 'deleteMedia'])
    ->name('blogs.media.delete');
Route::get('/blogs/media/{mediaType}',[WebsiteController::class, 'mediaFilter'])->name('blogs.media');
Route::resource('seo', SeoController::class);
Route::resource('comments',CommentController::class);
Route::delete('/blogs/{blogId}/comments/{commentId}', [BlogController::class,'deleteComment']);
Route::delete('/blogs/{blogId}/comments/{commentId}/replies/{replyId}', [BlogController::class,'deleteReply']);

