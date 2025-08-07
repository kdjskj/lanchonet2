<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lanchonete Delivery')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .cart-count {
            animation: bounce 0.3s ease-in-out;
        }
        @keyframes bounce {
            0%, 20%, 60%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            80% { transform: translateY(-5px); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-red-600 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <a href="{{ route("home") }}" class="text-xl font-bold flex items-center">
                        @if($settings->site_logo)
                            <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name ?? 'Lanchonete' }}" class="h-8 mr-2">
                        @else
                            <i class="fas fa-hamburger mr-2"></i>
                        @endif
                        {{ $settings->site_name ?? 'Lanchonete' }}
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Carrinho -->
                    <a href="{{ route('cart.index') }}" class="relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-yellow-400 text-red-600 text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center cart-count">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                    
                    <!-- WhatsApp -->
                    @if(isset($settings) && $settings->whatsapp_phone)
                    <a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank" class="text-green-400 hover:text-green-300">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-4">
                <h3 class="text-lg font-semibold mb-2">{{ $settings->site_name ?? 'Lanchonete' }}</h3>
                @if(isset($settings) && $settings->opening_hours)
                <p class="text-gray-300">
                    <i class="fas fa-clock mr-2"></i>
                    {{ $settings->opening_hours }}
                </p>
                @endif
            </div>
            
            @if(isset($settings) && $settings->whatsapp_phone)
            <div class="mb-4">
                <a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank" 
                   class="inline-flex items-center bg-green-600 hover:bg-green-700 px-6 py-3 rounded-lg transition-colors">
                    <i class="fab fa-whatsapp mr-2"></i>
                    Fazer Pedido pelo WhatsApp
                </a>
            </div>
            @endif
            
            <p class="text-gray-400 text-sm">
                © {{ date('Y') }} {{ $settings->site_name ?? 'Lanchonete' }}. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Função para atualizar contador do carrinho
        function updateCartCount() {
            fetch('/carrinho/count')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('cart-count').textContent = data.count;
                    document.getElementById('cart-count').classList.add('cart-count');
                    setTimeout(() => {
                        document.getElementById('cart-count').classList.remove('cart-count');
                    }, 300);
                });
        }

        // Função para adicionar ao carrinho
        function addToCart(productId, formData) {
            fetch('/carrinho/adicionar', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    ...formData
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartCount();
                    alert('Produto adicionado ao carrinho!');
                } else {
                    alert('Erro ao adicionar produto ao carrinho.');
                }
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>

