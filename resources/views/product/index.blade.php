<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .product-card {
            transition: all 0.3s ease;
            background: linear-gradient(145deg, #3b3e75 0%, #4c51b5 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: 0.5s;
        }

        .product-card:hover::before {
            left: 100%;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(99, 102, 241, 0.5);
        }

        .product-title {
            background: linear-gradient(90deg, #ffffff, #93c5fd);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
        }

        .view-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .view-btn:hover {
            transform: scale(1.15) rotate(5deg);
            background: rgba(99, 102, 241, 0.8);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.5);
        }

        .price-tag {
            background: linear-gradient(90deg, #10b981, #34d399);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            display: inline-block;
            margin-top: 0.5rem;
            box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);
        }

        .category-badge {
            background: rgba(99, 102, 241, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
        }

        .date-badge {
            color: #cbd5e1;
            font-size: 0.875rem;
        }

        .product-description {
            color: #e2e8f0;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .header-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            border-bottom: 1px solid rgba(99, 102, 241, 0.3);
        }

        .nav-btn {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: white;
            transition: 0.3s;
        }

        .nav-btn:hover::after {
            left: 0;
        }

        .footer-gradient {
            background: linear-gradient(135deg, #1e1b4b 0%, #1e293b 100%);
            border-top: 1px solid rgba(99, 102, 241, 0.3);
        }

        .social-icon {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .social-icon:hover {
            transform: translateY(-3px);
            background: rgba(99, 102, 241, 0.8);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .pagination-btn {
            transition: all 0.3s ease;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .pagination-btn:hover {
            background: rgba(99, 102, 241, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .logo-icon {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .logo-icon:hover {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(99, 102, 241, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0);
            }
        }

        .main-title {
            background: linear-gradient(90deg, #ffffff, #93c5fd, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .welcome-text {
            color: #cbd5e1;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body class="min-h-screen">

    <!-- Header -->
    <header class="header-gradient shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="logo-icon p-3 rounded-xl transition-all duration-300">
                        <i class="fas fa-store text-white text-xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white tracking-tight">Ma Boutique</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex items-center space-x-4">
                    <a href="/dashboard" 
                       class="nav-btn bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-6 py-2.5 rounded-lg font-medium flex items-center space-x-2 shadow-lg">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/logout" 
                       class="nav-btn bg-gradient-to-r from-indigo-800 to-indigo-900 hover:from-indigo-900 hover:to-indigo-950 text-white px-6 py-2.5 rounded-lg font-medium flex items-center space-x-2 shadow-lg">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </nav>

            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold main-title mb-4">Nos Produits</h2>
            <p class="welcome-text text-lg max-w-2xl mx-auto">
                Découvrez notre sélection exclusive de produits. Ma boutique vous accueille avec plaisir, bonne visite !
            </p>
        </div>

        <!-- SECTION PRODUITS -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($products as $product)
            <div class="product-card rounded-2xl overflow-hidden shadow-lg">

                <!-- Bouton Voir -->
                <a href="/product/{{ $product->id }}" 
                   class="absolute top-4 right-4 view-btn rounded-full p-3 z-10"
                   title="Voir le produit">
                    <i class="fas fa-eye"></i>
                </a>

                <!-- Contenu produit -->
                <div class="p-6">

                    <h3 class="text-xl font-bold product-title mb-3">
                        {{ $product->title }}
                    </h3>

                    <p class="product-description mb-4">
                        {{ Str::limit($product->description, 100) }}
                    </p>

                    <div class="price-tag">
                        {{ number_format($product->price, 2, ',', ' ') }} €
                    </div>

                    <div class="flex justify-between items-center text-sm pt-4 mt-4 border-t border-gray-600">
                        <span class="category-badge">
                            {{ $product->category->title }}
                        </span>
                        
                    </div>

                </div>
            </div>
            @endforeach

        </div>

        <!-- Pagination -->
        <div class="flex justify-center items-center space-x-4 mt-12">
           
        </div>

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
                    <a href="#" class="social-icon text-white hover:text-white">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-icon text-white hover:text-white">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="social-icon text-white hover:text-white">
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