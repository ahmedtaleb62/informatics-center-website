<?php

use App\Http\Controllers\Admin\CourseRegistrationAdminController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\AdminDashboard;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEtudiantController;
use App\Http\Controllers\CourseRegistrationController;
use App\Http\Controllers\EtudiantDashboard;
use App\Http\Controllers\Front\EventFrontendController;
use App\Http\Controllers\Front\ReviewController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\FrontendCoursesController;
use App\Http\Controllers\HeadeAdminController;
use App\Http\Controllers\LastController;
use App\Http\Controllers\ProfesseurDashboard;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [FrontendController::class, 'index'])->name('index');
// Route::get('/', [LastController::class, 'index'])->name('index');

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('/professeurs', UserController::class);
    // Gestion des catégories (CRUD)
    Route::resource('categories', CategoryController::class);

    // Gestion des cours (CRUD)
    Route::resource('courses', CourseController::class);
//registration route
      Route::get('/registrations', [CourseRegistrationAdminController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{id}', [CourseRegistrationAdminController::class, 'show'])->name('registrations.show');
    Route::delete('/registrations/{id}', [CourseRegistrationAdminController::class, 'destroy'])->name('registrations.destroy');

     // ✅ Ajoute ceci à l'intérieur du groupe admin :
    Route::put('/registrations/{id}/validate', [CourseRegistrationAdminController::class, 'validateInscription'])->name('registrations.validate');

    //Events routes
    Route::resource('events', EventController::class);
    //routes avis
     Route::get('/reviews', [ReviewAdminController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{id}', [ReviewAdminController::class, 'destroy'])->name('reviews.destroy');
});


//Etudiant routes



Route::middleware(['auth', 'etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('/dashboard', [EtudiantDashboard::class, 'index'])->name('dashboard');
    Route::get('/heade',[HeadeAdminController::class , 'index'])->name('heade');
    Route::post('/inscription', [FrontendCoursesController::class, 'store'])->name('inscription');
     Route::get('/mes-cours', [CourseEtudiantController::class, 'index'])->name('index');
    Route::get('/mes-cours/{id}', [CourseEtudiantController::class, 'show'])->name('show');
    Route::delete('/mes-cours/{id}', [CourseEtudiantController::class, 'destroy'])->name('destroy');
});


//Professeur routes
Route::middleware(['auth', 'professeur'])->prefix('professeur')->name('professeur.')->group(function () {
    Route::get('/dashboard', [ProfesseurDashboard::class, 'index'])->name('dashboard');
});

//Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Inscription étudiant
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [LoginController::class, 'register'])->name('register');



//couses frontend routes
Route::get('/courses', [FrontendCoursesController::class, 'index'])->name('courses');
Route::get('courses/{id}', [FrontendCoursesController::class, 'show'])->name('show');
Route::post('courses/filter', [FrontendCoursesController::class, 'filter'])->name('filter');


Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/avis', [ReviewController::class, 'index'])->name('reviews.index');

Route::get('/evenements', [EventFrontendController::class, 'index'])->name('events.index');
Route::get('/evenements/{id}', [EventFrontendController::class, 'show'])->name('events.show');
