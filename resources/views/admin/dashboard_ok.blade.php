<!DOCTYPE html>
<html>
<head>
    <title>Unified Dashboard</title>
</head>
<body>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p>Role(s): {{ auth()->user()->getRoleNames()->join(', ') }}</p>

    {{-- Super Admin Section --}}
    @role('super_admin')
        <hr>
        <h2>Super Admin Tools</h2>
        <ul>
            <li><a href="#">Manage All Schools</a></li>
            <li><a href="#">Manage Global Users</a></li>
            <li><a href="#">System Settings</a></li>
        </ul>
    @endrole

    {{-- School Admin Section --}}
    @role('school_admin')
        <hr>
        <h2>School Admin Section</h2>
        <ul>
            <li><a href="#">Manage Team</a></li>
            <li><a href="#">Manage Pages</a></li>
            <li>School: {{ auth()->user()->school->name ?? 'N/A' }}</li>
        </ul>
    @endrole

    {{-- Editor Section --}}
    @role('editor')
        <hr>
        <h2>Team Member Tools</h2>
        <ul>
            @can('edit_pages')
                <li><a href="#">Edit Content</a></li>
            @endcan
            @can('view_pages')
                <li><a href="#">View Pages</a></li>
            @endcan
        </ul>
    @endrole

    <hr>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
