@extends('minimal.layout')

@section('title', 'Fabric And Size Guide — Voltix - Minimal')

@section('content')
    <div class="container" style="padding:2.4rem 0 7rem;">
        <div class="breadcrumbs_wrapper breadcrumbs--center" role="navigation" aria-label="breadcrumbs" style="padding:0 0 2rem;">
            <ol class="breadcrumbs__list" style="justify-content:center;">
                <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="{{ route('minimal.home') }}">Home</a></li>
                <li class="separator" aria-hidden="true">|</li>
                <li class="breadcrumbs__item"><span class="breadcrumbs__link" aria-current="page">Fabric And Size Guide</span></li>
            </ol>
        </div>

        <h1 class="h1" style="text-align:center;margin-bottom:3rem;">Fabric And Size Guide</h1>

        <div class="rte" style="max-width:110rem;margin:0 auto;">
            <div style="margin-bottom:4rem;text-align:center;">
                <img src="{{ \App\Support\MinimalCatalog::img('Triple_Power_Suits_in_Glass_Architecture.png') }}" alt="Fabric and Size Guide Banner" style="width:100%;max-height:54rem;object-fit:cover;border-radius:6px;margin-bottom:2rem;">
                <h2 class="h3">FABRIC &amp; SIZE GUIDE</h2>
                <p style="max-width:64rem;margin:0 auto;color:#5c6066;">We craft every piece with premium materials chosen for comfort, durability, and style. Use this guide to find your perfect fit and care for your garments with confidence.</p>
            </div>

            <div style="margin-bottom:5rem;">
                <h2 class="h4" style="border-bottom:2px solid #26292c;padding-bottom:0.8rem;margin-bottom:2rem;">OUR FABRICS</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(22rem,1fr));gap:2rem;">
                    @foreach ([
                        ['img' => '100-cotton-fabric.png', 'title' => '100% Cotton', 'desc' => 'Breathable, soft, and naturally hypoallergenic. Perfect for everyday wear.'],
                        ['img' => 'cotton-linen-blend.png', 'title' => 'Cotton-Linen Blend', 'desc' => 'Lightweight and airy with a relaxed drape. Ideal for warm seasons.'],
                        ['img' => 'premium-wool.png', 'title' => 'Premium Wool', 'desc' => 'Warm, structured, and long-lasting. A staple for tailored pieces.'],
                        ['img' => 'stretch-blend.png', 'title' => 'Stretch Blend', 'desc' => '4-way stretch for ease of movement. Keeps its shape wash after wash.'],
                    ] as $fab)
                        <div style="border:1px solid #e2e4ea;border-radius:6px;overflow:hidden;text-align:center;">
                            <img src="{{ \App\Support\MinimalCatalog::img($fab['img']) }}" alt="{{ $fab['title'] }}" style="width:100%;height:18rem;object-fit:cover;">
                            <div style="padding:1.6rem;">
                                <h4 style="margin-bottom:0.6rem;">{{ $fab['title'] }}</h4>
                                <p style="font-size:1.35rem;color:#5c6066;margin:0;">{{ $fab['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="margin-bottom:5rem;">
                <h2 class="h4" style="border-bottom:2px solid #26292c;padding-bottom:0.8rem;margin-bottom:2rem;">CARE INSTRUCTIONS</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(16rem,1fr));gap:1.4rem;">
                    @foreach ([
                        ['icon' => '🫧', 'text' => 'Machine wash cold on gentle cycle'],
                        ['icon' => '🚫', 'text' => 'Do not bleach or use harsh chemicals'],
                        ['icon' => '👕', 'text' => 'Tumble dry low or lay flat to dry'],
                        ['icon' => '🔥', 'text' => 'Iron on low heat, inside out'],
                        ['icon' => '🧴', 'text' => 'Use mild detergent, no softener on wool'],
                    ] as $ci)
                        <div style="background:#f3f3f6;border-radius:6px;padding:1.8rem;text-align:center;">
                            <div style="font-size:2.4rem;margin-bottom:0.8rem;">{{ $ci['icon'] }}</div>
                            <p style="font-size:1.35rem;margin:0;">{{ $ci['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div style="margin-bottom:5rem;">
                <h2 class="h4" style="border-bottom:2px solid #26292c;padding-bottom:0.8rem;margin-bottom:2rem;">HOW TO MEASURE</h2>
                <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:3rem;align-items:center;" class="minimal-contact-grid">
                    <img src="{{ \App\Support\MinimalCatalog::img('men-and-women-measurement-guide.png') }}" alt="How to Measure Guide" style="border:1px solid #e2e4ea;border-radius:6px;">
                    <ol>
                        <li><strong>Chest / Bust:</strong> Measure around the fullest part of your chest, keeping the tape parallel to the floor.</li>
                        <li><strong>Waist:</strong> Measure around your natural waistline, just above your belly button.</li>
                        <li><strong>Hips:</strong> Measure around the fullest part of your hips, about 8 inches below your waist.</li>
                        <li><strong>Shoulder:</strong> Measure from the edge of one shoulder to the other across the back.</li>
                        <li><strong>Inseam:</strong> Measure from the crotch seam to the bottom of the ankle.</li>
                    </ol>
                </div>
            </div>

            <div>
                <h2 class="h4" style="border-bottom:2px solid #26292c;padding-bottom:0.8rem;margin-bottom:2rem;">SIZE CHARTS</h2>
                <h3>Men's Sizes</h3>
                <table>
                    <thead><tr><th>Size</th><th>Chest (in)</th><th>Waist (in)</th><th>Hips (in)</th><th>Shoulder (in)</th><th>INT</th></tr></thead>
                    <tbody>
                        <tr><td>XS</td><td>34–35</td><td>28–29</td><td>34–35</td><td>16.5</td><td>XS</td></tr>
                        <tr><td>S</td><td>36–37</td><td>30–31</td><td>36–37</td><td>17</td><td>S</td></tr>
                        <tr><td>M</td><td>38–39</td><td>32–33</td><td>38–39</td><td>17.5</td><td>M</td></tr>
                        <tr><td>L</td><td>40–41</td><td>34–35</td><td>40–41</td><td>18</td><td>L</td></tr>
                        <tr><td>XL</td><td>42–43</td><td>36–37</td><td>42–43</td><td>18.5</td><td>XL</td></tr>
                        <tr><td>XXL</td><td>44–46</td><td>38–40</td><td>44–46</td><td>19</td><td>XXL</td></tr>
                    </tbody>
                </table>

                <h3>Women's Sizes</h3>
                <table>
                    <thead><tr><th>Size</th><th>Bust (in)</th><th>Waist (in)</th><th>Hips (in)</th><th>INT</th><th>US Size</th></tr></thead>
                    <tbody>
                        <tr><td>XS</td><td>32–33</td><td>24–25</td><td>34–35</td><td>XS</td><td>0–2</td></tr>
                        <tr><td>S</td><td>34–35</td><td>26–27</td><td>36–37</td><td>S</td><td>4–6</td></tr>
                        <tr><td>M</td><td>36–37</td><td>28–29</td><td>38–39</td><td>M</td><td>8–10</td></tr>
                        <tr><td>L</td><td>38–39</td><td>30–31</td><td>40–41</td><td>L</td><td>12–14</td></tr>
                        <tr><td>XL</td><td>40–41</td><td>32–33</td><td>42–43</td><td>XL</td><td>16–18</td></tr>
                        <tr><td>XXL</td><td>42–44</td><td>34–36</td><td>44–46</td><td>XXL</td><td>20–22</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
