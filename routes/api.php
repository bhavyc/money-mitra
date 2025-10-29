<?php

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\api\AuthController as AuthApiController;
// use App\Http\Controllers\api\expenseController as apiExpenseController;
// use App\Http\Controllers\api\groupController;
// use App\Http\Controllers\api\GroupExpenseController;
// use App\Http\Controllers\api\GroupMemberController;
// use App\Http\Controllers\api\SplitController;
// use App\Http\Controllers\api\userController as UserApiController;
// use App\Http\Controllers\api\userChatController; 
// use App\Http\Controllers\api\reportController;
// use App\Http\Controllers\api\dashboardController;
// use App\Http\Controllers\api\investmentController as InvestmentApiController;
// use App\Http\Controllers\api\incomeController as IncomeApiController;
// use App\Http\Controllers\api\savingsController as SavingApiController; 
// use App\Http\Controllers\api\savingsContributionController as SavingsContributionApiController;
// use App\Http\Controllers\api\PasswordResetController;

// Route::get('/test', function () {
//     return response()->json(['message' => 'API connection is working!']);
// });

// // -------------------- Public APIs -------------------- //
// Route::post('/register', [AuthApiController::class, 'register']);
// Route::post('/login', [AuthApiController::class, 'login']);
// Route::post('/auth/firebase-login', [AuthApiController::class, 'firebaseLogin']);
// Route::post('lookup-user', [AuthApiController::class, 'lookupByPhone']);
// Route::post('/profile/create', [AuthApiController::class, 'createProfile']);
// Route::get('/profile/check/{firebase_uid}', [AuthApiController::class, 'checkProfileByFirebaseUid']);

// // -------------------- Protected APIs -------------------- //
// Route::middleware('auth:sanctum')->group(function () {

//     // Auth
//     Route::post('/logout', [AuthApiController::class, 'logout']);
//     Route::get('/profile', [AuthApiController::class, 'profile']);
//     Route::put('/profile', [AuthApiController::class, 'updateProfile']);

//     // Expenses
//     Route::get('/expenses', [apiExpenseController::class, 'index']);
//     Route::post('/expenses', [apiExpenseController::class, 'store']);
//     Route::delete('/expenses/{expense}', [apiExpenseController::class, 'destroy']);
//     Route::get('/expenses/create', [apiExpenseController::class, 'create']);

//     // Budget Checks
//     Route::get('/groups/{id}/budget-left', [apiExpenseController::class, 'getBudgetLeft']);
//     Route::get('/groups/{id}/check-budget/{amount}', [apiExpenseController::class, 'checkBudget']);
//     Route::get('/personal/check-budget/{amount}', [apiExpenseController::class, 'checkPersonalBudget']);

//     // Groups
//     Route::get('/groups', [groupController::class, 'index']);
//     Route::post('/groups', [groupController::class, 'store']);
//     Route::get('/groups/{id}', [groupController::class, 'show']);
//     Route::put('/groups/{id}', [groupController::class, 'update']);
//     Route::post('/groups/{id}/leave', [groupController::class, 'leave']);
//     Route::patch('/groups/{id}/budget', [groupController::class, 'updateBudget']);
//     Route::delete('/groups/{id}', [groupController::class, 'destroy']);

//     // Group Members
//     Route::post('/groups/{groupId}/members', [groupController::class, 'addMember']);
//     Route::get('/groups/{id}/users', [groupController::class, 'getUsers']);

//     // Group Expenses & Analytics
//     Route::get('/groups/{groupId}/monthly-expenses', [groupController::class, 'monthlyExpenses']);
//     Route::get('/groups/{groupId}/monthly-analytics', [groupController::class, 'monthlyAnalytics']);
//     Route::get('/groups/{groupId}/yearly-analytics', [groupController::class, 'yearlyAnalytics']);

//     // Incomes
//     Route::get('/incomes', [IncomeApiController::class, 'index']);
//     Route::post('/incomes', [IncomeApiController::class, 'store']);
//     Route::put('/incomes/{id}', [IncomeApiController::class, 'update']);
//     Route::delete('/incomes/{id}', [IncomeApiController::class, 'destroy']);

//     // Investments
//     Route::get('/investments', [InvestmentApiController::class, 'index']);
//     Route::post('/investments', [InvestmentApiController::class, 'store']);
//     Route::get('/investments/{investment}', [InvestmentApiController::class, 'show']);
//     Route::put('/investments/{investment}', [InvestmentApiController::class, 'update']);
//     Route::delete('/investments/{investment}', [InvestmentApiController::class, 'destroy']);

