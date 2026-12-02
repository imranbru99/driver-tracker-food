@extends('layouts.app')
@section('title', 'Crowndesk')
@section('meta_description', 'Driver Tracker Food is the operating desk Crowndesk uses in Shanghai for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Restaurant</p>
<h1>Driver Tracker Food</h1>
<p>Driver Tracker Food is the operating desk Crowndesk uses in Shanghai for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crowndesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crowndesk keeps</h2>
<p class="lede">These six books are the operating record for Driver Tracker Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Driver Tracker Food</h3><p>Ticket, Table, Covers, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Driver Tracker Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crowndesk</h3><p>Money record, Net, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Person, Hired, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Driver Tracker Food</h3><p>Supplier, Lead days, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crowndesk</h3><p>Entry, Closed, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crowndesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@driver-tracker-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@driver-tracker-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
