@extends('layouts.app')
@section('title', 'Metroworks')
@section('meta_description', 'Open Metroworks when the shop in Warsaw needs Retail Growth Dashboard handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Retail</p>
<h1>Retail Growth Dashboard</h1>
<p>Open Metroworks when the shop in Warsaw needs Retail Growth Dashboard handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metroworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metroworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Growth Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Growth Dashboard</h3><p>Counter, SKU, Aisle, Floor note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Growth Dashboard</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metroworks</h3><p>Money record, Issued, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Person, Shift, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Growth Dashboard</h3><p>Supplier, Supplier SKU, Supplier contact, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metroworks</h3><p>Entry, Owner, Location, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metroworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-growth-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-growth-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
