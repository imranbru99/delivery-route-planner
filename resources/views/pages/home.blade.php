@extends('layouts.app')
@section('title', 'Beacondesk')
@section('meta_description', 'Beacondesk in Busan: For restaurant in Busan, Beacondesk uses Delivery Route Planner instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Restaurant</p>
<h1>Delivery Route Planner</h1>
<p>Beacondesk in Busan: For restaurant in Busan, Beacondesk uses Delivery Route Planner instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beacondesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beacondesk keeps</h2>
<p class="lede">These six books are the operating record for Delivery Route Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Delivery Route Planner</h3><p>Stop, Route, Window start, Ticket</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Delivery Route Planner</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beacondesk</h3><p>Money record, Net, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Hired, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Delivery Route Planner</h3><p>Supplier, Lead days, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beacondesk</h3><p>Entry, Closed, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beacondesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@delivery-route-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@delivery-route-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
