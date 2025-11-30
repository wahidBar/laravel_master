<div class="sidebar p-3">
    <h4 class="fw-bold text-center mb-4">🧑‍💼 HR Dashboard</h4>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}">
        <i class="bi bi-building me-2"></i> Users
    </a>
    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard.*') ? 'active' : '' }}">
        <i class="bi bi-people me-2"></i> Roles
    </a>

    <hr class="text-white my-3">

    <p class="fw-semibold text-uppercase small mb-1">Reports</p>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-list-check me-2"></i> List Employee
    </a>
    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-bar-chart me-2"></i> Summary Status
    </a>
    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-diagram-3 me-2"></i> Status Per Department
    </a>

    <form action="{{ route('logout') }}" method="POST" class="text-center mt-3">
        @csrf
        <button class="btn btn-light btn-sm text-dark w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>
