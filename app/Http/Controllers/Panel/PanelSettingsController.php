<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PanelSettingsEditRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PanelSettingsController extends Controller
{
    public function panelSettings()
    {
        $myCompany = Company::firstWhere('author_id', Auth::id());

        return view('panel.settings', ['company_title' => $myCompany->title]);
    }
    public function panelSettingsEdit(PanelSettingsEditRequest $request)
    {
        $companies = Company::where('author_id', Auth::id())->firstOrFail();
        $companies->title = $request->input('company_name');
        $companies->save();

        if($request->hasFile('avatar')) {
            $user = User::findOrFail(Auth::id());
            if($user->avatar !== null) {
                unlink(public_path('dist/images/avatars/' . $user->avatar));
            }

            $newName = uniqid() . rand() . '.jpg';
            $request->file('avatar')->move(public_path('dist/images/avatars'), $newName);
            $user->avatar = $newName;
            $user->save();
        }
        
        return back();
    }
}
