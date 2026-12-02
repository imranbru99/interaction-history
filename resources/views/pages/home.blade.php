@extends('layouts.app')

@section('title', 'Touchlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Touchlog</h1>
        <p>Touchlog is one interaction: the channel, the person, and what was agreed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Touches</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Interaction History record.</li><li><strong>Channel</strong> — stored on each Interaction History record.</li><li><strong>Date</strong> — stored on each Interaction History record.</li><li><strong>Agreed</strong> — stored on each Interaction History record.</li></ul>
    </div>
</section>
@endsection
