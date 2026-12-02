@extends('layouts.app')

@section('title', 'Pickone')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Pickone</h1>
        <p>Pickone stores a list you were choosing from, the pick, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Picks</a>
        </div>
        <ul><li><strong>List</strong> — stored on each Random Generator record.</li><li><strong>Options</strong> — stored on each Random Generator record.</li><li><strong>Picked</strong> — stored on each Random Generator record.</li><li><strong>Date</strong> — stored on each Random Generator record.</li></ul>
    </div>
</section>
@endsection
