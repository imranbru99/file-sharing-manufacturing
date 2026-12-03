@extends('layouts.app')
@section('title', 'Umberhouse')
@section('meta_description', 'Open Umberhouse when the plant in London needs File Sharing Manufacturing handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Manufacturing</p>
<h1>File Sharing Manufacturing</h1>
<p>Open Umberhouse when the plant in London needs File Sharing Manufacturing handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberhouse keeps</h2>
<p class="lede">These six books are the operating record for File Sharing Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>File Sharing Manufacturing</h3><p>Work order, Batch, Good quantity, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · File Sharing Manufacturing</h3><p>Account, Contact, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberhouse</h3><p>Payer, Issued, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Role title, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · File Sharing Manufacturing</h3><p>Item, Pack quantity, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberhouse</h3><p>Owner, Follow up, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@file-sharing-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@file-sharing-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
