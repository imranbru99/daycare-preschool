@extends('layouts.app')

@section('title', 'Nestgrove Early Learning')
@section('meta_description', 'Portland daycare and preschool with room journals, allergy-aware kitchens, and parent-visible schedules — enrollments, ratios, and tuition tracked in one ERP from waitlist to kindergarten readiness.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nestgrove<br>Early Learning</h1>
        <p>Portland daycare and preschool with room journals, allergy-aware kitchens, and parent-visible schedules — enrollments, ratios, and tuition tracked in one ERP from waitlist to kindergarten readiness.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestgrove offers infant care, toddler rooms, preschool readiness, extended day, summer enrichment, and parent workshops across Portland Metro.</p>
        <div class="grid-3">
            @foreach([
                ['infant-care','Infant Care','Naps, feeds, and daily journals.','https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1600&q=80'],
                ['toddler-room','Toddler Room','Play-based exploration.','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['preschool-readiness','Preschool Readiness','Kindergarten-bridge skills.','https://images.unsplash.com/photo-1567057419565-6710bb3c826b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland families trust Nestgrove</h2>
        <p class="lede">A center that treats ratios, meals, and daily notes as one living record — not clipboard chaos at pickup.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Rooms with journals</h3>
                <p>Daily notes live on the child enrollment.</p>
            </div>
            <div class="panel">
                <h3>Allergy-aware kitchens</h3>
                <p>Meal plans and inventory stay linked.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tuition</h3>
                <p>Invoices, waitlists, and tours stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nestgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>94</strong> Enrolled children</div>
                    <div class="metric"><strong>$62k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>6</strong> Rooms</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
