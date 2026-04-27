<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PanelHomeController extends Controller
{
    public function panelHome()
    {
        $ordersAll = Order::whereHas('company', function ($query) {
            $query->where('author_id', Auth::id());
        })->get();

        $ordersSort = [];

        foreach($ordersAll as $order) {
            $ordersSort[$order->status][] = $order;
        }

        return view('panel.home', ['orders' => $ordersSort]);
    }
}
