<x-layouts.app :title="__('Dashboard')">
    <div class="space-y-6 p-4">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h1>

        <div class="grid gap-4 md:grid-cols-2">
            <a
                href="{{ route('products.index') }}"
                class="block rounded-lg bg-blue-500 p-6 text-white hover:bg-blue-600"
            >
                View Products
            </a>
            <a
                href="{{ route('cart.index') }}"
                class="block rounded-lg bg-green-500 p-6 text-white hover:bg-green-600"
            >
                My Cart
            </a>
        </div>

        <div class="mt-6 grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern
                    class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern
                    class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern
                    class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>

        <div
            class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
    </div>
</x-layouts.app>
