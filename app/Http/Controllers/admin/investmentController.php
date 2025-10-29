<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Investment;
use App\Models\User;
use Illuminate\Validation\Rule;
class investmentController extends Controller
{
      public function index()
    {
        $investments = Investment::with('user')->latest()->paginate(15);
        return view('admin.investments.index', compact('investments'));
    }

    public function show(Investment $investment)
    {
        $investment->load('user');
        return view('admin.investments.show', compact('investment'));
    }

    public function create()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.investments.create', compact('users'));
    }

   public function store(Request $request)
    {
        // ✅ CRITICAL: Copy the entire validation logic from the API controller here.
        // This is a simplified example.
        $rules = [
            'user_id' => 'required|exists:users,id',
            'investment_name' => 'required|string|max:255',
            'type' => ['required', Rule::in([
                'stocks', 'mutualFund', 'fixedDeposit', 'gold', 'realEstate',
                'ppf', 'nps', 'bonds', 'cryptocurrency', 'insurance', 
                'epf', 'recurringDeposit', 'others'
            ])],
            'investment_date' => 'required|date',
        ];

        switch ($request->type) {
            case 'stocks':
                $rules = array_merge($rules, [
                    'stock_symbol' => 'required|string|max:20',
                    'number_of_shares' => 'required|numeric|min:0',
                    'purchase_price_per_share' => 'required|numeric|min:0',
                ]);
                break;
            case 'fixedDeposit':
                 $rules = array_merge($rules, [
                    'bank_name' => 'required|string|max:255',
                    'principal_amount' => 'required|numeric|min:0',
                    'interest_rate' => 'required|numeric|min:0',
                    'tenure_months' => 'required|integer|min:1',
                ]);
                break;
            // ... ADD ALL OTHER CASES FROM API CONTROLLER ...
        }
        
        $validated = $request->validate($rules);
        Investment::create($validated);
        return redirect()->route('admin.investments.index')->with('success', 'Investment created successfully.');
    }
    public function edit(Investment $investment)
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.investments.edit', compact('investment', 'users'));
    }

    public function update(Request $request, Investment $investment)
    {
        // You can add validation for partial updates here
        $updateData = $request->only($investment->getFillable());
        $investment->update($updateData);
        return redirect()->route('admin.investments.index')->with('success', 'Investment updated successfully.');
    }

    public function destroy(Investment $investment)
    {
        $investment->delete();
        return redirect()->route('admin.investments.index')->with('success', 'Investment deleted successfully.');
    }



      
}
