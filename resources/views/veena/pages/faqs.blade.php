@extends('veena.layout')
@section('title','Frequently Asked Questions — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'Frequently Asked Questions'])
<section class="faq faq-page reveal"><div class="faq-intro"><p class="eyebrow">NEED HELP?</p><h2>Frequently Asked Questions</h2><p>Ensure that your FAQs are regularly updated based on common customer queries and changes in your business operations.</p></div><div class="accordion">
@foreach([['How can I track my order?','Once your order has been processed and shipped, you will receive a confirmation email with a tracking number. You can use this tracking number to monitor the status and location of your package.'],['What is your return policy?',"We offer a hassle-free return policy. If you're not completely satisfied with your purchase, you can return it within 30 days for a full refund or exchange."],['Are product images accurate representations of the items?','Yes, we strive to provide accurate and high-quality images of our products. Colors may vary slightly due to differences in monitor settings.'],['How do I determine my size?','Please refer to our detailed size guide available on every product page. Measurements may vary slightly by style and fit.'],['What payment methods do you accept?','We accept major credit cards, PayPal, and other secure payment options displayed during checkout.']] as $i=>$faq)
<details {{ $i===0?'open':'' }}><summary><span>{{ $i+1 }}. {{ $faq[0] }}</span><b></b></summary><p>{{ $faq[1] }}</p></details>
@endforeach
</div></section>
@endsection
