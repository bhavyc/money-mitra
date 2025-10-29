<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\admin\loginController as AdminLoginController;
use App\Http\Controllers\admin\dashboardController as AdminDashboardController;
use App\Http\Controllers\admin\ExpenseController    ;
use App\Http\Controllers\admin\groupController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\admin\groupMemberController;
use App\Http\Controllers\Admin\SplitController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\admin\categoriesController ;
use App\Http\Controllers\admin\adminController as AdminRegisterController;
use App\Http\Controllers\admin\adminUserController;
use App\Http\Controllers\reportController;
use App\Http\Controllers\expenseController as eController;
use App\Http\Controllers\userController;
use App\Http\Controllers\groupController as grController ;
use  App\Http\Controllers\FeedbackController as fController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\chatController;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Http\Controllers\AdmobController;
use  App\Http\Controllers\SavingController;
use  App\Http\Controllers\SavingsContributionController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\InvestmentController;
use  App\Http\Controllers\Admin\SavingController as AdminSavingController;
use App\Http\Controllers\admin\SavingsContributionController as AdminSavingsContributionController;
 use App\Http\Controllers\Admin\IncomesController as AdminIncomeController;
use  App\Http\Controllers\Admin\adminLoanController;
use App\Http\Controllers\Admin\investmentController as AdminInvestmentController;
use App\Http\Controllers\admin\supportController as AdminSupportController;
// chatbox
// Route::middleware('auth')->get('account/chat/{userId?}', function ($userId = 1) { 
//     // default admin ID = 1
//     $messages = Message::where(function($q) use ($userId) {
//         $q->where('sender_id', Auth::id())->where('receiver_id', $userId);
//     })->orWhere(function($q) use ($userId) {
//         $q->where('sender_id', $userId)->where('receiver_id', Auth::id());
//     })->orderBy('created_at', 'asc')->get();

//     return view('user.chat', compact('messages', 'userId'));
// })->name('user.chat');

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::get('/admin/register', [AdminRegisterController::class, 'showForm'])->name('admin.register');
Route::post('/admin/register', [AdminRegisterController::class, 'register']);
 
