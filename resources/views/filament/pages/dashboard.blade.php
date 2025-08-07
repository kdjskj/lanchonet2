<x-filament-panels::page>
    <x-filament-widgets::widgets
        :data="$this->data"
        :widgets="[
            \Filament\Widgets\StatsOverviewWidget::class => [
                \Filament\Widgets\StatsOverviewWidget\Stat::make("Pedidos Hoje", $ordersToday)
                    ->description("Pedidos recebidos hoje")
                    ->color("primary"),
                \Filament\Widgets\StatsOverviewWidget\Stat::make("Total Clientes", $totalCustomers)
                    ->description("Número total de clientes")
                    ->color("success"),
                \Filament\Widgets\StatsOverviewWidget\Stat::make("Produtos Ativos", $activeProducts)
                    ->description("Produtos disponíveis no cardápio")
                    ->color("info"),
                \Filament\Widgets\StatsOverviewWidget\Stat::make("Pedidos Pendentes", $pendingOrders)
                    ->description("Pedidos aguardando ação")
                    ->color("warning"),
                \Filament\Widgets\StatsOverviewWidget\Stat::make("Pedidos Entregues", $deliveredOrders)
                    ->description("Pedidos finalizados com sucesso")
                    ->color("success"),
            ],
        ]"
    />

    @if ($newOrderSoundEnabled && $newOrderSoundFile)
        <audio id="new-order-audio" src="{{ $newOrderSoundFile }}" preload="auto"></audio>

        <script>
            let initialPendingOrders = {{ $pendingOrders }};

            setInterval(function() {
                @this.call('checkNewOrders').then(() => {
                    let currentPendingOrders = @this.get('pendingOrders');
                    if (currentPendingOrders > initialPendingOrders) {
                        document.getElementById('new-order-audio').play();
                    }
                    initialPendingOrders = currentPendingOrders;
                });
            }, 10000); // Check every 10 seconds
        </script>
    @endif
</x-filament-panels::page>


