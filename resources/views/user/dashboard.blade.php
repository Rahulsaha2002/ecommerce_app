@extends('layouts.user')

@section('title', 'User Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
@endpush

@section('content')
<div class="container user-dashboard py-4">
    <div class="row g-4 mb-4">
        <div class="col-12">
            <section class="card border-0 user-dashboard__hero">
                <div class="card-body p-4 p-lg-5 d-flex flex-column flex-lg-row justify-content-between gap-4">
                    <div>
                        <span class="user-dashboard__eyebrow">DayNight Member Area</span>
                        <h1 class="user-dashboard__title" id="dashboardGreeting" data-username="{{ Auth::user()->name ?? 'User' }}">Good evening, {{ Auth::user()->name ?? 'User' }}</h1>
                        <p class="user-dashboard__subtitle mb-0">Track orders, manage your cart, and keep your account in sync.</p>
                    </div>
                    <div class="card user-dashboard__clock">
                        <div class="card-body">
                            <span class="user-dashboard__clock-label">Current time</span>
                            <strong id="dashboardClock">--:--:--</strong>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/user-dashboard.js') }}"></script>
@endpush