Route::group(['prefix' => 'account'], function () {















    
     Route::group(['middleware' => 'guest'], function () {
        Route::get('/login', [loginController::class, 'index'])->name('account.login');
    Route::post('/authenticate', [loginController::class, 'authenticate'])->name('account.authenticate');  
    Route::get('/register', [loginController::class, 'register'])->name('account.register');
    Route::post('/registerUser', [loginController::class, 'registerUser'])->name('account.registerUser');
    });
    
    // Email form show karega
Route::get('/forgot-password', function () {
    return view('auth.forgot-password'); // email form
})->name('password.request');

// Email pe reset link bhejne ka kaam karega
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->name('password.email');

// Link click hone ke baad reset form show karega
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

// Naya password save karega
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => bcrypt($password)
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('account.login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');
 Route::get('/group-budget-left/{groupId}', [eController::class, 'getBudgetLeft'])->name('group.budget-left');

    Route::group(['middleware' => 'auth'], function () {


// monthly personal  analytics
        Route::get('/user/analytics/monthly', [userController::class, 'monthlyAnalytics'])->name('user.analytics.monthly');
// weekly personal analytics 
   Route::get('/user/analytics/weekly', [userController::class, 'weeklyAnalytics'])
        ->name('user.analytics.weekly');

        // yearly analytics 
            Route::get('/user/analytics/yearly', [userController::class, 'yearlyAnalytics'])
        ->name('user.analytics.yearly');
         Route::get('groups/{groupId}/yearly-analytics', [grController::class, 'yearlyAnalytics'])
        ->name('user.groups.yearly_analytics');
        // income
          Route::resource('incomes', IncomeController::class);
// investments 
Route::resource('investments', InvestmentController::class);

        //   loans
          Route::resource('loans', LoanController::class);
// savings 
  Route::get('/savings', [SavingController::class, 'index']);
    Route::post('/savings', [SavingController::class, 'store']);
 Route::get('/savings/{id}', [SavingController::class, 'show']);
    Route::post('/savings/{goalId}/contributions', [SavingsContributionController::class, 'store']);
  
//    personal budget check
Route::get('/personal/check-budget/{amount}', [eController::class, 'checkPersonalBudget']);

//  to check carry_forward
Route::get('/group/{group}/check-budget/{amount}', [eController::class, 'checkBudget']);


// personal budget
  Route::get('/personal-budget', [userController::class, 'showBudgetForm'])->name('budget.form');
    Route::post('/personal-budget', [userController::class, 'updateBudget'])->name('budget.update');

        // chatbox 

         Route::get('/chat/{adminId}', function ($adminId) {
            $admin = \App\Models\User::findOrFail($adminId);
            return view('user.chat', compact('admin'));
        })->name('user.chat');

        Route::get('/messages/{adminId}', [chatController::class, 'fetchUserMessages'])->name('user.messages');
Route::post('/messages', [chatController::class, 'sendUserMessage'])->name('user.messages.send');

    
    //      Route::get('/messages/{userId}', [chatController::class, 'fetchMessages'])->name('user.messages');
    // Route::post('/messages', [chatController::class, 'sendMessage'])->name('user.messages.send'); // <-- define this
        Route::get('/dashboard', [dashboardController::class, 'index'])->name('account.dashboard');
        Route::get('/logout', [loginController::class, 'logout'])->name('account.logout');
        Route::get('/index', [userController::class, 'index'])->name('account.index');
         Route::get('/expenses', [eController::class, 'index'])->name('user.expenses.index');
    Route::get('/expenses/create', [eController::class, 'create'])->name('user.expenses.create');
    Route::post('/expenses', [eController::class, 'store'])->name('user.expenses.store');
     Route::get('/feedback', function () {
        return view('user.feedbacks.form');  // The form page
    })->name('feedback.form');
 Route::post('/feedback', [fController::class, 'store'])->name('feedback.store');
    Route::get('user/groups', [grController::class, 'index'])->name('user.groups.index');
Route::post('/user/groups', [grController::class, 'store'])->name('user.groups.store');
 // routes/web.php (auth middleware के अंदर)
Route::post('/user/groups/{groupId}/members', [grController::class, 'addMember'])
    ->name('user.groups.members.add');

Route::get('/group/{id}/users', [grController::class, 'getUsers']);
// Show create form
Route::get('user/groups/create', function () {
    return view('user.groups.create');
})->name('user.groups.create.form');

// Handle create form submission
Route::post('user/groups/create', [grController::class, 'create'])->name('user.groups.create');


Route::get('/groups/{group}/analytics', [grController::class, 'analytics'])
     ->name('user.groups.analytics');
// monthly analytics
Route::get('groups/{group}/monthly-analytics', [grController::class, 'monthlyAnalytics'])->name('groups.monthlyAnalytics');

// Show edit form
Route::get('user/groups/{id}/edit', [grController::class, 'edit'])->name('user.groups.edit');

// Handle update
Route::put('user/groups/{id}', [grController::class, 'update'])->name('user.groups.update');

// Delete group
Route::delete('user/groups/{id}', [grController::class, 'destroy'])->name('user.groups.destroy');

// routes/web.php
Route::get('/weekly-expenses/{id}', [grController::class, 'weeklyExpenses'])
    ->name('group.weekly-expenses');

Route::patch('/groups/{id}/budget', [grController::class, 'updateBudget'])
    ->name('user.groups.updateBudget');

    
});

 Route::middleware('auth')->get('/my-feedbacks', function () {
    $feedbacks = \App\Models\Feedback::where('user_id', auth()->id())->latest()->get();
    return view('user.feedbacks.my_feedbacks', compact('feedbacks'));
})->name('feedback.my');  

 

}); 





