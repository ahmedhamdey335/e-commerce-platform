@props(['product', 'eager' => false])

<article class="group relative bg-white dark:bg-gray-900 rounded-2xl shadow-sm hover:shadow-xl dark:shadow-none border border-gray-200/80 dark:border-gray-800 transition-all duration-200 overflow-hidden flex flex-col">
    <div class="relative aspect-[4/3] bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900 overflow-hidden flex items-center justify-center">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 width="480"
                 height="360"
                 @if($eager) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
                 class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-300" />
        @else
            <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 p-6 text-center">
                <svg class="w-12 h-12 mb-2 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="text-xs font-medium uppercase tracking-wider opacity-75">
                    {{ $product->categories->first()?->name ?? 'Product' }}
                </span>
            </div>
        @endif

        @if($product->stock <= 0)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-600 text-white">Sold out</span>
        @elseif($product->stock <= 5)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500 text-gray-950">Only {{ $product->stock }} left</span>
        @endif
    </div>

    <div class="p-5 flex-1 flex flex-col">
        @if($product->categories->isNotEmpty())
            <div class="mb-2 flex flex-wrap gap-1.5">
                @foreach($product->categories->take(2) as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                       class="relative z-10 inline-flex items-center rounded-full bg-indigo-50 dark:bg-indigo-950/60 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 transition-colors">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="flex justify-between items-start gap-3 mb-2">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white leading-snug line-clamp-2">
                <a href="{{ route('products.show', ['id' => $product->id]) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                    {{ $product->name }}
                </a>
            </h3>
            <span class="text-base font-bold text-indigo-600 dark:text-indigo-400 shrink-0">{{ $product->formatted_price }}</span>
        </div>

        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-5">{{ $product->description }}</p>

        <div class="mt-auto pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between gap-2">
            <span class="text-xs text-gray-600 dark:text-gray-400">
                @if($product->stock > 0)
                    <span class="text-emerald-700 dark:text-emerald-400 font-semibold">In stock</span> ({{ $product->stock }})
                @else
                    <span class="text-rose-600 dark:text-rose-400 font-semibold">Out of stock</span>
                @endif
            </span>

            @if(!auth()->check() || auth()->user()->isCustomer())
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-600 dark:hover:text-white text-xs font-semibold transition-colors disabled:opacity-40 disabled:cursor-not-allowed"
                            aria-label="Add {{ $product->name }} to cart"
                            {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Add
                    </button>
                </form>
            @else
                <a href="{{ route('products.show', ['id' => $product->id]) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                    View details
                </a>
            @endif
        </div>
    </div>
</article>
