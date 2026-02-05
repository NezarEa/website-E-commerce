<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="home-page">
        <?php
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
        ?>

        <!-- HERO -->
        <section class="home-hero">
            <div class="home-container">
                <div class="home-hero-grid">
                    <div class="home-hero-copy">
                        <div class="home-hero-kicker">Shop deals across thousands of products</div>
                        <h1 class="home-hero-title">Everything you need, delivered fast</h1>
                        <p class="home-hero-subtitle">Discover quality products, secure checkout, and delivery you can rely on.</p>

                        <div class="home-hero-actions">
                            <a class="home-btn home-btn-primary" href="<?php echo e(route('products.index')); ?>">Shop deals</a>
                            <?php if(auth()->guard()->guest()): ?>
                                <a class="home-btn home-btn-ghost" href="<?php echo e(route('login')); ?>">Sign in</a>
                            <?php else: ?>
                                <a class="home-btn home-btn-ghost" href="<?php echo e(route('dashboard')); ?>">Your account</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="home-hero-slider" data-home-slider>
                        <div class="home-slide is-active" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Today’s highlight</div>
                                <div class="home-slide-title">Up to 70% off select items</div>
                                <div class="home-slide-text">Limited-time offers on trending products.</div>
                                <a class="home-btn home-btn-secondary" href="<?php echo e(route('products.index')); ?>">Browse deals</a>
                            </div>
                        </div>
                        <div class="home-slide" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Fast delivery</div>
                                <div class="home-slide-title">Get your order quickly</div>
                                <div class="home-slide-text">Shop with confidence and track every order.</div>
                                <a class="home-btn home-btn-secondary" href="<?php echo e(route('products.index')); ?>">Shop now</a>
                            </div>
                        </div>
                        <div class="home-slide" data-home-slide>
                            <div class="home-slide-inner">
                                <div class="home-slide-eyebrow">Secure checkout</div>
                                <div class="home-slide-title">Pay safely in seconds</div>
                                <div class="home-slide-text">Protected payments and easy returns.</div>
                                <a class="home-btn home-btn-secondary" href="<?php echo e(route('products.index')); ?>">Start shopping</a>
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
                    <a class="home-section-link" href="<?php echo e(route('products.index')); ?>">See all</a>
                </div>

                <div class="home-category-grid">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="home-category" href="<?php echo e(route('products.index', ['category' => $category])); ?>">
                            <div aria-hidden="true" style="font-size: 2.5rem; line-height: 1;"><?php echo e($categoryIcons[$category] ?? ''); ?></div>
                            <div class="home-category-name"><?php echo e($category); ?></div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <!-- FEATURED PRODUCTS -->
        <section class="home-section">
            <div class="home-container">
                <div class="home-section-head">
                    <h2 class="home-section-title">Featured products</h2>
                    <a class="home-section-link" href="<?php echo e(route('products.index')); ?>">Shop all</a>
                </div>

                <div class="home-product-grid">
                    <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="home-product" href="<?php echo e(route('products.show', $product)); ?>">
                            <div class="home-product-image">
                                <img src="<?php echo e($product->image_url ?: asset('images/logo.jpg')); ?>" alt="<?php echo e($product->name); ?>">
                            </div>
                            <div class="home-product-body">
                                <div class="home-product-name"><?php echo e($product->name); ?></div>
                                <div class="home-product-price">$<?php echo e(number_format((float) $product->price, 2)); ?></div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="home-feature">
                            <div class="home-feature-title"><?php echo e($title); ?></div>
                            <div class="home-feature-desc"><?php echo e($desc); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <?php if(auth()->guard()->guest()): ?>
                            <a class="home-btn home-btn-primary" href="<?php echo e(route('login')); ?>">Sign in</a>
                            <a class="home-btn home-btn-outline" href="<?php echo e(route('register')); ?>">Create account</a>
                        <?php else: ?>
                            <a class="home-btn home-btn-primary" href="<?php echo e(route('dashboard')); ?>">Go to dashboard</a>
                        <?php endif; ?>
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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\nezar\Herd\saneyo-shop\resources\views/home.blade.php ENDPATH**/ ?>