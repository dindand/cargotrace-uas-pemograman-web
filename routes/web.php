<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntelligenceController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\SimulatorController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick-login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Root URL
Route::get('/', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected Routes (Session Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/guide', fn() => view('guide'))->name('guide');

    // Shipments Lifecycle
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{shipment}/transition', [ShipmentController::class, 'transition'])->name('shipments.transition');
    Route::post('/shipments/{shipment}/events', [ShipmentController::class, 'addEvent'])->name('shipments.events.store');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'addException'])->name('shipments.exceptions.store');
    Route::post('/exceptions/{exception}/resolve', [ShipmentController::class, 'resolveException'])->name('shipments.exceptions.resolve');

    // News Intelligence (Accessible to all logged-in roles)
    Route::get('/intelligence/news', [IntelligenceController::class, 'news'])->name('intelligence.news');

    // Risk Intelligence & Sentiment Test (Staff & Admin)
    Route::middleware(['role:staff,admin'])->group(function () {
        Route::get('/intelligence/risk', [IntelligenceController::class, 'risk'])->name('intelligence.risk');
        Route::post('/intelligence/sentiment/test', [IntelligenceController::class, 'testSentiment'])->name('intelligence.sentiment.test');

        // Simulation Suite (QA & Oral Exam Demo)
        Route::get('/simulator', [SimulatorController::class, 'index'])->name('simulator.index');
        Route::post('/simulator/delay', [SimulatorController::class, 'triggerDelay'])->name('simulator.delay');
        Route::post('/simulator/waypoint', [SimulatorController::class, 'advanceWaypoint'])->name('simulator.waypoint');
        Route::post('/simulator/threshold', [SimulatorController::class, 'updateThreshold'])->name('simulator.threshold');
    });

    // World Ports Explorer
    Route::get('/ports', [PortController::class, 'index'])->name('ports.index');

    // Administrator Only Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/audit', [AuditController::class, 'index'])->name('audit');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/master', [AdminController::class, 'master'])->name('master');
        Route::post('/carriers', [AdminController::class, 'storeCarrier'])->name('carriers.store');
        Route::post('/locations', [AdminController::class, 'storeLocation'])->name('locations.store');
    });

    // CargoTrace Smart Assistant Chatbot
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
});
