<section class="categories-section section-pad" id="kategori">
    <div class="wrap">
        <div class="section-heading centered">
            <span class="eyebrow reveal">Sentra buah unggulan Aceh</span>
            <h2 class="section-title reveal">Jelajahi Sentra Buah <em>di Aceh</em></h2>
            <p class="section-description reveal">Kenali kekayaan hasil kebun dari berbagai daerah di Aceh. Temukan buah-buahan segar yang berasal dari sentra pertanian lokal.</p>
        </div>
        @php
            $marketCategories = [
                ['name' => 'Aceh Tengah', 'slug' => 'aceh-tengah', 'image' => asset('images/aceh-tengah-landmark.png'), 'tone' => 'tone-cream'],
                ['name' => 'Bener Meriah', 'slug' => 'bener-meriah', 'image' => asset('images/bener-meriah-landmark.png'), 'tone' => 'tone-sage'],
                ['name' => 'Aceh Tenggara', 'slug' => 'aceh-tenggara', 'image' => asset('images/aceh-tenggara-landmark.png'), 'tone' => 'tone-clay'],
                ['name' => 'Aceh Utara', 'slug' => 'aceh-utara', 'image' => asset('images/aceh-utara-landmark.png'), 'tone' => 'tone-sand'],
                ['name' => 'Aceh Besar', 'slug' => 'aceh-besar', 'image' => asset('images/aceh-besar-landmark.png'), 'tone' => 'tone-field'],
                ['name' => 'Pidie', 'slug' => 'pidie', 'image' => asset('images/pidie-landmark.png'), 'tone' => 'tone-green'],
            ];
        @endphp
        <div class="category-grid">
            @foreach ($marketCategories as $index => $category)
                <a class="category-card {{ $category['tone'] }} reveal" href="{{ route('products', ['sentra' => $category['slug']]) }}" style="--category-index: {{ $index }};">
                    <img src="{{ $category['image'] }}" alt="Sentra buah lokal {{ $category['name'] }}" loading="lazy">
                    <span class="category-shade"></span>
                    <span class="category-copy"><b>{{ $category['name'] }}</b></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
