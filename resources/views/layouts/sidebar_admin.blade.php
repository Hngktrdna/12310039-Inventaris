<div class="sidebar">
    <div class="sidebar-header">Menu</div>
    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
    <div class="section-label">Items Data</div>
    <a href="{{ route('admin.categories.index') }}"
        class="sub-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">Categories</a>
    <a href="{{ route('admin.items.index') }}"
        class="sub-link {{ request()->routeIs('admin.items*') ? 'active' : '' }}">Items</a>
    <div class="section-label">Accounts</div>
    <a href="{{ route('admin.users.index') }}"
        class="sub-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">Users</a>
</div>