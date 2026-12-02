<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

@if($errors->any())
    <div>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ url('/login') }}" method="POST">
    @csrf

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ old('email') }}" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>
</form>

<br>

<a href="{{ route('register') }}">Create an account</a>

</body>
</html>
