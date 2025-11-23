                    @role('admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.products')" :active="request()->routeIs('admin.products')">
                            {{ __('Products') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders')">
                            {{ __('Orders') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.sales-history')" :active="request()->routeIs('admin.sales-history')">
                            {{ __('Sales History') }}
                        </x-nav-link>
                    @endrole 