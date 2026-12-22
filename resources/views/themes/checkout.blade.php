@extends($storefront['layout'])

@section('title', 'Secure Checkout — '.$storefront['name'])

@push('head')
<style>
    .theme-commerce{--tc-accent:#111;--tc-soft:#f5f5f5;--tc-border:#ddd;--tc-text:#171717;--tc-muted:#666;background:var(--tc-soft);color:var(--tc-text);padding:4rem 1.5rem 7rem;min-height:70vh;font-size:15px}
    .theme-commerce[data-theme="veena-new"]{--tc-accent:#c9252c;--tc-soft:#f7f7f7;--tc-border:#dedede}
    .theme-commerce[data-theme="hyper"]{--tc-accent:#1c2925;--tc-soft:#eef4f0;--tc-border:#ccd8d2}
    .theme-commerce[data-theme="minimal"]{--tc-accent:#15181a;--tc-soft:#f4f4f1;--tc-border:#d8d9d3}
    .theme-commerce[data-theme="precious"]{--tc-accent:#75562c;--tc-soft:#f8f4ed;--tc-border:#ded1bd}
    .tc-shell{max-width:1180px;margin:auto}.tc-crumbs{display:flex;gap:.65rem;align-items:center;font-size:.84rem;margin-bottom:2rem;color:var(--tc-muted)}.tc-crumbs a{color:inherit;text-decoration:none}.tc-head{display:flex;justify-content:space-between;gap:1rem;align-items:end;margin-bottom:2.4rem}.tc-head h1{font:inherit;font-size:clamp(2rem,4vw,3.4rem);line-height:1.05;margin:0}.tc-head p{margin:.6rem 0 0;color:var(--tc-muted)}
    .tc-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(310px,.8fr);gap:2rem;align-items:start}.tc-stack{display:grid;gap:1.4rem}.tc-card{background:#fff;border:1px solid var(--tc-border);border-radius:14px;padding:clamp(1.3rem,3vw,2rem);box-shadow:0 12px 35px rgba(0,0,0,.035)}.tc-title{font-size:1.25rem;margin:0 0 1.4rem;display:flex;align-items:center;gap:.75rem}.tc-step{display:inline-grid;place-items:center;width:1.8rem;height:1.8rem;border-radius:50%;background:var(--tc-accent);color:#fff;font-size:.78rem}.tc-fields{display:grid;grid-template-columns:1fr 1fr;gap:1rem}.tc-field{display:grid;gap:.4rem}.tc-field--wide{grid-column:1/-1}.tc-field label{font-weight:650;font-size:.82rem}.tc-input{width:100%;box-sizing:border-box;border:1px solid var(--tc-border);border-radius:8px;background:#fff;color:var(--tc-text);padding:.85rem .9rem;font:inherit}.tc-input:focus{outline:2px solid color-mix(in srgb,var(--tc-accent) 20%,transparent);border-color:var(--tc-accent)}.tc-input[aria-invalid="true"]{border-color:#b42318}.tc-options{display:grid;gap:.75rem}.tc-option{display:flex;gap:.8rem;align-items:flex-start;border:1px solid var(--tc-border);border-radius:10px;padding:1rem;cursor:pointer}.tc-option:has(input:checked){border-color:var(--tc-accent);background:color-mix(in srgb,var(--tc-accent) 5%,white)}.tc-option input{accent-color:var(--tc-accent);margin-top:.2rem}.tc-option-main{display:flex;justify-content:space-between;gap:1rem;width:100%}.tc-option small{display:block;color:var(--tc-muted);margin-top:.2rem}.tc-summary{position:sticky;top:5.5rem}.tc-item{display:grid;grid-template-columns:54px 1fr auto;gap:.8rem;align-items:center;padding:.8rem 0;border-bottom:1px solid var(--tc-border)}.tc-item img{width:54px;height:54px;object-fit:cover;border-radius:7px;background:var(--tc-soft)}.tc-item-name{font-weight:650;line-height:1.25}.tc-item-meta{color:var(--tc-muted);font-size:.78rem;margin-top:.25rem}.tc-totals{display:grid;gap:.75rem;padding-top:1.2rem}.tc-total-row{display:flex;justify-content:space-between;gap:1rem}.tc-total-row--grand{font-size:1.25rem;font-weight:750;border-top:1px solid var(--tc-border);padding-top:1rem}.tc-button{width:100%;border:0;border-radius:8px;background:var(--tc-accent);color:#fff;padding:1rem 1.2rem;font:inherit;font-weight:750;cursor:pointer;margin-top:1.4rem}.tc-button:disabled{opacity:.58;cursor:wait}.tc-error{display:none;background:#fff1f0;border:1px solid #f0a39c;color:#8a1c13;border-radius:8px;padding:1rem;margin-bottom:1.3rem}.tc-error.is-visible{display:block}.tc-secure{text-align:center;color:var(--tc-muted);font-size:.78rem;margin:.9rem 0 0}
    @media(max-width:820px){.tc-grid{grid-template-columns:1fr}.tc-summary{position:static}.tc-head{display:block}.tc-fields{grid-template-columns:1fr}.tc-field--wide{grid-column:auto}}
</style>
@endpush

@section('content')
@php
    $currency = gs()->cur_sym ?: '₹';
    $defaultPayment = $razorpayEnabled ? 'razorpay' : ($codEnabled ? 'cod' : '');
@endphp
<section class="theme-commerce" data-theme="{{ $storefront['slug'] }}">
    <div class="tc-shell">
        <nav class="tc-crumbs"><a href="{{ route($storefront['home_route']) }}">Home</a><span>/</span><a href="{{ route($storefront['cart_route']) }}">Cart</a><span>/</span><span>Checkout</span></nav>
        <header class="tc-head">
            <div><h1>Secure checkout</h1><p>Complete your order from {{ $storefront['name'] }}.</p></div>
            @guest <a href="{{ route($storefront['login_route']) }}">Sign in to your account</a> @else <a href="{{ route($storefront['account_route']) }}">{{ auth()->user()->name }}</a> @endguest
        </header>
        <div id="checkoutError" class="tc-error" role="alert"></div>
        <form id="themeCheckoutForm" novalidate>
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">
            <div class="tc-grid">
                <div class="tc-stack">
                    <section class="tc-card">
                        <h2 class="tc-title"><span class="tc-step">1</span>Contact and delivery</h2>
                        <div class="tc-fields">
                            <div class="tc-field"><label for="tcName">Full name *</label><input class="tc-input" id="tcName" name="name" value="{{ old('name', $prefill['name']) }}" required></div>
                            <div class="tc-field"><label for="tcMobile">Mobile number *</label><input class="tc-input" id="tcMobile" name="mobile" value="{{ old('mobile', $prefill['mobile']) }}" required></div>
                            <div class="tc-field tc-field--wide"><label for="tcEmail">Email</label><input class="tc-input" id="tcEmail" type="email" name="email" value="{{ old('email', $prefill['email']) }}"></div>
                            <div class="tc-field tc-field--wide"><label for="tcAddress">Full address *</label><textarea class="tc-input" id="tcAddress" name="address" rows="3" required>{{ old('address', $prefill['address']) }}</textarea></div>
                            <div class="tc-field"><label for="tcCity">City *</label><input class="tc-input" id="tcCity" name="city" value="{{ old('city', $prefill['city']) }}" required></div>
                            <div class="tc-field"><label for="tcState">State *</label><input class="tc-input" id="tcState" name="state" value="{{ old('state', $prefill['state']) }}" required></div>
                            <div class="tc-field"><label for="tcZip">6-digit pincode *</label><input class="tc-input" id="tcZip" name="zip" inputmode="numeric" value="{{ old('zip', $prefill['zip']) }}" pattern="[1-9][0-9]{5}" required></div>
                            <input type="hidden" name="country" value="India">
                        </div>
                    </section>
                    @if($shippingMethods->isNotEmpty())
                    <section class="tc-card"><h2 class="tc-title"><span class="tc-step">2</span>Delivery method</h2><div class="tc-options">
                        @foreach($shippingMethods as $method)
                            @php($charge = $method->calculateCharge($subtotal))
                            <label class="tc-option"><input type="radio" name="shipping_method_id" value="{{ $method->id }}" data-charge="{{ $charge }}" @checked($selectedShippingMethod?->id === $method->id)><span class="tc-option-main"><span><strong>{{ $method->name }}</strong><small>{{ $method->description }}</small></span><strong>{{ $charge > 0 ? $currency.number_format($charge,2) : 'Free' }}</strong></span></label>
                        @endforeach
                    </div></section>
                    @endif
                    <section class="tc-card"><h2 class="tc-title"><span class="tc-step">{{ $shippingMethods->isNotEmpty() ? 3 : 2 }}</span>Payment</h2><div class="tc-options">
                        @if($razorpayEnabled)<label class="tc-option"><input type="radio" name="payment_method" value="razorpay" @checked($defaultPayment === 'razorpay')><span><strong>Pay online with Razorpay</strong><small>UPI, cards, net banking and wallets</small></span></label>@endif
                        @if($codEnabled)<label class="tc-option"><input type="radio" name="payment_method" value="cod" @checked($defaultPayment === 'cod')><span><strong>Cash on Delivery</strong><small>Pay when your order arrives</small></span></label>@endif
                        @if(!$razorpayEnabled && !$codEnabled)<p>No payment method is enabled. Please contact support.</p>@endif
                    </div></section>
                </div>
                <aside class="tc-card tc-summary"><h2 class="tc-title">Order summary</h2>
                    @foreach($cartItems as $item)
                        @php($thumb = $item->productVariant?->image ? asset($item->productVariant->image) : ($item->product?->mainImage(true) ?? ''))
                        <div class="tc-item">@if($thumb)<img src="{{ $thumb }}" alt="">@else<span></span>@endif<div><div class="tc-item-name">{{ $item->product?->name }}</div><div class="tc-item-meta">Qty {{ $item->quantity }} @if($item->productVariant) · {{ $item->productVariant->name }} @endif</div></div><strong>{{ $currency }}{{ number_format($item->lineTotal(),2) }}</strong></div>
                    @endforeach
                    <div class="tc-totals"><div class="tc-total-row"><span>Subtotal</span><span>{{ $currency }}{{ number_format($subtotal,2) }}</span></div>@if($discount > 0)<div class="tc-total-row"><span>Discount</span><span>-{{ $currency }}{{ number_format($discount,2) }}</span></div>@endif<div class="tc-total-row"><span>Shipping</span><span id="tcShipping">{{ $shippingCharge > 0 ? $currency.number_format($shippingCharge,2) : 'Free' }}</span></div><div class="tc-total-row tc-total-row--grand"><span>Total</span><span id="tcGrand">{{ $currency }}{{ number_format($grandTotal,2) }}</span></div></div>
                    <button id="tcPayButton" class="tc-button" type="submit" @disabled(!$razorpayEnabled && !$codEnabled)>{{ $defaultPayment === 'razorpay' ? 'Pay securely' : 'Place order' }} · <span id="tcButtonTotal">{{ $currency }}{{ number_format($grandTotal,2) }}</span></button>
                    <p class="tc-secure">Secure payment · Theme-specific order · Protected checkout</p>
                </aside>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
@if($razorpayEnabled)<script src="https://checkout.razorpay.com/v1/checkout.js"></script>@endif
<script>
(() => {
 const form=document.getElementById('themeCheckoutForm'), error=document.getElementById('checkoutError'), button=document.getElementById('tcPayButton');
 const csrf=document.querySelector('meta[name="csrf-token"]')?.content||'', currency=@json($currency), base={{ (float)$total }};
 const money=n=>currency+Number(n).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});
 const showError=m=>{error.textContent=m;error.classList.add('is-visible');error.scrollIntoView({behavior:'smooth',block:'center'})};
 document.querySelectorAll('[name="shipping_method_id"]').forEach(r=>r.addEventListener('change',()=>{const fee=Number(r.dataset.charge||0);document.getElementById('tcShipping').textContent=fee?money(fee):'Free';document.getElementById('tcGrand').textContent=money(base+fee);document.getElementById('tcButtonTotal').textContent=money(base+fee)}));
 form.addEventListener('submit',async e=>{e.preventDefault();error.classList.remove('is-visible');form.querySelectorAll('[required]').forEach(x=>x.setAttribute('aria-invalid',x.checkValidity()?'false':'true'));if(!form.checkValidity()){showError('Please complete the highlighted delivery details.');form.reportValidity();return}button.disabled=true;const original=button.innerHTML;button.textContent='Processing…';
  try{const payload=Object.fromEntries(new FormData(form).entries()),res=await fetch(@json(route('checkout.place')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify(payload)}),data=await res.json();if(!res.ok||data.status!==true)throw new Error(data.message||Object.values(data.errors||{})[0]?.[0]||'Unable to place order.');if(data.redirect){location.href=data.redirect;return}if(!data.razorpay||typeof Razorpay==='undefined')throw new Error('The secure payment window could not be loaded.');
   const pay=new Razorpay({key:data.razorpay.key_id,amount:data.razorpay.amount,currency:data.razorpay.currency||'INR',name:@json($storefront['name']),description:'Order '+data.order_number,order_id:data.razorpay.razorpay_order_id,prefill:{name:payload.name,email:payload.email,contact:payload.mobile},theme:{color:getComputedStyle(document.querySelector('.theme-commerce')).getPropertyValue('--tc-accent').trim()},modal:{ondismiss:()=>{button.disabled=false;button.innerHTML=original}},handler:async r=>{button.textContent='Verifying payment…';const vr=await fetch(@json(route('checkout.razorpay.verify')),{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({order_number:data.order_number,razorpay_order_id:r.razorpay_order_id,razorpay_payment_id:r.razorpay_payment_id,razorpay_signature:r.razorpay_signature})}),vd=await vr.json();if(vr.ok&&vd.status===true&&vd.redirect){location.href=vd.redirect}else{button.disabled=false;button.innerHTML=original;showError(vd.message||'Payment verification failed.')}}});pay.on('payment.failed',r=>{button.disabled=false;button.innerHTML=original;showError(r.error?.description||'Payment failed. Please try again.')});pay.open();
  }catch(ex){button.disabled=false;button.innerHTML=original;showError(ex.message||'Unable to place order.')}});
})();
</script>
@endpush
