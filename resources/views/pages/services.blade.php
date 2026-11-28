@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestgrove offers infant care, toddler rooms, preschool readiness, extended day, summer enrichment, and parent workshops across Portland Metro.</p>
        <div class="grid-3">
            @foreach([
                ['infant-care','Infant Care','https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1600&q=80'],
                ['toddler-room','Toddler Room','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['preschool-readiness','Preschool Readiness','https://images.unsplash.com/photo-1567057419565-6710bb3c826b?auto=format&fit=crop&w=1600&q=80'],
                ['extended-day','Extended Day','https://images.unsplash.com/photo-1596464716127-f2a82984de30?auto=format&fit=crop&w=1600&q=80'],
                ['summer-enrichment','Summer Enrichment','https://images.unsplash.com/photo-1544776193-352d25ca82cd?auto=format&fit=crop&w=1600&q=80'],
                ['parent-workshop','Parent Workshop','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
