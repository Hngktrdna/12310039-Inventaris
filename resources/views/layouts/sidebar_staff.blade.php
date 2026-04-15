<div class="sidebar">
    <div class="sidebar-header">Menu</div>

        <a href="{{ route('staff.dashboard') }}"
        class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">Dashboard</a>

    <div class="section-label">Items Data</div>
    <a href="{{ route('staff.items.index') }}"
        class="sub-link {{ request()->routeIs('staff.items*') ? 'active' : '' }}">Items</a>
    <a href="{{ route('staff.lending.index') }}"
        class="sub-link {{ request()->routeIs('staff.lending*') ? 'active' : '' }}">Lending</a>

    <div class="section-label">Accounts</div>
    <a href="{{ route('staff.users.edit') }}"
        class="sub-link {{ request()->routeIs('staff.users*') ? 'active' : '' }}">Users</a>
</div>