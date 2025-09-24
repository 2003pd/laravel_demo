<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <form action="{{ route('user.update', $user->id) }}" method="POST">
        @csrf
        <label>Email:</label>
        <input type="email" name="email" value="{{ $user->email }}" required><br><br>

        <label>Password (leave blank if not changing):</label>
        <input type="password" name="password"><br><br>
        <input type="password" name="password_confirmation" placeholder="Confirm Password"><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
