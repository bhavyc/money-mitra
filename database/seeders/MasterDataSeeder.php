<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Group;
use App\Models\Expense;
use App\Models\Split;
use App\Models\Income;
use App\Models\Loan;
use App\Models\Saving;
use App\Models\SavingsContribution;
use App\Models\Investment;
use Illuminate\Support\Facades\DB;
class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Foreign key checks ko band karein aur tables ko saaf karein
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Group::truncate();
        DB::table('groups_member')->truncate();
        Expense::truncate();
        Split::truncate();
        Income::truncate();
        Loan::truncate();
        Saving::truncate();
        SavingsContribution::truncate();
        Investment::truncate();
        Schema::enableForeignKeyConstraints();

        // 2. Sample Users Banayein
        $user1 = User::create([
            'name' => 'Amit Kumar',
            'email' => 'amit@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone_number' => '9876543210',
            'budget' => json_encode(['total' => 50000, 'categories' => ['food' => 10000, 'travel' => 5000]]),
        ]);

        $user2 = User::create([
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone_number' => '9876543211',
            'budget' => json_encode(['total' => 60000]),
        ]);

        // 3. Groups aur Members Banayein
        $groupTrip = Group::create([
            'name' => 'Goa Trip',
            'description' => 'A trip to Goa with friends.',
            'created_by' => $user1->id,
            'budget' => 30000,
            'category' => 'expense',
            'permanent' => false,
            'is_communal' => false, // Standard splitting
        ]);
        $groupTrip->users()->attach([$user1->id, $user2->id]);

        $groupHome = Group::create([
            'name' => 'Roommates',
            'description' => 'Monthly home expenses.',
            'created_by' => $user2->id,
            'budget' => 15000,
            'category' => 'expense',
            'permanent' => true,
            'is_communal' => true, // Shared fund
        ]);
        $groupHome->users()->attach([$user1->id, $user2->id]);

        // 4. Expenses aur Splits Banayein
        // Expense 1: Goa Trip mein, Amit ne pay kiya
        $expenseFlight = Expense::create([
            'user_id' => $user1->id,
            'group_id' => $groupTrip->id,
            'description' => 'Flight Tickets',
            'amount' => 12000,
            'expense_date' => now()->subDays(10),
            'category' => 'Travel',
        ]);
        // Iska hisaab (split)
        Split::create(['expense_id' => $expenseFlight->id, 'user_id' => $user1->id, 'amount' => 6000, 'type' => 'lent']);
        Split::create(['expense_id' => $expenseFlight->id, 'user_id' => $user2->id, 'amount' => 6000, 'type' => 'owed']);

        // Expense 2: Roommates group mein (communal), Priya ne pay kiya
        Expense::create([
            'user_id' => $user2->id,
            'group_id' => $groupHome->id,
            'description' => 'Monthly Groceries',
            'amount' => 4500,
            'expense_date' => now()->subDays(5),
            'category' => 'Groceries',
        ]);
        // Communal group hai, isliye koi split nahi banega

        // 5. Incomes Banayein
        Income::create(['user_id' => $user1->id, 'source' => 'October Salary', 'amount' => 70000, 'income_date' => now()]);
        Income::create(['user_id' => $user2->id, 'source' => 'Freelance Work', 'amount' => 25000, 'income_date' => now()->subDays(2)]);

        // 6. Loans Banayein
        Loan::create([
            'user_id' => $user1->id,
            'loan_type' => 'lent',
            'party_name' => 'Ravi Singh',
            'principal_amount' => 5000,
            'remaining_balance' => 5000,
            'interest_rate' => 10,
            'loan_date' => now()->subMonth(),
            'status' => 'active',
        ]);

        // 7. Savings Goals aur Contributions Banayein
        $savingGoal = Saving::create([
            'user_id' => $user2->id,
            'goal_name' => 'New Laptop',
            'target_amount' => 80000,
            'current_amount' => 10000, // Starting amount
            'target_month' => '2026-06',
            'status' => 'active',
        ]);
        // Is goal ke liye ek contribution
        SavingsContribution::create([
            'goal_id' => $savingGoal->id,
            'user_id' => $user2->id,
            'amount' => 5000,
            'date' => now()->subDays(15),
            'note' => 'First contribution',
        ]);
        $savingGoal->update(['current_amount' => 15000]); // Update current amount

        // 8. Investments Banayein
        Investment::create([
            'user_id' => $user1->id,
            'investment_name' => 'Tata Motors Shares',
            'type' => 'stocks',
            'investment_date' => now()->subMonths(3),
            'stock_symbol' => 'TATAMOTORS',
            'number_of_shares' => 100,
            'purchase_price_per_share' => 650,
        ]);
        Investment::create([
            'user_id' => $user2->id,
            'investment_name' => 'SBI FD',
            'type' => 'fixedDeposit',
            'investment_date' => now()->subMonths(1),
            'principal_amount' => 50000,
            'interest_rate' => 7.2,
            'tenure_months' => 24,
            'bank_name' => 'State Bank of India',
        ]);
    }
}