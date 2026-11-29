<?php

use Illuminate\Support\Facades\Route;
use Modules\ClientManagement\app\Http\Controllers\ClientManagementController;

Route::resource('clientmanagements', ClientManagementController::class)->names('clientmanagement');
