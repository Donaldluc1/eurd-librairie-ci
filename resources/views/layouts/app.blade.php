<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Librairie EURD Côte d\'Ivoire')</title>
    <meta name="description" content="@yield('description', 'Découvrez les livres et uniformes de l\'Église Universelle du Royaume de Dieu en Côte d\'Ivoire')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#1e40af">
    <link rel="manifest" href="/manifest.json">
</head>
<body class="bg-gray-50" x-data="cartData()">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">E</span>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900">EURD Librairie</div>
                            <div class="text-xs text-gray-500">Côte d'Ivoire</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">Accueil</a>
                    <a href="{{ route('books') }}" class="text-gray-700 hover:text-blue-600 font-medium">Livres</a>
                    <a href="{{ route('uniforms') }}" class="text-gray-700 hover:text-blue-600 font-medium">Uniformes</a>
                </div>

                <!-- User Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 8H19"></path>
                        </svg>
                        <span x-show="cartCount > 0" 
                              x-text="cartCount" 
                              class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                        </span>
                    </a>

                    <!-- User Menu -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" 
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Dashboard Admin
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">Connexion</a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 text-gray-600" x-data="{ open: false }" @click="open = !open">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 pt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 pt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto py-12 px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">EURD Librairie</h3>
                    <p class="text-gray-300 text-sm">
                        Découvrez nos livres spirituels et uniformes pour tous les groupes de l'Église Universelle du Royaume de Dieu.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Navigation</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Accueil</a></li>
                        <li><a href="{{ route('books') }}" class="text-gray-300 hover:text-white">Livres</a></li>
                        <li><a href="{{ route('uniforms') }}" class="text-gray-300 hover:text-white">Uniformes</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Groupes</h4>
                    <ul class="space-y-2 text-sm">
                        <li><span class="text-gray-300">FJU - Force Jeune Universelle</span></li>
                        <li><span class="text-gray-300">TFTEEN - Adolescents</span></li>
                        <li><span class="text-gray-300">EVG - Évangélisation</span></li>
                        <li><span class="text-gray-300">CALEB - Troisième âge</span></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <div class="text-gray-300 text-sm">
                        <p>Abidjan, Côte d'Ivoire</p>
                        <p class="mt-2">Pour toute question, contactez votre église locale.</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Église Universelle du Royaume de Dieu - Côte d'Ivoire. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Données Alpine.js pour le panier
        function cartData() {
            return {
                cartCount: {{ \App\Models\Cart::where('session_id', session()->getId())->sum('quantity') ?? 0 }},
                
                // Méthode pour mettre à jour le compteur
                updateCartCount(newCount) {
                    this.cartCount = newCount;
                }
            }
        }

        // Fonction globale pour ajouter au panier
        window.addToCart = function(articleId, size = null, quantity = 1) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            if (!csrfToken) {
                showNotification('Erreur technique, veuillez recharger la page', 'error');
                return;
            }

            // Désactiver le bouton temporairement
            const button = event.target;
            const originalText = button.innerHTML;
            button.disabled = true;
            button.innerHTML = 'Ajout...';

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    article_id: articleId,
                    quantity: quantity,
                    size: size
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour le compteur Alpine.js
                    const app = document.querySelector('[x-data]');
                    if (app && app.__x) {
                        app.__x.$data.updateCartCount(data.cart_count);
                    }
                    
                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                showNotification('Une erreur est survenue lors de l\'ajout au panier', 'error');
            })
            .finally(() => {
                // Réactiver le bouton
                button.disabled = false;
                button.innerHTML = originalText;
            });
        };

        // Fonction pour afficher les notifications
        window.showNotification = function(message, type = 'success') {
            // Supprimer les notifications existantes
            document.querySelectorAll('.notification').forEach(n => n.remove());
            
            const notification = document.createElement('div');
            notification.className = `notification fixed top-4 right-4 px-6 py-3 rounded-lg text-white z-50 transform translate-x-full transition-all duration-300 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animation d'entrée
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Supprimer après 4 secondes
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        };

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des formulaires avec confirmation
            document.querySelectorAll('form[data-confirm]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    const message = form.getAttribute('data-confirm');
                    if (!confirm(message)) {
                        e.preventDefault();
                    }
                });
            });

            // Auto-hide des messages flash
            document.querySelectorAll('.alert, .flash-message').forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>
