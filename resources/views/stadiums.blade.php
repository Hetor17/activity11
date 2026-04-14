@extends('layout')

@section('title', 'Stadiums')

@section('content')
    <h1>Shrines of Legends</h1>
    <p>Explore the stadiums that have marked the history of the beautiful game.</p>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; background-color: #fff;">
            <img src="{{ asset('images/old_trafford.jpg') }}" alt="Old Trafford" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 15px;">
            <h3 style="color: #DA291C;">Old Trafford</h3>
            <p>Known as "The Theatre of Dreams," it is the legendary home of Manchester United and one of the most iconic venues in world football.</p>
        </div>

        <div style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; background-color: #fff;">
            <img src="{{ asset('images/azteca.jpg') }}" alt="Estadio Azteca" style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px; margin-bottom: 15px;">
            <h3 style="color: #DA291C;">Estadio Azteca</h3>
            <p>Known as "The Colossus of Saint Ursula" in Mexico, it is the only stadium to have hosted two World Cup finals (1970 and 1986).</p>
        </div>
    </div>
@endsection