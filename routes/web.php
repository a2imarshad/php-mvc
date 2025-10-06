<?php

use App\Controllers\Approval\Overtime\ApprovalOvertimeClaimController;
use App\Controllers\Approval\Overtime\ApprovalOvertimeTaskController;
use App\Controllers\AuthController;
use App\Controllers\FileController;
use App\Controllers\HomeController;
use App\Controllers\Overtime\OvertimeTaskController;
use App\Controllers\Overtime\OvertimeClaimController;
use App\Controllers\Overtime\OvertimeMonthController;
use App\Controllers\Approval\Overtime\ApprovalOvertimeMonthController;
use App\Controllers\OvertimeRecord\OvertimeRecordMonthController;

$router->get('/', [AuthController::class, 'index'], 'guest')->name('auth.index');
$router->get('/login', [AuthController::class, 'create'], 'guest')->name('auth.create');
$router->post('/login', [AuthController::class, 'store'], 'guest')->name('auth.store');
$router->post('/switch-role', [AuthController::class, 'update'], 'auth')->name('auth.update');
$router->get('/logout', [AuthController::class, 'destroy'], 'auth')->name('auth.destroy');

$router->get('/dashboard', [HomeController::class, 'dashboard'], 'auth')->name('dashboard');

$router->get('/overtimes', [OvertimeMonthController::class, 'index'], 'auth')->name('overtimes.index');
$router->get('/overtimes/create', [OvertimeMonthController::class, 'create'], 'auth')->name('overtimes.create');
$router->post('/overtimes', [OvertimeMonthController::class, 'store'], 'auth')->name('overtimes.store');
$router->delete('/overtimes/{overtime}', [OvertimeMonthController::class, 'destroy'], 'auth')->name('overtimes.destroy');
$router->get('/overtimes/{overtime}/check', [OvertimeMonthController::class, 'check'], 'auth')->name('overtimes.check');
$router->patch('/overtimes/{overtime}/send', [OvertimeMonthController::class, 'send'], 'auth')->name('overtimes.send');
$router->patch('/overtimes/{overtime}/resend', [OvertimeMonthController::class, 'resend'], 'auth')->name('overtimes.resend');
$router->patch('/overtimes/{overtime}/return', [OvertimeMonthController::class, 'return'], 'auth')->name('overtimes.return');

$router->get('/overtimes/{overtime}/tasks', [OvertimeTaskController::class, 'index'], 'auth')->name('overtimes.tasks.index');
$router->get('/overtimes/{overtime}/tasks/create', [OvertimeTaskController::class, 'create'], 'auth')->name('overtimes.tasks.create');
$router->post('/overtimes/{overtime}/tasks', [OvertimeTaskController::class, 'store'], 'auth')->name('overtimes.tasks.store');
$router->get('/overtimes/{overtime}/tasks/{task}/edit', [OvertimeTaskController::class, 'edit'], 'auth')->name('overtimes.tasks.edit');
$router->patch('/overtimes/{overtime}/tasks/{task}', [OvertimeTaskController::class, 'update'], 'auth')->name('overtimes.tasks.update');
$router->delete('/overtimes/{overtime}/tasks/{task}', [OvertimeTaskController::class, 'destroy'], 'auth')->name('overtimes.tasks.destroy');

$router->get('/overtimes/{overtime}/tasks/{task}/claims', [OvertimeClaimController::class, 'index'], 'auth')->name('overtimes.claims.index');
$router->get('/overtimes/{overtime}/tasks/{task}/claims/create', [OvertimeClaimController::class, 'create'], 'auth')->name('overtimes.claims.create');
$router->post('/overtimes/{overtime}/tasks/{task}/claims', [OvertimeClaimController::class, 'store'], 'auth')->name('overtimes.claims.store');
$router->get('/overtimes/{overtime}/tasks/{task}/claims/{claim}/edit', [OvertimeClaimController::class, 'edit'], 'auth')->name('overtimes.claims.edit');
$router->patch('/overtimes/{overtime}/tasks/{task}/claims/{claim}', [OvertimeClaimController::class, 'update'], 'auth')->name('overtimes.claims.update');
$router->delete('/overtimes/{overtime}/tasks/{task}/claims/{claim}', [OvertimeClaimController::class, 'destroy'], 'auth')->name('overtimes.claims.destroy');

$router->post('/files', [FileController::class, 'store'], 'auth')->name('files.store');
$router->delete('/files/{file}', [FileController::class, 'destroy'], 'auth')->name('files.destroy');

$router->get('/overtime-records/{year}', [OvertimeRecordMonthController::class, 'index'], 'auth')->name('overtime_records.index');
$router->get('/overtime-records/{year}/{overtime}', [OvertimeRecordMonthController::class, 'show'], 'auth')->name('overtime_records.show');

$router->get('/approvals/overtimes', [ApprovalOvertimeMonthController::class, 'index'], 'auth')->name('approvals.overtimes.index');
$router->get('/approvals/overtimes/{overtime}', [ApprovalOvertimeMonthController::class, 'show'], 'auth')->name('approvals.overtimes.show');

$router->patch('/approvals/overtimes/{overtime}/supporter', [ApprovalOvertimeMonthController::class, 'supporter'], 'auth')->name('approvals.overtimes.supporter');
$router->patch('/approvals/overtimes/{overtime}/approver', [ApprovalOvertimeMonthController::class, 'approver'], 'auth')->name('approvals.overtimes.approver');
$router->patch('/approvals/overtimes/{overtime}/timbalan', [ApprovalOvertimeMonthController::class, 'timbalan'], 'auth')->name('approvals.overtimes.timbalan');
$router->patch('/approvals/overtimes/{overtime}/admin', [ApprovalOvertimeMonthController::class, 'admin'], 'auth')->name('approvals.overtimes.admin');
$router->patch('/approvals/overtimes/{overtime}/correction', [ApprovalOvertimeMonthController::class, 'correction'], 'auth')->name('approvals.overtimes.correction');

$router->get('/approvals/overtimes/{overtime}/tasks/{task}/edit', [ApprovalOvertimeTaskController::class, 'edit'], 'auth')->name('approvals.overtimes.tasks.edit');
$router->patch('/approvals/overtimes/{overtime}/tasks/{task}', [ApprovalOvertimeTaskController::class, 'update'], 'auth')->name('approvals.overtimes.tasks.update');

$router->get('/approvals/overtimes/{overtime}/tasks/{task}/claims/{claim}/edit', [ApprovalOvertimeClaimController::class, 'edit'], 'auth')->name('approvals.overtimes.claims.edit');
$router->patch('/approvals/overtimes/{overtime}/tasks/{task}/claims/{claim}', [ApprovalOvertimeClaimController::class, 'update'], 'auth')->name('approvals.overtimes.claims.update');

// rest api
// $router->get('/overtimes', [monthController::class, 'inOtTaskControllerdex'], 'auth')->name('overtimes.index');
// $router->get('/overtimes/create', [monthController::class, 'create'], 'auth')->name('overtimes.create');
// $router->post('/overtimes', [monthController::class, 'store'], 'auth')->name('overtimes.store');
// $router->get('/overtimes/{overtime}', [monthController::class, 'show'], 'auth')->name('overtimes.show');
// $router->get('/overtimes/{overtime}/edit', [monthController::class, 'edit'], 'auth')->name('overtimes.edit');
// $router->patch('/overtimes/{overtime}', [monthController::class, 'update'], 'auth')->name('overtimes.update');
// $router->delete('/overtimes/{overtime}', [monthController::class, 'destroy'], 'auth')->name('overtimes.destroy');
