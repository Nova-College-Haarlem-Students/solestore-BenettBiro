<!DOCTYPE html>
<html lang="en">
<x-layout title="Brands overview">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Sneakers</title>

    </head>

    <body>
        <h1>Sneakers overview </h1>

        @if($sneakers->isEmpty())
            <p>No Sneakers found.</p>
        @else
            <div class="categories-list">
                @foreach($sneakers as $sneaker)
                    <div class="category-item">

                        <h2>
                            <a href="/sneakers/{{ $sneaker->id }}">{{ $sneaker->name }}</a>
                        </h2>
                        <p>{{  $sneaker->description }}</p>
                        <p>{{  $sneaker->price}}</p>
                        <p>{{  $sneaker->size}}</p>
                        <p>{{  $sneaker->material}}</p>
                        <p>{{  $sneaker->color}}</p>

                    </div>
                @endforeach
            </div>
        @endif
    </body>
</x-layout>