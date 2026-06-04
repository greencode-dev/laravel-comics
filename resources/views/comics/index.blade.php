@extends('layouts.app')

@section('content')

@include('partials.jumbotron')

<section id="current-series">
    <div class="container">
        <h2 class="current-series-label">Current Series</h2>
        <div class="comics-grid"> 
            @foreach($comics as $comic)
            <x-comic-card :comic="$comic"/>
            @endforeach
        </div>
        <div class="load-more"> 
            <button>Load More</button>
        </div>
    </div>
</section>

@endsection
            