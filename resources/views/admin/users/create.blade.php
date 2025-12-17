<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
</head>
<body>
    <h2>Super Admin: Create User</h2>

    @if (session('success'))
        <div style="color: green">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <label>Schools:</label><br>
        <select name="school" name="school" required>
            <option value="">Select a role</option>
            @foreach($schools as $school)
                <option value="{{ $school->name }}">{{ $school->name }}</option>
            @endforeach
        </select>

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="password_confirmation" required><br><br>

        <label>Assign Role:</label><br>
        <select name="role" required>
            <option value="">Select a role</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ $role->name }}</option>
            @endforeach
        </select><br><br>

        <label>Assign Permissions:</label><br>
        @foreach($permissions as $permission)
            <label>
                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                {{ $permission->name }}
            </label><br>
        @endforeach

        <br>
        <button type="submit">Create User</button>
    </form>
</body>
</html>
