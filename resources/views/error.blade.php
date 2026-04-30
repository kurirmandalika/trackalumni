<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
</head>
<body>
    <h2>{{ $title ?? 'Error' }}</h2>
    <p>{{ $message ?? 'Terjadi kesalahan.' }}</p>

    @if(!empty($detail))
        <pre>{{ $detail }}</pre>
    @endif
</body>
</html>