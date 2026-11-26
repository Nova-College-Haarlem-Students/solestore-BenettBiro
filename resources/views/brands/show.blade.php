
</body>
</html>
<x-layout title="Merk detail">
    <h1>{{ $brand->name }}</h1>
    <p>{{ $brand->description }}</p>
    <h2>Sneakers in dit merk</h2>

    @if($brand->sneakers->isEmpty())
        <p>Er zijn nog geen sneakers in dit merk.</p>
    @else
        <ul>
            @foreach($brand->sneakers as $sneaker)
                <li>
                    <a href="/sneakers/{{ $sneaker->id }}">{{ $sneaker->name }}</a>
                </li>
            @endforeach
        </ul>
    @endif
    <a href="/brands">Terug naar alle merken</a>
</x-layout>