//     // Savings Goals
//     Route::get('/savings', [SavingApiController::class, 'index']);
//     Route::post('/savings', [SavingApiController::class, 'store']);
//     Route::get('/savings/{saving}', [SavingApiController::class, 'show']);
//     Route::put('/savings/{saving}', [SavingApiController::class, 'update']);
//     Route::delete('/savings/{saving}', [SavingApiController::class, 'destroy']);
    
//     // Savings Contributions
//     Route::post('/savings/{goalId}/contributions', [SavingsContributionApiController::class, 'store']);

//     // User Analytics & Budget
//     Route::get('/user/groups', [UserApiController::class, 'groups']);
//     Route::get('/user/budget', [UserApiController::class, 'budget']);
//     Route::post('/user/budget', [UserApiController::class, 'updateBudget']);
//     Route::get('/user/analytics/monthly', [UserApiController::class, 'monthlyAnalytics']);
//     Route::get('/user/analytics/weekly', [UserApiController::class, 'weeklyAnalytics']);
//     Route::get('/user/analytics/yearly', [UserApiController::class, 'yearlyAnalytics']);

//     // --- REMOVE OR COMMENT OUT THE OLD CHAT ROUTES ---
//     // Route::get('/chat/messages/{adminId}', [userChatController::class, 'fetchUserMessages'])->name('api.user.chat.messages');
//     // Route::post('/chat/messages', [userChatController::class, 'sendUserMessage'])->name('api.user.chat.send');

//     // --- ADD THE NEW SUPPORT TICKET ROUTES ---
//     Route::apiResource('support-tickets', \App\Http\Controllers\Api\SupportTicketController::class)->only(['index', 'store', 'show']);
//     Route::post('/support-tickets/{ticket}/messages', [\App\Http\Controllers\Api\userChatController::class, 'sendMessage']);

//     // --- LOANS API ROUTES ---
//     Route::apiResource('loans', \App\Http\Controllers\Api\LoanController::class)->except(['update']);
//     Route::post('/loans/{loan}/payments', [\App\Http\Controllers\Api\LoanController::class, 'storePayment']);
// });


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController as AuthApiController;
use App\Http\Controllers\api\expenseController as apiExpenseController;
use App\Http\Controllers\api\groupController;
use App\Http\Controllers\api\GroupExpenseController;
use App\Http\Controllers\api\GroupMemberController;
use App\Http\Controllers\api\SplitController;
use App\Http\Controllers\api\userController as UserApiController;
use App\Http\Controllers\api\userChatController; 
use App\Http\Controllers\api\reportController;
use App\Http\Controllers\api\dashboardController;
use App\Http\Controllers\api\investmentController as InvestmentApiController;
use App\Http\Controllers\api\incomeController as IncomeApiController;
use App\Http\Controllers\api\savingsController as SavingApiController; 
use App\Http\Controllers\api\savingsContributionController as SavingsContributionApiController;
use App\Http\Controllers\api\PasswordResetController;

Route::get('/test', function () {
    return response()->json(['message' => 'API connection is working!']);
});

// -------------------- Public APIs -------------------- //
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/auth/firebase-login', [AuthApiController::class, 'firebaseLogin']);
Route::post('lookup-user', [AuthApiController::class, 'lookupByPhone']);
Route::post('/profile/create', [AuthApiController::class, 'createProfile']);
Route::get('/profile/check/{firebase_uid}', [AuthApiController::class, 'checkProfileByFirebaseUid']);

