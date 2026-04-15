<div class="topbar">
    <span><strong>Welcome Back, {{ auth()->user()->name }}</strong></span>
    <div class="flex user-info">
        <span class="ml-16">{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline ml-8">
            @csrf
            <button type="submit" class="btn btn-small">Logout</button>
        </form>
    </div>
</div>