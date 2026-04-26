@extends("layouts.defaultLayout")

@php
 $comics = config("comics");   
@endphp

@section("contenuto")
    <div class="container px-5">
       <h1>Ciao sono la Homepage</h1>    
    </div>    

    <div class="container hero-section ">

    </div>

    <div class="bg-black p-5 d-flex flex-wrap">
        
        @foreach($comics as $comic)
        <div class="m-5">
            <x-card>
                <x-slot:title>{{$comic["title"]}}</x-slot>
                <x-slot:thumb>{{$comic["thumb"]}}</x-slot:thumb>
                <x-slot:series>{{$comic["series"]}}</x-slot:series>
            </x-card>
        </div>
        @endforeach

    </div>
@endsection