Route::group(['prefix' => 'admin'], function () {
     Route::group(['middleware' => 'admin.guest'], function () {
         Route::get('login', [AdminLoginController::class, 'index'])->name('admin.login');
 
Route::post('authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
   
    });
    

    Route::group(['middleware' => 'admin.auth'], function () {


             

        /**
         * 2. Group Details Route
         * Yeh route /admin/groups/{id} URL par group ki details dikhayega.
         * Blade mein istemal: route('admin.groups.show', $group->id)
         */
        Route::get('groups/{group}', [AdminGroupController::class, 'show'])->name('admin.groups.show');

        /**
         * 3. Expense Details Route
         * Yeh route /admin/expenses/{id} URL par expense ki details dikhayega.
         * Blade mein istemal: route('admin.expenses.show', $expense->id)
         */
       
 
        /**
         * 4. Loan Details Route
         * Yeh route /admin/loans/{id} URL par loan ki details dikhayega.
         * Blade mein istemal: route('admin.loans.show', $loan->id)
         */
        Route::get('loans/{loan}', [adminLoanController::class, 'show'])->name('admin.loans.show');

        /**
         * 5. Investment Details Route
         * Yeh route /admin/investments/{id} URL par investment ki details dikhayega.
         * Blade mein istemal: route('admin.investments.show', $investment->id)
         */
        Route::get('investments/{investment}', [AdminInvestmentController::class, 'show'])->name('admin.investments.show');

        /**
         * 6. Income Details Route
         * Yeh route /admin/incomes/{id} URL par income ki details dikhayega.
         * Blade mein istemal: route('admin.incomes.show', $income->id)
         */
         

        /**
         * 7. Savings Goal Details Route
         * Yeh route /admin/savings/{id} URL par saving goal ki details dikhayega.
         * Blade mein istemal: route('admin.savings.show', $saving->id)
         */
         

        /**
         * 8. Support Ticket Details Route
         * Yeh route /admin/support-tickets/{id} URL par support ticket ki details dikhayega.
         * Blade mein istemal: route('admin.support.show', $ticket->id)
         */
         




       Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    //   support
    Route::get('support-tickets', [AdminSupportController::class, 'index'])->name('admin.support.index');
Route::get('support-tickets/{ticket}', [AdminSupportController::class, 'show'])->name('admin.support.show');
Route::post('support-tickets/{ticket}/reply', [AdminSupportController::class, 'reply'])->name('admin.support.reply');
Route::post('support-tickets/{ticket}/close', [AdminSupportController::class, 'close'])->name('admin.support.close');
// loan
//    Route::get('/loans', [adminLoanController::class, 'index'])->name('admin.loans.index');
//     Route::get('/loans/user/{id}', [adminLoanController::class, 'userLoans'])->name('admin.loans.user');
//     Route::get('/loans/{id}', [adminLoanController::class, 'show'])->name('admin.loans.show');
//     Route::delete('/loans/{id}', [adminLoanController::class, 'destroy'])->name('admin.loans.destroy');
//     Route::post('/loans/{id}/payment', [adminLoanController::class, 'storePayment'])->name('admin.loans.payment');

  Route::resource('loans', adminLoanController::class)->names('admin.loans');
    
    // Custom routes jo resource ka hissa nahi hain
    Route::get('loans/user/{id}', [adminLoanController::class, 'userLoans'])->name('loans.user');
    Route::post('loans/{loan}/payment', [adminLoanController::class, 'storePayment'])->name('loans.payment.store');

// analytics
  Route::get('/users/{id}/personal-weekly-analytics', [adminUserController::class, 'personalWeeklyAnalytics'])
    ->name('admin.users.personalWeeklyAnalytics');
Route::get('/users/{id}/personal-monthly-analytics', [\App\Http\Controllers\admin\adminUserController::class, 'personalMonthlyAnalytics'])
    ->name('admin.users.personalMonthlyAnalytics');

    Route::get('/users/{id}/personal-yearly-analytics', [adminUserController::class, 'personalYearlyAnalytics'])
    ->name('admin.users.personalYearlyAnalytics');
        Route::get('/groups/{id}/users', [adminUserController::class, 'showGroupUsers'])->name('admin.groups.users');



// chatbox
  // <<< यहाँ नीचे add करो chat routes >>>
        Route::get('/chat/{userId}', function ($userId) {
            $user = \App\Models\User::findOrFail($userId);
            return view('admin.chat', compact('user'));
        })->name('admin.chat');

       Route::get('/messages/{userId}', [chatController::class, 'fetchAdminMessages'])->name('admin.messages');
Route::post('/messages', [chatController::class, 'sendAdminMessage'])->name('admin.messages.send');



//  Route::get('/messages/{userId}', [chatController::class, 'fetchMessages'])->name('admin.messages');
//         //  Route::get('chat/{userId}', [ChatController::class, 'fetchMessages'])->name('admin.chat');
//     Route::post('messages', [ChatController::class, 'sendMessage'])->name('admin.messages.send');
    Route::get('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
       Route::get('/expenses', [ExpenseController::class, 'index'])->name('admin.expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('admin.expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('admin.expenses.store');
    Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('admin.expenses.edit');
    Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('admin.expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('admin.expenses.destroy');
// Groups
       Route::resource('groups', groupController::class)->names('admin.groups');
   
   // Group members
  Route::resource('group-members', GroupMemberController::class)->names('admin.group-members');
    });

// split ka route
 Route::resource('splits', SplitController::class)->names('admin.splits');
   Route::get('/get-groups-users/{id}', [ExpenseController::class, 'getUsersByGroup']);
 
 
//  categories
Route::resource('categories', categoriesController::class)->names('admin.categories');

Route::get('/groups/{id}/weekly-expenses', [groupController::class, 'userWeeklyExpenses'])
     ->name('admin.groups.user_weekly_expenses');
Route::get('/groups/{id}/analytics', [groupController::class, 'analytics'])->name('admin.groups.analytics');
Route::get('/groups/{id}/monthly-analytics', [groupController::class, 'monthlyAnalytics'])->name('admin.groups.monthly_analytics');


// Analytics
// Route::get('/analytics/user', [AnalyticsController::class, 'analyticsForm'])->name('admin.analytics.user');
// Route::post('/analytics/user', [AnalyticsController::class, 'analyticsResult'])->name('admin.analytics.user.result');

 Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
    Route::get('/analytics/user/{user}', [AnalyticsController::class, 'userAnalytics'])->name('admin.analytics.user');
 
  Route::get('/users',[adminUserController::class,'index'])->name('admin.users.index');  

  Route::get('/reports', [reportController::class, 'index'])->name('reports.index');
Route::get('/reports/export/pdf', [reportController::class, 'exportPdf'])->name('reports.export.pdf');
Route::get('/reports/export/csv', [reportController::class, 'exportCsv'])->name('reports.export.csv');
// Route::get('/group-members/{groupId}', [groupController::class, 'getGroupMembers']);

// web.php
Route::get('/get-users-by-group/{id}', [ExpenseController::class, 'getUsersByGroup']);
Route::get('/get-groups-by-user/{id}', [ExpenseController::class, 'getGroupsByUser']);
 

  
  Route::get('/users/{id}/edit', [adminUserController::class, 'edit'])->name('admin.users.edit');
  Route::put('/users/{id}', [adminUserController::class, 'update'])->name('admin.users.update');
  Route::delete('/users/{id}', [adminUserController::class, 'destroy'])->name('admin.users.destroy');


  Route::get('/get-groups-by-user/{id}', [ExpenseController::class, 'getGroupsByUser']);

    Route::get('/apis', function () {
    return view('admin.apis');
})->name('admin.apis');


Route::get('/feedbacks', [fController::class, 'index'])->name('admin.feedbacks.index');
    Route::post('/feedbacks/{id}/reply', [fController::class, 'reply'])->name('admin.feedbacks.reply');

  Route::get('/savings', [AdminSavingController::class, 'index'])->name('admin.savings.index');
    Route::get('/savings/create', [AdminSavingController::class, 'create'])->name('admin.savings.create');
    Route::post('/savings', [AdminSavingController::class, 'store'])->name('admin.savings.store');
    Route::get('/savings/{id}', [AdminSavingController::class, 'show'])->name('admin.savings.show');
    Route::get('/savings/{id}/edit', [AdminSavingController::class, 'edit'])->name('admin.savings.edit');
    Route::put('/savings/{id}', [AdminSavingController::class, 'update'])->name('admin.savings.update');
    Route::delete('/savings/{id}', [AdminSavingController::class, 'destroy'])->name('admin.savings.destroy');
Route::post('/savings/{goalId}/contributions', 
    [AdminSavingsContributionController::class, 'store']
)->name('admin.savings.contributions.store');



// incomes
 // Display a listing of incomes
   Route::get('incomes', [App\Http\Controllers\Admin\IncomeController::class, 'index'])->name('admin.incomes.index');
    Route::get('incomes/create', [App\Http\Controllers\Admin\IncomeController::class, 'create'])->name('admin.incomes.create');
    Route::post('incomes', [App\Http\Controllers\Admin\IncomeController::class, 'store'])->name('admin.incomes.store');
    Route::get('incomes/{income}/edit', [App\Http\Controllers\Admin\IncomeController::class, 'edit'])->name('admin.incomes.edit');
    Route::put('incomes/{income}', [App\Http\Controllers\Admin\IncomeController::class, 'update'])->name('admin.incomes.update');
    Route::delete('incomes/{income}', [App\Http\Controllers\Admin\IncomeController::class, 'destroy'])->name('admin.incomes.destroy');


    // investments

   Route::resource('investments', AdminInvestmentController::class)->names([
            'index' => 'admin.investments.index',
            'create' => 'admin.investments.create',
            'store' => 'admin.investments.store',
            'show' => 'admin.investments.show',
            'edit' => 'admin.investments.edit',
            'update' => 'admin.investments.update',
            'destroy' => 'admin.investments.destroy',
        ]);
        
 
      

     Route::get('/groups/{id}/yearly-analytics', [App\Http\Controllers\admin\groupController::class, 'yearlyAnalyticsGroup'])
        ->name('admin.groups.yearly_analytics_group');
}); 

//  Route::get('/change-language', function () {
//     $lang = request('lang');

//     if (in_array($lang, ['en', 'hi'])) {
//         session()->put('locale', $lang);
//     }

//     // Debug output
//     return back()->with('lang_set', session('locale'));
// })->name('change.language');

// routes/web.php
// web.php
Route::get('/change-language', function () {
    $lang = request('lang');
    session(['locale' => $lang]);
    app()->setLocale($lang);
    return back();
})->name('change.language');




Route::get('/test-mail', function () {
    $details = [
        'name' => 'Bhavya Choudhary',
        'total' => 1234,
        'month' => 'July 2025',
       
    ];

    Mail::to('123@gmail.com')->send(new MonthlyExpenseSummary($details));

    return " Mail Sent Successfully!";
});


 

 // routes/web.php

// For users
//  chatbox
// Route::middleware('admin.auth')->get('admin/chat/{userId}', function ($userId) {
//     return view('admin.chat', compact('userId'));
// })->name('admin.chat');

// User messages
// Route::prefix('account')->middleware('auth')->group(function () {
//     Route::get('/messages/{userId}', [chatController::class, 'fetchMessages'])->name('user.messages');
//     Route::post('/messages', [chatController::class, 'sendMessage'])->name('user.messages.send');
// });

// Admin messages
 
// Route::middleware('admin.auth')->get('admin/chat/{userId}', function ($userId) {
//     $user = User::findOrFail($userId); // fetch the selected user
//     $messages = \App\Models\Message::where(function($q) use ($userId) {
//         $q->where('sender_id', Auth::id())->where('receiver_id', $userId);
//     })->orWhere(function($q) use ($userId) {
//         $q->where('sender_id', $userId)->where('receiver_id', Auth::id());
//     })->orderBy('created_at', 'asc')->get();

//     return view('admin.chat', compact('user', 'messages'));
// })->name('admin.chat');


// sab ke liye common
 
Route::get('admob/fetch-report', [AdmobController::class, 'fetchAndStoreReport']);
Route::get('/admob/reports', [AdmobController::class, 'getReports']);
Route::get('/admob/reports/view', [AdmobController::class, 'showReports'])->name('admob.reports.view');


Route::get('/reset-budget', function () {
    $users = User::all();

    foreach ($users as $user) {
        $carryForward = $user->personal_carry_forward_balance ?? 0;

        $user->personal_budget = 0;

        if ($carryForward > 0) {
            $user->personal_budget += $carryForward;
            $user->personal_carry_forward_balance = 0;
        }

        $user->save();
    }

    return "Budgets reset & carry forward adjusted successfully!";
});