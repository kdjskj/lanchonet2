@extends('frontend.layout')

@section('title', 'Finalizar Pedido - Lanchonete')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 flex items-center">
        <i class="fas fa-credit-card mr-3 text-red-600"></i>
        Finalizar Pedido
    </h1>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Formulário de Dados -->
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Dados Pessoais -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user mr-2 text-blue-600"></i>
                        Dados Pessoais
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nome Completo *
                            </label>
                            <input type="text" id="customer_name" name="customer_name" 
                                   value="{{ old('customer_name') }}" required
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="customer_whatsapp" class="block text-sm font-medium text-gray-700 mb-2">
                                WhatsApp *
                            </label>
                            <input type="tel" id="customer_whatsapp" name="customer_whatsapp" 
                                   value="{{ old('customer_whatsapp') }}" required
                                   placeholder="(11) 99999-9999"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                    </div>
                </div>

                <!-- Endereço de Entrega -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-map-marker-alt mr-2 text-green-600"></i>
                        Endereço de Entrega
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-2">
                                Endereço Completo *
                            </label>
                            <textarea id="customer_address" name="customer_address" rows="3" required
                                      placeholder="Rua, número, bairro, cidade"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">{{ old('customer_address') }}</textarea>
                        </div>
                        
                        <div>
                            <label for="customer_address_reference" class="block text-sm font-medium text-gray-700 mb-2">
                                Ponto de Referência
                            </label>
                            <input type="text" id="customer_address_reference" name="customer_address_reference" 
                                   value="{{ old('customer_address_reference') }}"
                                   placeholder="Ex: Próximo ao mercado, portão azul"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                    </div>
                </div>

                <!-- Forma de Pagamento -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-money-bill-wave mr-2 text-yellow-600"></i>
                        Forma de Pagamento
                    </h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="Dinheiro" 
                                   {{ old('payment_method') == 'Dinheiro' ? 'checked' : '' }}
                                   class="mr-3 text-red-600" onchange="toggleChangeField()">
                            <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                            <span>Dinheiro</span>
                        </label>
                        
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="PIX" 
                                   {{ old('payment_method') == 'PIX' ? 'checked' : '' }}
                                   class="mr-3 text-red-600" onchange="toggleChangeField()">
                            <i class="fas fa-qrcode mr-2 text-blue-600"></i>
                            <span>PIX</span>
                        </label>
                        
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="Cartão de Débito" 
                                   {{ old('payment_method') == 'Cartão de Débito' ? 'checked' : '' }}
                                   class="mr-3 text-red-600" onchange="toggleChangeField()">
                            <i class="fas fa-credit-card mr-2 text-purple-600"></i>
                            <span>Cartão de Débito</span>
                        </label>
                        
                        <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="Cartão de Crédito" 
                                   {{ old('payment_method') == 'Cartão de Crédito' ? 'checked' : '' }}
                                   class="mr-3 text-red-600" onchange="toggleChangeField()">
                            <i class="fas fa-credit-card mr-2 text-red-600"></i>
                            <span>Cartão de Crédito</span>
                        </label>
                    </div>
                    
                    <!-- Campo de Troco (apenas para dinheiro) -->
                    <div id="change-field" class="mt-4 hidden">
                        <label for="change_due" class="block text-sm font-medium text-gray-700 mb-2">
                            Troco para quanto?
                        </label>
                        <input type="number" id="change_due" name="change_due" 
                               value="{{ old('change_due') }}" step="0.01" min="0"
                               placeholder="0,00"
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    </div>
                </div>

                <!-- Botão de Finalizar -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <button type="submit" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-4 px-6 rounded-lg font-bold text-lg transition-colors">
                        <i class="fas fa-check mr-2"></i>
                        Confirmar Pedido
                    </button>
                </div>
            </form>
        </div>

        <!-- Resumo do Pedido -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-receipt mr-2 text-purple-600"></i>
                    Resumo do Pedido
                </h2>
                
                <div class="space-y-4 mb-6">
                    @foreach($cart as $item)
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800">{{ $item['product_name'] }}</h4>
                            
                            @if(!empty($item['variants']))
                            <div class="text-xs text-gray-600 mt-1">
                                @if(isset($item['variants']['flavor']))
                                <div>Sabor: {{ $item['variants']['flavor'] }}</div>
                                @endif
                                @if(isset($item['variants']['addons']) && count($item['variants']['addons']) > 0)
                                <div>Adicionais: {{ implode(', ', $item['variants']['addons']) }}</div>
                                @endif
                            </div>
                            @endif
                            
                            <div class="text-sm text-gray-600">
                                Qtd: {{ $item['quantity'] }} x R$ {{ number_format($item['price'], 2, ',', '.') }}
                            </div>
                        </div>
                        
                        <div class="text-right">
                            <span class="font-semibold text-gray-800">
                                R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center text-lg font-bold text-red-600">
                        <span>Total:</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('cart.index') }}" 
                       class="text-red-600 hover:text-red-700 text-sm">
                        <i class="fas fa-edit mr-1"></i>
                        Editar Carrinho
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleChangeField() {
    const changeField = document.getElementById('change-field');
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    
    if (paymentMethod && paymentMethod.value === 'Dinheiro') {
        changeField.classList.remove('hidden');
    } else {
        changeField.classList.add('hidden');
        document.getElementById('change_due').value = '';
    }
}

// Inicializar o campo de troco baseado na seleção atual
document.addEventListener('DOMContentLoaded', function() {
    toggleChangeField();
});
</script>
@endsection

