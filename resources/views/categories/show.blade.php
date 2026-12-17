<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $sneaker->name }}</title>
</head>

<body>
    <h1>{{ $sneaker->name }}</h1>
    <p>Colorway: {{ $sneaker->colorway }}</p>
    <p>Releasejaar: {{ $sneaker->release_year }}</p>
    <p>Merk: <a href="/brands/{{ $sneaker->brand->id }}">{{ $sneaker->brand->name }}</a></p>
    <p>{{ $sneaker->description }}</p>

    <a href="/sneakers">← Terug naar alle sneakers</a>
</body>

</html>