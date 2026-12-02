@extends('layouts.app')
@section('title', 'Quarrylane')
@section('meta_description', 'Quarrylane keeps Retail Payroll on one screen so a retail team in Hanoi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Retail</p>
<h1>Retail Payroll</h1>
<p>Quarrylane keeps Retail Payroll on one screen so a retail team in Hanoi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrylane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrylane keeps</h2>
<p class="lede">These six books are the operating record for Retail Payroll. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Payroll</h3><p>Pay period, Worker, Hours, Deductions</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Payroll</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrylane</h3><p>Money record, Payer, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Payroll</h3><p>Supplier, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrylane</h3><p>Entry, Time, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrylane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-payroll.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-payroll.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
