<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>
    <h1>Laravel URL Shortener</h1>

    <form action="{{ route('shorten') }}" method="POST">
    @csrf
    <input type="url" name="url" placeholder="Enter your URL" required>
    <button type="submit">Shorten</button>
</form>

@if(session('shortUrl'))
    <p>Short URL: <a href="{{ session('shortUrl') }}">{{ session('shortUrl') }}</a></p>
@endif

  
</body>
</html>
