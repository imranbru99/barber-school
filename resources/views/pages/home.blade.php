@extends('layouts.app')

@section('title', 'Clipwright Barber Academy')
@section('meta_description', 'Detroit fade labs, shop-floor clinics, and board coaching on one stack — apprentices get chair time, staff get clipper kits and tuition tracked.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clipwright<br>Barber Academy</h1>
        <p>Detroit fade labs, shop-floor clinics, and board coaching on one stack — apprentices get chair time, staff get clipper kits and tuition tracked.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Apply for a seat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View barber programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clipwright delivers barbering fundamentals, advanced fade labs, hot towel shave clinics, shop-floor apprenticeships, board exam prep, and business-of-barbering workshops across Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['barbering-fundamentals','Barbering Fundamentals','Cutting, sanitation, and consult skills.','https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-fade-lab','Advanced Fade Lab','Blend and taper stations with scoring.','https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80'],
                ['board-exam-prep','Board Exam Prep','Timed practical coaching before exam day.','https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why apprentices choose Clipwright</h2>
        <p class="lede">Barber school built like a real shop — chair bookings, sanitation logs, and instructors who score the fade, not just the attendance sheet.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chair time that counts</h3>
                <p>Clinic guests book into student chairs so hours are real.</p>
            </div>
            <div class="panel">
                <h3>Fade lab reps</h3>
                <p>Structured stations for blends, tapers, and line-ups with feedback sheets.</p>
            </div>
            <div class="panel">
                <h3>Tools inventoried</h3>
                <p>Clippers, guards, and cape packs stay assigned to each enrollment.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clipwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Active apprentices</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>54</strong> Chair kits</div>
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
