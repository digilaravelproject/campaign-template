@extends('veena.layout')
@section('title','Contact — Veena Theme Fashion')
@section('content')
@include('veena.partials.breadcrumb',['title'=>'Contact'])
<section class="contact-page page-width reveal"><form class="contact-form"><div class="form-row"><label>Name<input type="text" name="name"></label><label>Email*<input type="email" name="email" required></label></div><label>Phone*<input type="tel" name="phone" required></label><label>Message<textarea name="message" rows="6"></textarea></label><button class="button dark" type="submit">Send</button></form><aside><p class="eyebrow">CONTACT US</p><h2>Got Questions?</h2><p>If you’d like to learn more about us and our products, contact us!</p><h3>Contact Info</h3><a href="tel:1234567890">123 456 7890</a><a href="mailto:demo@demo.com">demo@demo.com</a><h3>Follow us:</h3><div class="socials contact-socials"><a href="https://facebook.com">f</a><a href="https://instagram.com">◎</a><a href="https://youtube.com">▶</a><a href="https://tiktok.com">♪</a></div></aside></section>
@endsection
