<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PanelCustomerEditRequest;
use App\Models\Company;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class PanelCustomerController extends Controller
{
    public function panelCustomer($id)
    {
        $myCompany = Company::where('author_id', Auth::id())->firstOrFail();
        $customer = Customer::where('id', $id)->where('company_id', $myCompany->id)->firstOrFail();

        return view('panel.customer', ['customer' => $customer]);
    }

    public function panelCustomerEdit(PanelCustomerEditRequest $request, $id)
    {
        $myCompany = Company::where('author_id', Auth::id())->firstOrFail();
        $customer = Customer::where('id', $id)->where('company_id', $myCompany->id)->firstOrFail();

        if($request->hasFile('logo')) {
            if($customer->logo !== null) {
                unlink(public_path('dist/images/company-logo/' . $customer->logo));
            }

            $newName = uniqid() . rand() . '.jpg';
            $request->file('logo')->move(public_path('dist/images/company-logo'), $newName);
            $customer->logo = $newName;
        }

        $customer->title = $request->input('title');
        $customer->email = $request->input('email');
        $customer->from_whom = $request->input('from_whom');
        $customer->save();

        return redirect()->route('panel.customers');
    }
}
