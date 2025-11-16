@extends('layouts.app')

@section('title', 'Inicio - Arte y Cultura de Popayán')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                @include('icons.star')
                Eventos culturales esta semana
            </div>
            <h1 class="hero-title">
                Descubre la Magia de 
                <span class="highlight">Popayán</span>
            </h1>
            <p class="hero-subtitle">
                Donde el arte, la cultura y la tradición se encuentran en cada rincón de la Ciudad Blanca. 
                Explora más de 1,063 registros culturales únicos.
            </p>
            <div class="hero-actions">
                <a href="{{ route('events.index') }}" class="btn btn-primary">
                    @include('icons.events')
                    Explorar Eventos
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    @include('icons.products')
                    Ver Artesanías
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline">
                    @include('icons.about')
                    Conócenos
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <strong>{{ $featuredEvents->count() }}+</strong>
                    <span>Eventos Activos</span>
                </div>
                <div class="stat">
                    <strong>{{ $featuredProducts->count() }}+</strong>
                    <span>Artesanías Únicas</span>
                </div>
                <div class="stat">
                    <strong>{{ $categories->count() }}+</strong>
                    <span>Categorías</span>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="floating-card card-1">
                <div class="card-icon">@include('icons.theater')</div>
                <p>Teatro Colonial</p>
            </div>
            <div class="floating-card card-2">
                <div class="card-icon">@include('icons.products')</div>
                <p>Artesanías Locales</p>
            </div>
            <div class="floating-card card-3">
                <div class="card-icon">@include('icons.food')</div>
                <p>Gastronomía</p>
            </div>
            <div class="hero-image">
                @if(file_exists(public_path('images/hero-popayan.jpg')))
                    <img src="{{ asset('images/hero-popayan.jpg') }}" alt="Popayán Colonial - Ciudad Blanca" class="hero-main-image">
                @else
                    <div class="image-placeholder">
                        @include('icons.heritage')
                        <span>Imagen emblemática de Popayán</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Featured Events -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    @include('icons.events')
                    Eventos Destacados
                </h2>
                <p class="section-subtitle">No te pierdas los mejores eventos culturales de la ciudad</p>
                <a href="{{ route('events.index') }}" class="view-all">
                    Ver todos los eventos
                    @include('icons.arrow-right')
                </a>
            </div>
            
            <div class="events-grid">
                @forelse($featuredEvents as $event)
                <div class="event-card">
                    <div class="event-image">
                        @if(isset($event->featured_image) && $event->featured_image)
                            <img src="{{ Storage::exists($event->featured_image) ? Storage::url($event->featured_image) : $event->featured_image }}" 
                                 alt="{{ $event->title ?? 'Evento Cultural' }}" 
                                 loading="lazy">
                        @else
                            <div class="event-image-placeholder">
                                @include('icons.events')
                            </div>
                        @endif
                        <div class="event-date">
                            <span class="day">{{ $event->start_date->format('d') }}</span>
                            <span class="month">{{ $event->start_date->format('M') }}</span>
                        </div>
                        @if(($event->price ?? 0) > 0)
                            <div class="event-price">${{ number_format($event->price, 0) }}</div>
                        @else
                            <div class="event-price free">Gratis</div>
                        @endif
                    </div>
                    <div class="event-content">
                        <div class="event-category">
                            @include('icons.category')
                            {{ $event->category->name ?? ($event->post->category->name ?? 'Evento Cultural') }}
                        </div>
                        <h3 class="event-title">{{ $event->title ?? ($event->post->title ?? 'Evento Cultural') }}</h3>
                        <p class="event-description">
                            {{ Str::limit($event->short_description ?? $event->description ?? $event->post->description ?? 'Descubre este evento cultural en Popayán', 100) }}
                        </p>
                        <div class="event-meta">
                            <span class="location">
                                @include('icons.location')
                                {{ $event->location->name ?? ($event->post->location ?? 'Popayán, Colombia') }}
                            </span>
                            <span class="time">
                                @include('icons.clock')
                                {{ $event->start_date->format('h:i A') }}
                            </span>
                        </div>
                        <div class="event-actions">
                            @if(isset($event->id))
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm">
                                    Más Info
                                    @include('icons.arrow-right')
                                </a>
                            @else
                                <a href="{{ route('events.index') }}" class="btn btn-sm">
                                    Más Info
                                    @include('icons.arrow-right')
                                </a>
                            @endif
                            <button class="btn-icon" title="Guardar en favoritos">
                                @include('icons.heart')
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        @include('icons.events')
                    </div>
                    <h3>Próximamente nuevos eventos</h3>
                    <p>Estamos preparando una agenda cultural espectacular</p>
                    <div class="empty-actions">
                        <a href="{{ route('events.index') }}" class="btn btn-primary">Ver Eventos</a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section bg-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    @include('icons.products')
                    Artesanías Destacadas
                </h2>
                <p class="section-subtitle">Productos únicos creados por artesanos payaneses</p>
                <a href="{{ route('products.index') }}" class="view-all">
                    Ver todas las artesanías
                    @include('icons.arrow-right')
                </a>
            </div>
            
            <div class="products-grid">
                @forelse($featuredProducts as $product)
                <div class="product-card">
                    <div class="product-image">
                        @if($product->images->isNotEmpty() && isset($product->images->first()->image_path))
                            <img src="{{ Storage::exists($product->images->first()->image_path) ? Storage::url($product->images->first()->image_path) : $product->images->first()->image_path }}" 
                                 alt="{{ $product->name ?? 'Producto Artesanal' }}" 
                                 loading="lazy">
                        @elseif(isset($product->featured_image) && $product->featured_image)
                            <img src="{{ Storage::exists($product->featured_image) ? Storage::url($product->featured_image) : $product->featured_image }}" 
                                 alt="{{ $product->name ?? 'Producto Artesanal' }}" 
                                 loading="lazy">
                        @else
                            <div class="product-image-placeholder">
                                @include('icons.products')
                            </div>
                        @endif
                        @if(isset($product->compare_price) && $product->compare_price > $product->price)
                            <div class="product-discount">
                                -{{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}%
                            </div>
                        @endif
                        <button class="wishlist-btn" title="Agregar a favoritos">
                            @include('icons.heart')
                        </button>
                    </div>
                    <div class="product-content">
                        <div class="product-category">
                            @include('icons.category')
                            {{ $product->category->name ?? ($product->post->category->name ?? 'Artesanía') }}
                        </div>
                        <h3 class="product-title">{{ $product->name ?? ($product->post->title ?? 'Producto Artesanal') }}</h3>
                        <p class="product-description">
                            {{ Str::limit($product->short_description ?? $product->description ?? $product->post->description ?? 'Producto artesanal único de Popayán', 80) }}
                        </p>
                        <div class="product-price">
                            @if(isset($product->compare_price) && $product->compare_price > $product->price)
                                <span class="old-price">${{ number_format($product->compare_price, 0) }}</span>
                            @endif
                            <span class="current-price">${{ number_format($product->price ?? 0, 0) }}</span>
                        </div>
                        <div class="product-stock">
                            @if(($product->stock_quantity ?? 0) > 0)
                                <span class="in-stock">
                                    @include('icons.check')
                                    {{ $product->stock_quantity }} disponibles
                                </span>
                            @else
                                <span class="out-of-stock">
                                    @include('icons.close')
                                    Agotado
                                </span>
                            @endif
                        </div>
                        <div class="product-actions">
                            @if(($product->stock_quantity ?? 0) > 0)
                                <button class="btn btn-primary btn-sm">
                                    @include('icons.cart')
                                    Agregar
                                </button>
                            @endif
                            @if(isset($product->id))
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline btn-sm">
                                    @include('icons.eye')
                                    Ver
                                </a>
                            @else
                                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">
                                    @include('icons.eye')
                                    Ver
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        @include('icons.products')
                    </div>
                    <h3>Próximamente más artesanías</h3>
                    <p>Nuestros artesanos están creando productos únicos para ti</p>
                    <div class="empty-actions">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="categories-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    @include('icons.category')
                    Explora Categorías
                </h2>
                <p class="section-subtitle">Descubre todo lo que Popayán tiene para ofrecer</p>
            </div>
            
            <div class="categories-grid">
                @foreach($categories as $category)
                <a href="{{ route('events.index') }}?category={{ $category->slug ?? $category->name }}" class="category-card">
                    <div class="category-icon">
                        @if(isset($category->icon) && View::exists('icons.' . $category->icon))
                            @include('icons.' . $category->icon)
                        @else
                            @switch($category->type ?? 'event')
                                @case('event')
                                    @include('icons.events')
                                    @break
                                @case('product')
                                    @include('icons.products')
                                    @break
                                @case('post')
                                    @include('icons.blog')
                                    @break
                                @default
                                    @include('icons.category')
                            @endswitch
                        @endif
                    </div>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ Str::limit($category->description ?? 'Explora esta categoría cultural', 80) }}</p>
                    <span class="category-link">
                        Explorar
                        @include('icons.arrow-right')
                    </span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recent Posts -->
    <section class="blog-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    @include('icons.blog')
                    Últimas Publicaciones
                </h2>
                <p class="section-subtitle">Noticias y artículos sobre la cultura payanesa</p>
                <a href="{{ route('posts.index') }}" class="view-all">
                    Ver todos los artículos
                    @include('icons.arrow-right')
                </a>
            </div>
            
            <div class="blog-grid">
                @forelse($recentPosts as $post)
                <article class="blog-card">
                    <div class="blog-image">
                        @if(isset($post->featured_image) && $post->featured_image)
                            <img src="{{ Storage::exists($post->featured_image) ? Storage::url($post->featured_image) : $post->featured_image }}" 
                                 alt="{{ $post->title }}" 
                                 loading="lazy">
                        @else
                            <div class="blog-image-placeholder">
                                @include('icons.blog')
                            </div>
                        @endif
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="blog-date">
                                @include('icons.calendar')
                                {{ $post->published_at->format('M d, Y') }}
                            </span>
                            @if($post->category)
                            <span class="blog-category">
                                @include('icons.category')
                                {{ $post->category->name }}
                            </span>
                            @endif
                        </div>
                        <h3 class="blog-title">{{ $post->title }}</h3>
                        <p class="blog-excerpt">{{ Str::limit($post->excerpt ?? $post->content ?? 'Descubre más sobre la cultura de Popayán', 120) }}</p>
                        <div class="blog-stats">
                            <span>
                                @include('icons.eye')
                                {{ $post->view_count ?? 0 }} vistas
                            </span>
                            <span>
                                @include('icons.heart')
                                {{ $post->like_count ?? 0 }} likes
                            </span>
                        </div>
                        @if(isset($post->id))
                            <a href="{{ route('posts.show', $post->id) }}" class="blog-link">
                                Leer más
                                @include('icons.arrow-right')
                            </a>
                        @else
                            <a href="{{ route('posts.index') }}" class="blog-link">
                                Leer más
                                @include('icons.arrow-right')
                            </a>
                        @endif
                    </div>
                </article>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        @include('icons.blog')
                    </div>
                    <h3>Próximamente artículos culturales</h3>
                    <p>Estamos preparando contenido exclusivo sobre Popayán</p>
                    <div class="empty-actions">
                        <a href="{{ route('posts.index') }}" class="btn btn-primary">Ver Blog</a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>¿Eres Artesano o Gestor Cultural?</h2>
                <p>Únete a nuestra plataforma y promociona tus eventos y productos</p>
                <div class="cta-actions">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        @include('icons.user-plus')
                        Registrarse
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline">
                        @include('icons.info')
                        Saber más
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection