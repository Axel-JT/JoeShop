<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} - Ma Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .product-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            background: linear-gradient(145deg, #2d2d4d 0%, #3b3e75 100%);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .product-image {
            transition: transform 0.5s ease;
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
        }

        .product-image:hover {
            transform: scale(1.05);
        }

        .product-title {
            background: linear-gradient(90deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .price-badge {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .category-badge {
            background: rgba(99, 102, 241, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.5rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0.875rem 2rem;
            font-weight: 600;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            cursor: pointer;
            border: none;
            outline: none;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .action-btn:focus {
            outline: 2px solid rgba(99, 102, 241, 0.5);
            outline-offset: 2px;
        }

        .buy-btn {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
        }

        .buy-btn:hover {
            background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .description-box {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }

        .spec-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 0.75rem;
            padding: 1.25rem;
            border-left: 4px solid #6366f1;
            transition: all 0.3s ease;
        }

        .spec-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .header-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            border-bottom: 1px solid rgba(99, 102, 241, 0.3);
        }

        .footer-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #1e293b 100%);
            border-top: 1px solid rgba(99, 102, 241, 0.3);
        }

        .social-icon {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
        }

        .social-icon:hover {
            transform: translateY(-3px) scale(1.1);
            background: rgba(99, 102, 241, 0.8);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .logo-icon {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .breadcrumb {
            color: #94a3b8;
            font-size: 0.875rem;
        }

        .breadcrumb a {
            color: #cbd5e1;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb a:hover {
            color: #93c5fd;
        }

        .product-card {
            transition: all 0.3s ease;
            background: linear-gradient(145deg, rgba(59, 62, 117, 0.5), rgba(76, 81, 181, 0.5));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            backdrop-filter: blur(10px);
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Styles pour les garanties */
        .guarantee-item {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 0.75rem;
            padding: 1.25rem 1rem;
            text-align: center;
        }

        .guarantee-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
        }

        /* Amélioration de la section prix */
        .price-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .original-price {
            color: #94a3b8;
            font-size: 1.5rem;
            text-decoration: line-through;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .product-title {
                font-size: 1.75rem;
            }
            
            .price-badge {
                font-size: 1.25rem;
                padding: 0.5rem 1.5rem;
            }
            
            .action-btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.875rem;
            }
            
            .grid-cols-2, .grid-cols-4 {
                grid-template-columns: 1fr !important;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1e293b;
        }

        ::-webkit-scrollbar-thumb {
            background: #4c51b5;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }

        .cart-form {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .quantity-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem;
            border-radius: 0.5rem;
            width: 80px;
            text-align: center;
        }

        .quantity-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }
    </style>
</head>

<body class="min-h-screen">

    <!-- Header -->
    <header class="header-gradient shadow-xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <a href="/" class="logo-icon p-3 rounded-xl transition-all duration-300 inline-flex">
                        <i class="fas fa-store text-white text-xl"></i>
                    </a>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Ma Boutique</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex items-center space-x-4">
                    <a href="/dashboard" 
                       class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-6 py-2.5 rounded-lg font-medium flex items-center space-x-2 shadow-lg transition-all duration-300">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/logout" 
                       class="bg-gradient-to-r from-indigo-800 to-indigo-900 hover:from-indigo-900 hover:to-indigo-950 text-white px-6 py-2.5 rounded-lg font-medium flex items-center space-x-2 shadow-lg transition-all duration-300">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </nav>

            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="breadcrumb flex items-center space-x-2 flex-wrap">
                <li>
                    <a href="/" class="flex items-center space-x-2">
                        <i class="fas fa-home"></i>
                        <span>Accueil</span>
                    </a>
                </li>
                <li><i class="fas fa-chevron-right text-gray-500 text-xs"></i></li>
                <li>
                    <a href="/product" class="flex items-center space-x-2">
                        <i class="fas fa-box"></i>
                        <span>Produits</span>
                    </a>
                </li>
                <li><i class="fas fa-chevron-right text-gray-500 text-xs"></i></li>
                <li class="text-indigo-300 font-medium truncate max-w-[200px] md:max-w-none">
                    {{ $product->title }}
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Image du produit -->
            <div class="product-image-container">
                <div class="relative">
                    @if($product->image)
                        <img src="{{ $product->image }}" 
                             alt="{{ $product->title }}" 
                             class="product-image">
                    @else
                        <div class="w-full h-96 flex items-center justify-center rounded-lg bg-gradient-to-br from-indigo-900/50 to-purple-900/50">
                            <i class="fas fa-box-open text-8xl text-indigo-500/50"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informations du produit -->
            <div class="space-y-8">
                <!-- Titre et catégorie -->
                <div>
                    <h1 class="product-title text-3xl md:text-4xl font-bold mb-4">
                        {{ $product->title }}
                    </h1>
                    
                    <div class="flex items-center flex-wrap gap-3 mb-6">
                        <span class="category-badge">
                            <i class="fas fa-tag"></i>
                            {{ $product->category->title }}
                        </span>
                    </div>
                </div>

                <!-- Prix -->
                <div class="space-y-2">
                    <div class="price-container">
                        @if($product->discount_price)
                            <span class="price-badge text-3xl">
                                {{ number_format($product->discount_price, 2, ',', ' ') }} €
                            </span>
                            <span class="original-price">
                                {{ number_format($product->price, 2, ',', ' ') }} €
                            </span>
                        @else
                            <span class="price-badge text-3xl">
                                {{ number_format($product->price, 2, ',', ' ') }} €
                            </span>
                        @endif
                    </div>
                    
                    @if($product->tax_included)
                        <p class="text-gray-400 text-sm flex items-center gap-2">
                            <i class="fas fa-receipt"></i>
                            TVA incluse
                        </p>
                    @endif
                </div>

                <!-- Description -->
                <div class="description-box">
                    <h3 class="text-xl font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-align-left mr-3 text-indigo-400"></i>
                        Description
                    </h3>
                    <div class="text-gray-300 leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>

                <!-- Spécifications -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($product->brand)
                        <div class="spec-item">
                            <div class="flex items-center space-x-3">
                                <div class="text-indigo-400">
                                    <i class="fas fa-trademark text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Marque</p>
                                    <p class="text-white font-medium">{{ $product->brand }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($product->weight)
                        <div class="spec-item">
                            <div class="flex items-center space-x-3">
                                <div class="text-indigo-400">
                                    <i class="fas fa-weight text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Poids</p>
                                    <p class="text-white font-medium">{{ $product->weight }} kg</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($product->dimensions)
                        <div class="spec-item">
                            <div class="flex items-center space-x-3">
                                <div class="text-indigo-400">
                                    <i class="fas fa-ruler-combined text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-400">Dimensions</p>
                                    <p class="text-white font-medium">{{ $product->dimensions }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="spec-item">
                        <div class="flex items-center space-x-3">
                            <div class="text-indigo-400">
                                <i class="fas fa-calendar-alt text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-400">Ajouté le</p>
                                <p class="text-white font-medium">{{ $product->created_at }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    @auth 
                        <!-- Formulaire pour ajouter au panier -->
                        <form method="POST" action="{{ route('panier.add', $product) }}" class="cart-form">
                            @csrf
                            @method('POST')
                            <input type="number" 
                                   name="quantity" 
                                   value="1" 
                                   min="1" 
                                   class="quantity-input">
                            <button type="submit" class="action-btn buy-btn">
                                <i class="fas fa-shopping-cart"></i>
                                Ajouter au panier
                            </button>
                        </form>
                    @else
                        <a href="/login" class="action-btn buy-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            Connectez-vous pour acheter
                        </a>
                    @endauth
                    
                    <a href="{{ route('product.index') }}" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Retour aux produits
                    </a>
                </div>

                <!-- Garanties -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-8">
                    <div class="guarantee-item">
                        <i class="fas fa-shipping-fast text-2xl text-indigo-400 mb-2"></i>
                        <p class="text-sm text-gray-300">Livraison rapide</p>
                        <p class="text-xs text-gray-500 mt-1">24-48h</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-shield-alt text-2xl text-green-400 mb-2"></i>
                        <p class="text-sm text-gray-300">Garantie 2 ans</p>
                        <p class="text-xs text-gray-500 mt-1">Satisfait ou remboursé</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-exchange-alt text-2xl text-amber-400 mb-2"></i>
                        <p class="text-sm text-gray-300">Retour gratuit</p>
                        <p class="text-xs text-gray-500 mt-1">30 jours</p>
                    </div>
                    <div class="guarantee-item">
                        <i class="fas fa-lock text-2xl text-rose-400 mb-2"></i>
                        <p class="text-sm text-gray-300">Paiement sécurisé</p>
                        <p class="text-xs text-gray-500 mt-1">SSL 256-bit</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produits similaires -->
        @if(isset($relatedProducts) && count($relatedProducts) > 0)
        <div class="mt-16 pt-12 border-t border-gray-700">
            <h2 class="text-2xl font-bold text-white mb-8 flex items-center">
                <i class="fas fa-random mr-3 text-indigo-400"></i>
                Produits similaires
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    <a href="{{ route('product.show', $relatedProduct->id) }}" 
                       class="product-card p-6 group block transition-all duration-300">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white group-hover:text-indigo-300 transition-colors line-clamp-1">
                                {{ $relatedProduct->title }}
                            </h3>
                            <span class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">
                                {{ number_format($relatedProduct->price, 2, ',', ' ') }} €
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                            {{ Str::limit($relatedProduct->description, 80) }}
                        </p>
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-tag text-indigo-400"></i>
                                <span class="truncate">{{ $relatedProduct->category->title }}</span>
                            </span>
                            <span class="text-indigo-300 group-hover:text-indigo-200 transition-colors flex items-center gap-1">
                                Voir 
                                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="footer-gradient mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center mb-6 md:mb-0">
                    <div class="logo-icon p-2 rounded-lg mr-3">
                        <i class="fas fa-store text-white text-xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-white">Ma Boutique</h2>
                </div>

                <div class="flex space-x-4">
                    <a href="#" class="social-icon text-white">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-icon text-white">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="social-icon text-white">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-700 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; 2024 Ma Boutique. Tous droits réservés. | 
                    <a href="#" class="text-indigo-400 hover:text-indigo-300 transition">Mentions légales</a> | 
                    <a href="#" class="text-indigo-400 hover:text-indigo-300 transition">CGV</a>
                </p>
            </div>

        </div>
    </footer>

</body>
</html>