@extends('layouts.app')

@section('title', 'Chalkreach Teaching Abroad')
@section('meta_description', 'Austin teaching-abroad placements with school boards, credential windows, and housing holds on one chart - not a forum thread that loses your first classroom date.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Chalkreach<br>Teaching Abroad</h1>
        <p>Austin teaching-abroad placements with school boards, credential windows, and housing holds on one chart - not a forum thread that loses your first classroom date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a teaching intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse teaching-abroad services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Chalkreach provides school intakes, credential desks, housing matches, departure logistics, kit routing, and placement-week support across Austin teaching-abroad corridors.</p>
        <div class="grid-3">
            @foreach([
                ['school-intake','School Intake','Subjects and grades first.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['credential-desk','Credential Desk','Licenses before tickets.','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
                ['housing-match-desk','Housing Match Desk','Rooms through first classroom week.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin educators choose Chalkreach</h2>
        <p class="lede">A teaching abroad agency that treats school briefs, credential desks, and departure logistics as one continuum teachers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>School boards that stick</h3>
                <p>Grade bands and credential notes live with the intake.</p>
            </div>
            <div class="panel">
                <h3>Housing holds that do not drift</h3>
                <p>Orientation sits beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run teaching-abroad ops</h3>
                <p>Placements, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Chalkreach ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Teaching seats in pipeline</div>
                    <div class="metric"><strong>$590k</strong> Placement pipeline</div>
                    <div class="metric"><strong>13</strong> Open intake slots</div>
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
