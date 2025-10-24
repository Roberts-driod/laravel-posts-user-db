<!-- resources/views/posts/index.blade.php -->
{{-- resources/views/posts/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi Posti</title>
</head>
<body>

    <h1>Visi Posti</h1>

    <ul>
        {{-- Pārējie postu ieraksti no datubāzes --}}
        @foreach($posts as $post)
            <li><strong>{{ $post->title }}</strong>: {{ $post->content }}</li>
        @endforeach
    </ul>

</body>
</html>
