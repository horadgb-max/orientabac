<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrientationController;
use App\Http\Controllers\StudentFollowupController;
use App\Http\Controllers\StudentForumController;
use App\Http\Controllers\StudentAssistantController;
use App\Http\Controllers\AdminOpportunityController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminForumController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\StudentProfileController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('accueil');

// Page À propos
Route::get('/a-propos', [HomeController::class, 'apropos'])->name('apropos');

// Liste publique des filières
Route::get('/filieres', [FiliereController::class, 'index'])->name('filieres.index');

// Routes d'Authentification (Connexion / Inscription)
Route::get('/auth', [AuthController::class, 'index'])->name('auth.index');
Route::get('/register', fn () => redirect()->route('auth.index', ['tab' => 'register']));
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('auth.login');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('auth.register');
Route::get('/register/verification', [AuthController::class, 'verificationForm'])->name('register.otp.form');
Route::post('/register/verification', [AuthController::class, 'verifyEmail'])->middleware('throttle:6,1')->name('register.otp.verify');
Route::post('/register/verification/renvoyer', [AuthController::class, 'resendVerificationCode'])->middleware('throttle:3,1')->name('register.otp.resend');
Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
Route::get('/administration/inscription', [AdminRegistrationController::class, 'form'])->name('admin.register.form');
Route::post('/administration/inscription/code', [AdminRegistrationController::class, 'sendCode'])->middleware('throttle:3,1')->name('admin.register.send-code');
Route::get('/administration/inscription/verification', [AdminRegistrationController::class, 'verificationForm'])->name('admin.register.otp.form');
Route::post('/administration/inscription/verification', [AdminRegistrationController::class, 'verify'])->middleware('throttle:6,1')->name('admin.register.verify');
Route::post('/administration/inscription/renvoyer', [AdminRegistrationController::class, 'resendCode'])->middleware('throttle:3,1')->name('admin.register.resend');

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Espace utilisateur (Filtré par série)
    Route::get('/espace', [FiliereController::class, 'index'])->name('espace');

    // Paiement et Métiers d'avenir
    Route::get('/paiement', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/paiement/simuler', [PaymentController::class, 'simulate'])->name('payment.simulate');

    Route::middleware('paid')->group(function () {
        // Fonctionnalités débloquées par le paiement simulé.
        Route::get('/metiers-avenir', [OrientationController::class, 'metiersAvenir'])->name('metiers.avenir');
        Route::get('/selection-filieres', [FiliereController::class, 'selection'])->name('selection.filieres');
        Route::post('/selection-filieres/valider', [FiliereController::class, 'validerSelection'])->name('selection.valider');

        // Gestion des notes & Calcul de moyennes
        Route::get('/gestion-notes', [FiliereController::class, 'notesForm'])->name('notes.form');
        Route::post('/gestion-notes', [FiliereController::class, 'notesStore'])->name('notes.store');

        // Classement final
        Route::get('/orientation/classement', [FiliereController::class, 'calculerEtAfficherResultats'])->name('orientation.classement');

        // Suivi des choix déjà effectués sur ApresMonBac.
        Route::get('/suivi-universitaire', [StudentFollowupController::class, 'index'])->name('student-followup.index');
        Route::post('/suivi-universitaire/statut', [StudentFollowupController::class, 'saveStatus'])->name('student-followup.status');
        Route::get('/suivi-universitaire/filieres', [StudentFollowupController::class, 'filieres'])->name('student-followup.filieres');
        Route::post('/suivi-universitaire/filieres/{guideId}', [StudentFollowupController::class, 'addFiliere'])->name('student-followup.add');
        Route::patch('/suivi-universitaire/filieres/{guideId}/suivi', [StudentFollowupController::class, 'updateFiliere'])->name('student-followup.update-filiere');
        Route::delete('/suivi-universitaire/filieres/{guideId}', [StudentFollowupController::class, 'removeFiliere'])->name('student-followup.remove');
        Route::patch('/suivi-universitaire/taches/{taskId}', [StudentFollowupController::class, 'toggleTask'])->name('student-followup.toggle-task');
        Route::post('/suivi-universitaire/terminer', [StudentFollowupController::class, 'complete'])->name('student-followup.complete');
        Route::get('/espace-etudiant', [StudentFollowupController::class, 'space'])->name('student-followup.space');
        Route::get('/espace-etudiant/profil', [StudentProfileController::class, 'edit'])->name('student.profile.edit');
        Route::put('/espace-etudiant/profil', [StudentProfileController::class, 'update'])->name('student.profile.update');
        Route::put('/espace-etudiant/profil/mot-de-passe', [StudentProfileController::class, 'updatePassword'])->name('student.profile.password');
    });
});

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'paid'])->group(function () {
    Route::get('/forum', [StudentForumController::class, 'index'])->name('forum.index');
    Route::post('/forum/sujets', [StudentForumController::class, 'storePost'])->middleware('throttle:8,1')->name('forum.posts.store');
    Route::get('/forum/{postId}', [StudentForumController::class, 'show'])->whereNumber('postId')->name('forum.show');
    Route::post('/forum/{postId}/reponses', [StudentForumController::class, 'storeReply'])->whereNumber('postId')->middleware('throttle:12,1')->name('forum.replies.store');
    Route::delete('/forum/sujets/{postId}', [StudentForumController::class, 'destroyPost'])->whereNumber('postId')->name('forum.posts.destroy');
    Route::delete('/forum/reponses/{replyId}', [StudentForumController::class, 'destroyReply'])->whereNumber('replyId')->name('forum.replies.destroy');

    Route::get('/assistant-orientation', [StudentAssistantController::class, 'index'])->name('student-assistant.index');
    Route::post('/assistant-orientation/reponse', [StudentAssistantController::class, 'reply'])->middleware('throttle:12,1')->name('student-assistant.reply');
});

Route::prefix('administration')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/forum', [AdminForumController::class, 'index'])->name('forum.index');
    Route::delete('/forum/sujets/{postId}', [AdminForumController::class, 'destroyPost'])->whereNumber('postId')->name('forum.posts.destroy');
    Route::delete('/forum/reponses/{replyId}', [AdminForumController::class, 'destroyReply'])->whereNumber('replyId')->name('forum.replies.destroy');
    Route::get('/opportunites', [AdminOpportunityController::class, 'index'])->name('opportunities.index');
    Route::post('/opportunites', [AdminOpportunityController::class, 'store'])->name('opportunities.store');
    Route::patch('/opportunites/{opportunityId}/publication', [AdminOpportunityController::class, 'togglePublished'])->whereNumber('opportunityId')->name('opportunities.publish');
    Route::delete('/opportunites/{opportunityId}', [AdminOpportunityController::class, 'destroy'])->whereNumber('opportunityId')->name('opportunities.destroy');
});
