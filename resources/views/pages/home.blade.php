@extends('layouts.app')
@section('title', 'Lanternworks')
@section('meta_description', 'For restaurant in Bangkok, Lanternworks uses Delivery Order Tracker instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Restaurant</p>
<h1>Delivery Order Tracker</h1>
<p>For restaurant in Bangkok, Lanternworks uses Delivery Order Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanternworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanternworks keeps</h2>
<p class="lede">These six books are the operating record for Delivery Order Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Delivery Order Tracker</h3><p>Stop, Route, Window start, Proof captured</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Delivery Order Tracker</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternworks</h3><p>Money record, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Person, Hourly rate, Phone, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Delivery Order Tracker</h3><p>Supplier, Pack quantity, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternworks</h3><p>Entry, Owner, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanternworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@delivery-order-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@delivery-order-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
