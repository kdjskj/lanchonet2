@extends('frontend.layout')

@section('title', 'Início - ' . ($settings->site_name ?? 'Lanchonete'))

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg p-6 mb-8 text-center overflow-hidden">
    @if($settings->cover_image)
    <img src="{{ Storage::url($settings->cover_image) }}" alt="Capa" class="absolute inset-0 w-full h-full object-cover opacity-30">
    @endif
    <div class="relative z-10">
        @if($settings->profile_image)
        <img src="{{ Storage::url($settings->profile_image) }}" alt="Perfil" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-white shadow-lg">
        @endif
        <h1 class="text-2xl md:text-3xl font-bold mb-2">
            Bem-vindo à {{ $settings->site_name ?? 'Lanchonete' }}!
        </h1>
        <p class="text-red-100 mb-4">
            Os melhores lanches da cidade, entregues na sua casa!
        </p>
        
        <div class="bg-yellow-500 text-yellow-900 px-4 py-2 rounded-lg inline-block">
            <i class="fas fa-clock mr-2"></i>
            {{ $opening_message }}
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="flex flex-col md:flex-row gap-6">
    <!-- Sidebar for Categories and Featured Products -->
    <div class="md:w-1/4 bg-white rounded-lg shadow-md p-4">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Categorias</h3>
        <ul class="space-y-2">
            @foreach($categories as $category)
                <li>
                    <a href="#category-{{ $category->id }}" class="text-gray-600 hover:text-red-600 transition-colors block py-1">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>

        @if($featuredProducts->count() > 0)
        <h3 class="text-lg font-bold text-gray-800 mt-6 mb-4">Destaques</h3>
        <div class="space-y-4">
            @foreach($featuredProducts as $product)
            <div class="flex items-center space-x-3">
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded-md">
                <div>
                    <h4 class="font-semibold text-gray-800">{{ $product->name }}</h4>
                    <p class="text-red-600 font-bold">R$ {{ number_format($product->base_price, 2, ",", ".") }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Products List -->
    <div class="md:w-3/4">
        @foreach($categories as $category)
        <div class="mb-8" id="category-{{ $category->id }}">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-utensils mr-2 text-red-600"></i>
                {{ $category->name }}
            </h2>
            
            @if($category->products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($category->products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
                    @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                         class="w-full h-32 object-cover">
                    @else
                    <div class="w-full h-32 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                    </div>
                    @endif
                    
                    <div class="p-3 flex-grow flex flex-col justify-between">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-semibold text-gray-800 text-base">{{ $product->name }}</h3>
                            @if($product->promotion)
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-2">
                                PROMOÇÃO
                            </span>
                            @endif
                        </div>
                        
                        @if($product->description)
                        <p class="text-gray-600 text-xs mb-2 line-clamp-2">{{ $product->description }}</p>
                        @endif
                        
                        <div class="flex justify-between items-center mt-auto">
                            <span class="text-lg font-bold text-red-600">
                                R$ {{ number_format($product->base_price, 2, ",", ".") }}
                            </span>
                            
                            <div class="flex space-x-1">
                                <a href="{{ route("product.show", $product->id) }}" 
                                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs transition-colors">
                                    <i class="fas fa-eye mr-1"></i>
                                    Ver
                                </a>
                                
                                <button onclick="quickAddToCart({{ $product->id }})" 
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-xs transition-colors">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-utensils text-4xl mb-4"></i>
                <p>Nenhum produto disponível nesta categoria.</p>
            </div>
            @endif
        </div>
        @endforeach

        @if($categories->count() == 0)
        <div class="text-center py-12">
            <i class="fas fa-store text-6xl text-gray-300 mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-600 mb-2">Em breve!</h2>
            <p class="text-gray-500">Estamos preparando nosso cardápio para você.</p>
        </div>
        @endif
    </div>
</div>

<!-- Floating WhatsApp Button -->
@if($settings && $settings->whatsapp_phone)
<a href="https://wa.me/{{ $settings->whatsapp_phone }}" target="_blank"
   class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition-colors z-40">
    <i class="fab fa-whatsapp text-2xl"></i>
</a>
@endif
@endsection

@section('scripts')
<script>
function quickAddToCart(productId) {
    // Para adição rápida, vamos direto para a página do produto
    window.location.href = `/produto/${productId}`;
}
</script>
@endsection

