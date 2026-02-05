<x-app-layout>
    <div class="home-page">
        @php
            $categories = ['Fashion','Electronics','Home','Beauty','Books','Sports'];
            
            $categoryIcons = [
                'Fashion' => '👗',
                'Electronics' => '📱',
                'Home' => '🏠',
                'Beauty' => '💄',
                'Books' => '📚',
                'Sports' => '⚽',
            ];

            $features = [
                ['Quality Guaranteed','Verified products only'],
                ['Fast Delivery','Tracked shipping'],
                ['Secure Payments','Protected checkout'],
                ['24/7 Support','Always here to help'],
            ];
        @endphp

        <!-- HERO -->
        <section class="home-hero">
            <div class="home-container">
                <div class="home-hero-grid">
                    <div class="home-hero-copy">
                        <div class="home-hero-kicker">Shop deals across thousands of products</div>
                        <h1 class="home-hero-title">Everything you need, delivered fast</h1>
                        <p class="home-hero-subtitle">Discover quality products, secure checkout, and delivery you can rely on.</p>

                        <div class="home-hero-actions">
                            <a class="home-btn home-btn-primary" href="{{ route('products.index') }}">Shop deals</a>
                            @guest
                                <a class="home-btn home-btn-ghost" href="{{ route('login') }}">Sign in</a>
                            @else
                                <a class="home-btn home-btn-ghost" href="{{ route('dashboard') }}">Your account</a>
                            @endguest
                        </div>
                    </div>

                    <div class="home-hero-slider" data-home-slider>
                        <div class="home-slide is-active" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Today’s highlight</div>
                                <div class="home-slide-title">Up to 70% off select items</div>
                                <div class="home-slide-text">Limited-time offers on trending products.</div>
                                <a class="home-btn home-btn-secondary" href="{{ route('products.index') }}">Browse deals</a>
                            </div>
                        </div>
                        <div class="home-slide" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Fast delivery</div>
                                <div class="home-slide-title">Get your order quickly</div>
                                <div class="home-slide-text">Shop with confidence and track every order.</div>
                                <a class="home-btn home-btn-secondary" href="{{ route('products.index') }}">Shop now</a>
                            </div>
                        </div>
                        <div class="home-slide" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Secure checkout</div>
                                <div class="home-slide-title">Pay safely in seconds</div>
                                <div class="home-slide-text">Protected payments and easy returns.</div>
                                <a class="home-btn home-btn-secondary" href="{{ route('products.index') }}">Start shopping</a>
                            </div>
                        </div>

                        <button class="home-slider-btn home-slider-btn-prev" type="button" data-home-slider-prev aria-label="Previous slide">‹</button>
                        <button class="home-slider-btn home-slider-btn-next" type="button" data-home-slider-next aria-label="Next slide">›</button>

                        <div class="home-slider-dots" data-home-slider-dots></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CATEGORIES -->
        <section class="home-section">
            <div class="home-container">
                <div class="home-section-head">
                    <h2 class="home-section-title">Shop by category</h2>
                    <a class="home-section-link" href="{{ route('products.index') }}">See all</a>
                </div>

                <div class="home-category-grid">
                    @foreach ($categories as $category)
                        <a class="home-category" href="{{ route('products.index', ['category' => $category]) }}">
                            <div aria-hidden="true" style="font-size: 2.5rem; line-height: 1;">{{ $categoryIcons[$category] ?? '' }}</div>
                            <div class="home-category-name">{{ $category }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FEATURED PRODUCTS -->
        <section class="home-section">
            <div class="home-container">
                <div class="home-section-head">
                    <h2 class="home-section-title">Featured products</h2>
                    <a class="home-section-link" href="{{ route('products.index') }}">Shop all</a>
                </div>

                <div class="home-product-grid">
                    @foreach ($featuredProducts as $product)
                        <a class="home-product" href="{{ route('products.show', $product) }}">
                            <div class="home-product-image">
                                <img src="{{ $product->image_url ?: asset('images/logo.jpg') }}" alt="{{ $product->name }}">
                            </div>
                            <div class="home-product-body">
                                <div class="home-product-name">{{ $product->name }}</div>
                                <div class="home-product-price">${{ number_format((float) $product->price, 2) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- FEATURES -->
        <section class="home-section">
            <div class="home-container">
                <div class="home-section-head">
                    <h2 class="home-section-title">Why customers choose us</h2>
                </div>

                <div class="home-feature-grid">
                    @foreach ($features as [$title, $desc])
                        <div class="home-feature">
                            <div class="home-feature-title">{{ $title }}</div>
                            <div class="home-feature-desc">{{ $desc }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="home-cta">
            <div class="home-container">
                <div class="home-cta-card">
                    <div class="home-cta-copy">
                        <div class="home-cta-title">Get a better shopping experience</div>
                        <div class="home-cta-text">Sign in to track orders, save favorites, and checkout faster.</div>
                    </div>

                    <div class="home-cta-actions">
                        @guest
                            <a class="home-btn home-btn-primary" href="{{ route('login') }}">Sign in</a>
                            <a class="home-btn home-btn-outline" href="{{ route('register') }}">Create account</a>
                        @else
                            <a class="home-btn home-btn-primary" href="{{ route('dashboard') }}">Go to dashboard</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <!-- NEWSLETTER -->
        <section class="home-section">
            <div class="home-container">
                <div class="home-newsletter">
                    <div class="home-newsletter-title">Deal alerts</div>
                    <div class="home-newsletter-text">Exclusive discounts. No spam.</div>

                    <form class="home-newsletter-form">
                        <input class="home-input" type="email" placeholder="Email address" required>
                        <button class="home-btn home-btn-secondary" type="submit">Subscribe</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
