@extends('layouts.app')
@section('title', 'Marrowworks')
@section('meta_description', 'Staff Scheduler Restaurant is the operating desk Marrowworks uses in Hanoi for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Restaurant</p>
<h1>Staff Scheduler Restaurant</h1>
<p>Staff Scheduler Restaurant is the operating desk Marrowworks uses in Hanoi for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowworks keeps</h2>
<p class="lede">These six books are the operating record for Staff Scheduler Restaurant. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Scheduler Restaurant</h3><p>Ticket, Table, Covers, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Scheduler Restaurant</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowworks</h3><p>Money record, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Scheduler Restaurant</h3><p>Supplier, Pack quantity, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowworks</h3><p>Entry, Owner, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-scheduler-restaurant.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-scheduler-restaurant.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
