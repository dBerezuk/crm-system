<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelCustomersController extends Controller
{
    public function panelCustomers()
    {
        $myCompany = Company::where('author_id', Auth::id())->firstOrFail();
        $customers = Customer::where('company_id', $myCompany->id)->get();

        return view('panel.customers', ['customers' => $customers]);
    }
}
