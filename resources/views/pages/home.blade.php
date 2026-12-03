@extends('layouts.app')
@section('title', 'Northhouse')
@section('meta_description', 'Northhouse\'s Production Order Manager is the manufacturing record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Manufacturing</p>
<h1>Production Order Manager</h1>
<p>Northhouse\'s Production Order Manager is the manufacturing record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northhouse keeps</h2>
<p class="lede">These six books are the operating record for Production Order Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Order Manager</h3><p>Work order, Batch, Good quantity, Scrap</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Order Manager</h3><p>Account, Contact, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northhouse</h3><p>Money record, Paid, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Active, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Order Manager</h3><p>Item, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northhouse</h3><p>Owner, File reference, Minutes, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@production-order-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@production-order-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
