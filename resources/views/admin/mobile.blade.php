@extends('layouts.admin')
@section('content')
<style>
.mobile-store section{background:white;border:1px solid #e6dfe4;border-radius:16px;padding:22px;margin-bottom:20px}
.mobile-store h2{font-size:19px;font-weight:600;margin-bottom:12px}
.mobile-store label,.mobile-store p{display:block;font-size:14px;margin:6px 0;overflow-wrap:anywhere}
.mobile-store input,.mobile-store select,.mobile-store textarea{display:block;border:1px solid #d9d1d7;border-radius:8px;padding:9px;width:100%;margin:6px 0 12px}
.mobile-store button{background:#732746;color:white;border-radius:9px;padding:9px 18px;font-weight:600;font-size:14px}
.mobile-store article{border-top:1px solid #eee;padding:14px 0}
.mobile-store a{color:#732746;text-decoration:underline}
.mobile-fields{display:grid;gap:0 16px;grid-template-columns:repeat(auto-fit,minmax(min(260px,100%),1fr))}
</style>
<div class="mobile-store">
@if($errors->any())<section role="alert">{{ $errors->first() }}</section>@endif
<section><h2>Returns & exchanges</h2>
@forelse($requests as $row)
<article><a href="{{ route('admin.orders.show',$row->order_id) }}">{{ $row->order_number }}</a> · {{ ucfirst($row->type) }} · {{ ucfirst($row->status) }}
<p>{{ $row->reason }}</p><p>{{ $row->response }}</p>
@if(in_array($row->status,['requested','approved']))
<form method="post" action="{{ route('admin.mobile.review',$row->id) }}">@csrf
<select aria-label="Decision" name="status">
@if($row->status==='requested')<option value="approved">Approve</option><option value="rejected">Reject</option>
@else<option value="completed">{{ $row->type==='return'?'Goods received · restore stock':'Exchange fulfilled' }}</option>@endif
</select><input required name="response" placeholder="Message for the customer" maxlength="500">
<button>Update request</button></form>@endif</article>
@empty<p>No requests yet.</p>@endforelse
{{ $requests->withQueryString()->links() }}
</section>
<section><h2>Refunds to review</h2><p>Process refunds in Razorpay. The refund webhook updates the payment status.</p>
@foreach($refunds as $order)<p><a href="{{ route('admin.orders.show',$order->id) }}">{{ $order->order_number }}</a> · {{ $order->order_status }} · INR {{ $order->total_amount }}</p>@endforeach
{{ $refunds->withQueryString()->links() }}</section>
<section><h2>Support tickets</h2>
@forelse($tickets as $ticket)
<article><strong>#{{ $ticket->id }} · {{ $ticket->title }}</strong> · Customer {{ $ticket->user_id }}
<p>{{ $ticket->message }}</p>
<form method="post" action="{{ route('admin.mobile.reply',$ticket->id) }}">@csrf
<textarea name="reply" required placeholder="Reply in the app" maxlength="2000">{{ $ticket->reply }}</textarea><button>Send reply</button></form></article>
@empty<p>No support tickets yet.</p>@endforelse
{{ $tickets->withQueryString()->links() }}</section>
<section><h2>In-app notification</h2><form method="post" action="{{ route('admin.mobile.notice') }}">@csrf
<div class="mobile-fields"><label>Customer email<input type="email" name="email" required></label><label>Title<input name="title" required maxlength="150"></label></div>
<label>Message<textarea name="message" required maxlength="2000"></textarea></label><button>Add to inbox</button></form></section>
<section><h2>Pickup, support & updates</h2>
<p>Versions below each minimum require an update. Blank support fields use the store contact details.</p>
@if(\App\Support\MobileStore::theme() === 'veena-new')
<p>Leave the pickup address blank to use the store address ({{ \App\Models\Setting::getValue('store_address') ?: 'not configured' }}).</p>
@else
<p>Enter an address to offer free pickup.</p>
@endif
<form method="post" action="{{ route('admin.mobile.settings') }}">@csrf
<input type="hidden" name="disable_pickup" value="0">
<label><input type="checkbox" style="display:inline;width:auto" name="disable_pickup" value="1" @checked(old('disable_pickup',$config['disable_pickup']))> Disable pickup for this theme</label>
<div class="mobile-fields">
@foreach(['pickup_address'=>'Free pickup address','pickup_eta'=>'Pickup estimate','support_email'=>'Support email','support_phone'=>'Support phone','android_min'=>'Minimum Android version','android_url'=>'Play Store URL','ios_min'=>'Minimum iOS version','ios_url'=>'App Store URL'] as $key=>$label)
<label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,$config[$key]) }}"></label>
@endforeach
</div>
<h2>FAQs</h2><p>Clear both fields to remove a question. Save to add another row. An empty list uses the published FAQ page.</p>
@foreach([...old('faqs',$config['faqs']),[]] as $i=>$faq)
<div class="mobile-fields"><label>Question<input name="faqs[{{ $i }}][question]" value="{{ $faq['question']??'' }}"></label><label>Answer<textarea name="faqs[{{ $i }}][answer]">{{ $faq['answer']??'' }}</textarea></label></div>
@endforeach
<button>Save settings</button></form></section></div>
@endsection
