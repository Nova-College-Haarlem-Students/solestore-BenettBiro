<x-layout title="Prijzen">
    <h1>Prijsoverzicht</h1>

    @if($prices->isEmpty())
        <p>Er zijn nog geen prijzen ingevoerd.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Prijs</th>
                    <th>Geldig vanaf</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prices as $price)
                    <tr>
                        <td>{{ $price->sneaker->name ?? 'Onbekend' }}</td>
                        <td>€ {{ number_format($price->price / 100, 2, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($price->in_effect_date)->format('d-m-Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layout>