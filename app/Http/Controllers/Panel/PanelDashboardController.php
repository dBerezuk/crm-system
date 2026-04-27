<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PanelDashboardAddOrderRequest;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PanelDashboardController extends Controller
{
    public function panelDashboard()
    {
        $ordersAll = Order::whereHas('company', function ($query) {
            $query->where('author_id', Auth::id());
        })->orderBy('summa', 'desc')->get();

        $ordersSort = [];

        foreach($ordersAll as $order) {
            $ordersSort[$order->status][] = $order;
        }

        return view('panel.dashboard', ['orders' => $ordersSort]);
    }

    public function panelDashboardAddOrder(PanelDashboardAddOrderRequest $request)
    {
        $myCompany = Company::where('author_id', Auth::id())->firstOrFail();
        $customer = Customer::where('email', $request->input('email'))->where('company_id', $myCompany->id)->first();

        if(!$customer) {
            $customer = new Customer;
            $customer->title = $request->input('client');
            $customer->email = $request->input('email');
            $customer->company_id = $myCompany->id;
            $customer->save();
        }

        $order = new Order;
        $order->title = $request->input('title');
        $order->summa = $request->input('summa');
        $order->status = $request->input('status');
        $order->company_id = $myCompany->id;
        $order->customer_id = $customer->id;
        $order->save();

        return back()->with('status', $request->input('status'));
    }

    public function panelDashboardEditStatusOrder($id, $status)
    {
        if($status > 5 || $status < 1) {
            return back();
        }

        $order = Order::where('id', $id)->whereHas('company', function ($query) {
            $query->where('author_id', Auth::id());
        })->firstOrFail();

        $order->status = $status;
        $order->save();

        return back();
    }

    public function panelDashboardGetOrder($id) 
    {
        $order = Order::where('id', $id)->whereHas('company', function ($query) {
            $query->where('author_id', Auth::id());
        })->firstOrFail();

        $order['date_format'] = Carbon::parse($order->created_at)->isoFormat('D MMMM Y');

        switch($order->status) {
            case 1:
                $order['status'] = 'Входящий';
                break;
            case 2:
                $order['status'] = 'На согласовании';
                break;
            case 3:
                $order['status'] = 'В производстве';
                break;
            case 4:
                $order['status'] = 'Произведено';
                break;
            case 5:
                $order['status'] = 'К отгрузке';
                break;
        }

        $order->customer;

        return $order;
    }
}
