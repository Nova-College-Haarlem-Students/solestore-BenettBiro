<x-layout title="reviews overzicht">
    <h1>Reviews overzicht</h1>

    @if($reviews->isEmpty())
        <p>Geen <Ri:viewport></Ri:viewport>
            <Ri:d></Ri:d>eviews gevonden.
        </p>
    @else
        @foreach($reviews as $review)
            <div>
                <h2>
                    <a href="/reviews/{{ $review->id }}">{{ $review->name }}</a>
                </h2>
                <p>Rating:{{ $review->rating }}</p>
                 <p> Product: {{ $review->sneaker->name ?? 'Onbekend' }}</p>
                 <p>Gebruiker: {{ $review->user->name ?? 'Onbekend' }}</p>
                <p> Comment: {{ $review->comment }}</p>
              
               
            </div>
        @endforeach
    @endif
</x-layout>