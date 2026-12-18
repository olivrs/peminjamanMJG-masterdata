@php
    $user = Auth::user();
    $isStaff = $user && $user->isStaff();
    $isAdmin = $user && $user->isAdmin();
    $hal = $hal ?? '';
    $pendingCount = $jumlah_menunggu ?? 0;
@endphp

<div class="sidebar-section-title">Main Menu</div>

<a href="{{ route('dashboard') }}" class="sidebar-link {{ $hal === 'Dashboard' ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
    </div>
</a>

<a href="{{ route('rooms.availability') }}" class="sidebar-link {{ $hal === 'Room Availability' ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="far fa-calendar-alt"></i>
        <span>Room Availability</span>
    </div>
</a>

<a href="{{ route('bookings.index') }}" class="sidebar-link {{ in_array($hal, ['Room Bookings', 'Booking Report'], true) ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-list-ul"></i>
        <span>Room Bookings</span>
    </div>
    @if($isStaff)
    <span id="pending-request-badge" style="font-size:11px; background:#dc2626; color:#fff; padding:1px 6px; font-weight:600; {{ empty($pendingCount) ? 'display:none;' : '' }}">
        {{ $pendingCount }}
    </span>
    @endif
</a>

@if($isAdmin)
<div class="sidebar-section-title">Master Data</div>

<a href="{{ route('rooms.index') }}" class="sidebar-link {{ in_array($hal, ['Manage Rooms', 'Meeting Rooms'], true) ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-building"></i>
        <span>Rooms</span>
    </div>
</a>

<a href="{{ route('users.index') }}" class="sidebar-link {{ $hal === 'Manage User Accounts' ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-users"></i>
        <span>User Accounts</span>
    </div>
</a>
@endif

@if($isStaff)
<a href="{{ route('access.index') }}" class="sidebar-link {{ $hal === 'Room Access History' ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-history"></i>
        <span>Access History</span>
    </div>
</a>
@endif

<a href="{{ route('guide') }}" class="sidebar-link {{ str_contains($hal, 'Guide') ? 'active' : '' }}">
    <div class="sidebar-link-inner">
        <i class="fas fa-book"></i>
        <span>User Guide</span>
    </div>
</a>

@if($isStaff)
<script>
(function () {
    var badge = document.getElementById('pending-request-badge');
    if (!badge) return;
    window.setInterval(function () {
        fetch('{{ route('notifications.pending') }}', {credentials: 'same-origin'})
            .then(function (response) { return response.json(); })
            .then(function (data) {
                badge.textContent = data.jumlah;
                badge.style.display = data.jumlah > 0 ? '' : 'none';
            })
            .catch(function () {});
    }, 30000);
})();
</script>
@endif
