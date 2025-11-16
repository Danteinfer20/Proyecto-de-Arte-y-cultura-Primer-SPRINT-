<footer class="footer">
    <!-- Main Footer -->
    <div class="footer-main">
        <div class="container">
            <!-- Company Info -->
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo - Arte y Cultura Popayán" class="logo-image">
                    <strong>ArtePayán</strong>
                </div>
                <p class="footer-description">
                    Promoviendo y preservando la riqueza cultural y artística de Popayán, la Ciudad Blanca de Colombia.
                </p>
                <div class="footer-stats">
                    <div class="stat">
                        <strong>1,063+</strong>
                        <span>Registros Culturales</span>
                    </div>
                    <div class="stat">
                        <strong>22</strong>
                        <span>Categorías</span>
                    </div>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Facebook" title="Síguenos en Facebook">
                        @include('icons.social-facebook')
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram" title="Síguenos en Instagram">
                        @include('icons.social-instagram')
                    </a>
                    <a href="#" class="social-link" aria-label="TikTok" title="Síguenos en TikTok">
                        @include('icons.social-tiktok')
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube" title="Síguenos en YouTube">
                        @include('icons.social-youtube')
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Explorar</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">@include('icons.home') Inicio</a></li>
                    <li><a href="{{ route('events.index') }}">@include('icons.events') Eventos</a></li>
                    <li><a href="{{ route('products.index') }}">@include('icons.products') Artesanías</a></li>
                    <li><a href="{{ route('posts.index') }}">@include('icons.blog') Blog Cultural</a></li>
                    <li><a href="{{ route('about') }}">@include('icons.about') Nosotros</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div class="footer-section">
                <h3>Categorías</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('events.index') }}?categoria=musica">@include('icons.music') Música en Vivo</a></li>
                    <li><a href="{{ route('events.index') }}?categoria=teatro">@include('icons.theater') Teatro y Danza</a></li>
                    <li><a href="{{ route('events.index') }}?categoria=artes-visuales">@include('icons.art') Artes Visuales</a></li>
                    <li><a href="{{ route('events.index') }}?categoria=gastronomia">@include('icons.food') Gastronomía</a></li>
                    <li><a href="{{ route('events.index') }}?categoria=tradiciones">@include('icons.tradition') Tradiciones</a></li>
                </ul>
            </div>

            <!-- Contact & Newsletter -->
            <div class="footer-section">
                <h3>Contacto</h3>
                <div class="contact-info">
                    <p>@include('icons.location') Popayán, Cauca, Colombia</p>
                    <p>@include('icons.phone') +57 (2) 123 4567</p>
                    <p>@include('icons.email') hola@artepayan.com</p>
                </div>
                
                <div class="newsletter">
                    <h4>@include('icons.newsletter') Newsletter Cultural</h4>
                    <p>Recibe noticias sobre eventos y tradiciones de Popayán</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="tu@email.com" required>
                        <button type="submit">@include('icons.send') Suscribirse</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Footer -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <p>&copy; 2024 ArtePayán. Todos los derechos reservados. | @include('icons.heritage') Patrimonio Cultural de Popayán</p>
                <div class="footer-bottom-links">
                    <a href="{{ route('terms') }}">@include('icons.terms') Términos</a>
                    <a href="{{ route('privacy') }}">@include('icons.privacy') Privacidad</a>
                    <a href="{{ route('sitemap') }}">@include('icons.sitemap') Mapa</a>
                </div>
            </div>
        </div>
    </div>
</footer>