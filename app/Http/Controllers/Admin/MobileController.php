<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use App\Support\MobileStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileController
{
    public function index()
    {
        return view('admin.mobile', [
            'pageTitle' => 'Mobile App & Returns', 'config' => MobileStore::settings(),
            'tickets' => DB::table('support_tickets')->where('theme', MobileStore::theme())->latest('id')->paginate(10, ['*'], 'tickets'),
            'requests' => DB::table('order_requests as r')->join('orders as o', 'o.id', '=', 'r.order_id')->where('o.theme_slug', MobileStore::theme())->latest('r.id')->paginate(10, ['r.*', 'o.order_number'], 'requests'),
            'refunds' => Order::whereNotNull('checkout_data')->where('payment_status', 'paid')->whereIn('order_status', ['cancelled', 'returned'])->paginate(10, ['*'], 'refunds'),
        ]);
    }

    public function settings(Request $request)
    {
        $version = ['required', 'string', 'max:30', 'regex:/^\d+\.\d+\.\d+$/'];
        $data = $request->validate([
            'disable_pickup' => 'sometimes|boolean',
            'pickup_address' => 'nullable|string|max:500', 'pickup_eta' => 'nullable|string|max:100',
            'support_email' => 'nullable|email|max:150', 'support_phone' => 'nullable|string|max:30',
            'android_min' => $version, 'ios_min' => $version, 'android_url' => 'nullable|url:https|max:500', 'ios_url' => 'nullable|url:https|max:500',
            'faqs' => 'sometimes|array|max:100', 'faqs.*.question' => 'nullable|required_with:faqs.*.answer|string|max:250', 'faqs.*.answer' => 'nullable|required_with:faqs.*.question|string|max:2000',
        ]);
        $data['faqs'] = array_values(array_filter($data['faqs'] ?? [], fn ($row) => filled($row['question'] ?? null)));
        DB::table('mobile_settings')->updateOrInsert(['theme' => MobileStore::theme()], ['config' => json_encode($data, JSON_THROW_ON_ERROR)]);

        return back()->with('success', 'App settings saved.');
    }

    public function review(Request $request, int $id, OrderService $orders)
    {
        $data = $request->validate(['status' => 'required|in:approved,rejected,completed', 'response' => 'required|string|max:500']);

        return DB::transaction(function () use ($id, $data, $orders) {
            $row = DB::table('order_requests')->where('id', $id)->lockForUpdate()->firstOrFail();
            $order = Order::whereKey($row->order_id)->lockForUpdate()->firstOrFail();
            $allowed = match ($row->status) {
                'requested' => ['approved', 'rejected'],'approved' => ['completed'],default => []
            };
            if (! in_array($data['status'], $allowed, true)) {
                return back()->with('error', 'Request has already changed.');
            }
            if ($data['status'] === 'completed' && $row->type === 'return') {
                $orders->updateStatus($order, ['order_status' => 'returned']);
            }
            DB::table('order_requests')->where('id', $id)->update($data + ['updated_at' => now()]);
            if ($order->user_id) {
                MobileStore::notify($order->user_id, $order->order_number, ucfirst($row->type).' '.$data['status'].'. '.$data['response'], MobileStore::theme());
            }

            return back()->with('success', 'Request updated.');
        });
    }

    public function reply(Request $request, int $id)
    {
        $data = $request->validate(['reply' => 'required|string|max:2000']);

        return DB::transaction(function () use ($id, $data) {
            $query = DB::table('support_tickets')->where('theme', MobileStore::theme())->where('id', $id);
            $ticket = $query->lockForUpdate()->firstOrFail();
            $query->update($data + ['updated_at' => now()]);
            MobileStore::notify($ticket->user_id, $ticket->title, $data['reply'], MobileStore::theme());

            return back()->with('success', 'Reply saved to the customer inbox.');
        });
    }

    public function notice(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'title' => 'required|string|max:150', 'message' => 'required|string|max:2000']);
        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return back()->with('error', 'Customer not found for the selected theme.');
        }
        MobileStore::notify($user->id,$data['title'],$data['message'],MobileStore::theme());

        return back()->with('success','Notification added to the customer inbox.');
    }
}