// -------------------- Protected APIs -------------------- //
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/profile', [AuthApiController::class, 'profile']);
    Route::put('/profile', [AuthApiController::class, 'updateProfile']);

    // Expenses
    Route::get('/expenses', [apiExpenseController::class, 'index']);
    Route::post('/expenses', [apiExpenseController::class, 'store']);
    Route::delete('/expenses/{expense}', [apiExpenseController::class, 'destroy']);
    Route::get('/expenses/create', [apiExpenseController::class, 'create']);

    // Budget Checks
    Route::get('/groups/{id}/budget-left', [apiExpenseController::class, 'getBudgetLeft']);
    Route::get('/groups/{id}/check-budget/{amount}', [apiExpenseController::class, 'checkBudget']);
    Route::get('/personal/check-budget/{amount}', [apiExpenseController::class, 'checkPersonalBudget']);

    // Groups
    Route::get('/groups', [groupController::class, 'index']);
    Route::post('/groups', [groupController::class, 'store']);
    Route::get('/groups/{id}', [groupController::class, 'show']);
    Route::put('/groups/{id}', [groupController::class, 'update']);
    Route::post('/groups/{id}/leave', [groupController::class, 'leave']);
    Route::patch('/groups/{id}/budget', [groupController::class, 'updateBudget']);
    Route::delete('/groups/{id}', [groupController::class, 'destroy']);

    // Group Members
    Route::post('/groups/{groupId}/members', [groupController::class, 'addMember']);
    Route::get('/groups/{id}/users', [groupController::class, 'getUsers']);

    // Group Expenses & Analytics
    Route::get('/groups/{groupId}/monthly-expenses', [groupController::class, 'monthlyExpenses']);
    Route::get('/groups/{groupId}/monthly-analytics', [groupController::class, 'monthlyAnalytics']);
    Route::get('/groups/{groupId}/yearly-analytics', [groupController::class, 'yearlyAnalytics']);

    // Incomes
    Route::get('/incomes', [IncomeApiController::class, 'index']);
    Route::post('/incomes', [IncomeApiController::class, 'store']);
    Route::put('/incomes/{id}', [IncomeApiController::class, 'update']);
    Route::delete('/incomes/{id}', [IncomeApiController::class, 'destroy']);

    // Investments
    Route::get('/investments', [InvestmentApiController::class, 'index']);
    Route::post('/investments', [InvestmentApiController::class, 'store']);
    Route::get('/investments/{investment}', [InvestmentApiController::class, 'show']);
    Route::put('/investments/{investment}', [InvestmentApiController::class, 'update']);
    Route::delete('/investments/{investment}', [InvestmentApiController::class, 'destroy']);

    // Savings Goals
    Route::get('/savings', [SavingApiController::class, 'index']);
    Route::post('/savings', [SavingApiController::class, 'store']);
    Route::get('/savings/{saving}', [SavingApiController::class, 'show']);
    Route::put('/savings/{saving}', [SavingApiController::class, 'update']);
    Route::delete('/savings/{saving}', [SavingApiController::class, 'destroy']);
    
    // Savings Contributions
    Route::post('/savings/{goalId}/contributions', [SavingsContributionApiController::class, 'store']);

    // User Analytics & Budget
    Route::get('/user/groups', [UserApiController::class, 'groups']);
    Route::get('/user/budget', [UserApiController::class, 'budget']);
    Route::post('/user/budget', [UserApiController::class, 'updateBudget']);
    Route::get('/user/analytics/monthly', [UserApiController::class, 'monthlyAnalytics']);
    Route::get('/user/analytics/weekly', [UserApiController::class, 'weeklyAnalytics']);
    Route::get('/user/analytics/yearly', [UserApiController::class, 'yearlyAnalytics']);

    // Support Tickets
    Route::apiResource('support-tickets', \App\Http\Controllers\Api\SupportTicketController::class)->only(['index', 'store', 'show']);
    Route::post('/support-tickets/{ticket}/messages', [\App\Http\Controllers\Api\userChatController::class, 'sendMessage']);

    // NEW: Party history route
    Route::get('/loans/party-history', [\App\Http\Controllers\Api\LoanController::class, 'getPartyHistory']);
    
    // // --- LOANS API ROUTES (COMPLETE) ---
    Route::get('/loans', [\App\Http\Controllers\Api\LoanController::class, 'index']);
    Route::post('/loans', [\App\Http\Controllers\Api\LoanController::class, 'store']);
    Route::get('/loans/{loan}', [\App\Http\Controllers\Api\LoanController::class, 'show']);
    Route::put('/loans/{loan}', [\App\Http\Controllers\Api\LoanController::class, 'update']);
    Route::delete('/loans/{loan}', [\App\Http\Controllers\Api\LoanController::class, 'destroy']);
    Route::put('/loans/{loan}/settle', [\App\Http\Controllers\Api\LoanController::class, 'settle']);
    Route::post('/loans/{loan}/payments', [\App\Http\Controllers\Api\LoanController::class, 'storePayment']);
    
    // NEW: Installment routes
    Route::post('/loans/{loan}/installments', [\App\Http\Controllers\Api\LoanController::class, 'createInstallments']);
    Route::get('/loans/{loan}/installments', [\App\Http\Controllers\Api\LoanController::class, 'getInstallments']);
    Route::post('/loans/{loan}/installments/{installment}/pay', [\App\Http\Controllers\Api\LoanController::class, 'payInstallment']);
}); 