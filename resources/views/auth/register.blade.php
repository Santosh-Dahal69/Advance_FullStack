<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h1>Register</h1>

@if($errors->any())
    <div>
        <strong>Please fix the following errors:</strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('/register') }}" method="POST">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email') }}" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="password_confirmation" required>
    <br><br>

    <button type="submit">Register</button>
</form>

<br>

<a href="{{ route('login') }}">Already have an account? Login</a>

</body>
</html>
