<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - ASYART.MERCH</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="flex flex-col lg:flex-row min-h-screen">

        <!-- LEFT: BANNER & NAVIGATION -->
        <div class="w-full lg:w-1/2 h-auto relative bg-cover bg-center p-6 lg:p-12 flex flex-col justify-between shrink-0 lg:sticky lg:top-0 lg:max-h-screen"
            style="background-image: url('{{ asset('images/login.jpg') }}');">

            <div class="absolute inset-0 bg-black/40"></div>

            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ url('/') }}"
                    class="text-xl lg:text-2xl font-serif font-bold text-white tracking-widest uppercase hover:opacity-80 transition">
                    ASYART.MERCH
                </a>

                <a href="{{ url('/') }}"
                    class="text-xs text-white bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded backdrop-blur-sm transition">
                    ← Back to Shop
                </a>
            </div>

            <div class="relative z-10 text-white max-w-lg space-y-6 my-auto lg:my-12">
                <div class="space-y-2">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-serif italic leading-tight">
                        Order History
                    </h2>

                    <p class="text-xs lg:text-sm text-gray-200 opacity-90 leading-relaxed">
                        Track your past purchases, view delivery statuses, and check detailed item summaries.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-4 space-y-2 text-xs">

                    <a href="{{ route('profile.edit') }}"
                        class="block text-gray-200 hover:text-white hover:bg-white/10 px-3 py-2 rounded transition">
                        Account details
                    </a>

                    <a href="{{ route('profile.orders') }}"
                        class="block font-semibold text-white bg-white/20 px-3 py-2 rounded transition">
                        ✓ Orders
                    </a>

                    <a href="{{ route('profile.addresses') }}"
                        class="block text-gray-200 hover:text-white hover:bg-white/10 px-3 py-2 rounded transition">
                        Addresses
                    </a>

                    <div class="pt-2 border-t border-white/20">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left text-red-300 hover:text-red-200 px-3 py-2 rounded transition">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-[10px] text-gray-300">
                &copy; 2026 ASYART.MERCH. All rights reserved.
            </div>
        </div>

        <!-- RIGHT: ORDER HISTORY -->
        <div class="w-full lg:w-1/2 flex flex-col justify-between p-6 md:p-12 bg-white overflow-y-auto">

            <div class="w-full max-w-xl mx-auto space-y-8">

                <div class="pb-4 border-b border-gray-100">
                    <h3 class="text-2xl font-serif font-medium">Order history</h3>
                    <p class="text-xs text-gray-500">
                        View and track all your completed or ongoing orders
                    </p>
                </div>

                @php
                    $ratedOrderIds = $ratedOrderIds ?? [];

                    $isTestMode = app()->environment(['local', 'testing'])
                        && request()->boolean('test_rating');
                @endphp

                <div class="space-y-6">

                    @forelse ($orders as $index => $order)

                        @php
                            $statusText = $order->status ?? 'Processing';

                            $normalizedStatus = strtolower(str_replace(['_', '-'], ' ', $statusText));

                            $isFinishedOrder = in_array($normalizedStatus, [
                                'completed',
                                'delivered',
                                'selesai',
                            ]);

                            $isAlreadyRated =
                                in_array($order->id, $ratedOrderIds) ||
                                (bool) ($order->is_rated ?? false) ||
                                !empty($order->rating) ||
                                !empty($order->review);

                            // Mode testing hanya aktif di local/testing.
                            if ($isTestMode) {
                                if ($index === 0) {
                                    $statusText = 'Completed';
                                    $isFinishedOrder = true;
                                    $isAlreadyRated = true;
                                } elseif ($index === 1) {
                                    $statusText = 'Completed';
                                    $isFinishedOrder = true;
                                    $isAlreadyRated = false;
                                }
                            }

                            // Ambil produk pertama dari relasi items.
                            $firstItem = $order->items->first();

                            $targetProductId = $firstItem->product_id
                                ?? $firstItem->product?->id
                                ?? 0;

                            // URL untuk membuat rating.
                            $createRatingUrl = \Illuminate\Support\Facades\Route::has('product.reviews')
                                ? route('product.reviews', ['id' => $targetProductId])
                                : url('/products/' . $targetProductId . '/reviews');

                            // URL untuk mengedit rating.
                            if (\Illuminate\Support\Facades\Route::has('orders.rating.edit')) {
                                $editRatingUrl = route('orders.rating.edit', ['id' => $order->id]);
                            } elseif (\Illuminate\Support\Facades\Route::has('profile.orders.rating.edit')) {
                                $editRatingUrl = route('profile.orders.rating.edit', ['id' => $order->id]);
                            } else {
                                $editRatingUrl = url('/profile/orders/' . $order->id . '/rating/edit');
                            }
                        @endphp

                        <div class="border border-gray-200 rounded-lg p-5 space-y-4 shadow-sm bg-white">

                            <!-- ORDER HEADER -->
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3 text-xs">

                                <div>
                                    <h4 class="font-bold text-gray-900">
                                        Order #ASY-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </h4>

                                    <p class="text-[10px] text-gray-400">
                                        Placed {{ optional($order->created_at)->format('d M Y') ?? '-' }}
                                    </p>
                                </div>

                                <span class="text-[10px] font-semibold px-2.5 py-1 rounded
                                    {{ $isFinishedOrder ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $statusText }}
                                </span>

                            </div>

                            <!-- ORDER ITEMS -->
                            <div class="space-y-3">

                                @foreach ($order->items as $item)

                                    <div class="flex items-center justify-between text-xs">

                                        <div class="flex items-center gap-3">

                                            @php
                                                $image = $item->product?->images?->first();
                                            @endphp

                                            @if ($image)
                                                <img src="{{ asset($image->image_path) }}"
                                                    alt="{{ $item->product_name }}"
                                                    class="w-12 h-12 object-cover rounded border border-gray-200 flex-shrink-0">
                                            @else
                                                <div class="w-12 h-12 bg-gray-100 rounded border border-gray-200 flex-shrink-0"></div>
                                            @endif

                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    {{ $item->product_name }}
                                                </p>

                                                <p class="text-[10px] text-gray-400">
                                                    {{ $item->color ?? '-' }}
                                                    ·
                                                    {{ $item->size ?? '-' }}
                                                    ·
                                                    Qty {{ $item->quantity }}
                                                </p>
                                            </div>

                                        </div>

                                        <span class="font-semibold text-gray-900">
                                            Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                            <!-- ORDER FOOTER -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-gray-100 text-xs">

                                <div class="flex flex-wrap items-center gap-3">

                                    <a href="{{ route('profile.order.detail', $order->id) }}"
                                        class="hover:underline font-medium text-black">
                                        View details →
                                    </a>

                                    @if (!$isFinishedOrder)

                                        <span class="text-[11px] text-gray-400">
                                            Bisa di-rating setelah pesanan selesai
                                        </span>

                                    @elseif ($isAlreadyRated)

                                        <a href="{{ $editRatingUrl }}"
                                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-800 hover:bg-gray-100 transition">
                                            Edit Rating Anda
                                        </a>

                                    @else

                                        <a href="{{ $createRatingUrl }}"
                                            class="inline-flex items-center rounded-md bg-black px-3 py-1.5 text-[11px] font-medium text-white hover:bg-gray-800 transition">
                                            Rating Pesanan Anda
                                        </a>

                                    @endif

                                </div>

                                <div class="text-right">
                                    <span class="text-[10px] text-gray-400">Total</span>

                                    <span class="font-bold text-gray-900 ml-1">
                                        Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                    </span>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-16 border border-gray-200 rounded-lg">

                            <p class="text-sm text-gray-500">
                                You haven't placed any orders yet.
                            </p>

                            <a href="{{ route('home') }}"
                                class="inline-block mt-4 text-xs font-semibold text-black underline">
                                Start Shopping
                            </a>

                        </div>

                    @endforelse

                    <!-- PAGINATION -->
                    @if ($orders->hasPages())
                        <div class="pt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

</body>
</html>
