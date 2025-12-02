<div>
    <section class="text-gray-600 body-font">
        <div class="container px-5 py-8 mx-auto">
            <div class="flex flex-col text-center w-full mb-10">
                <h2 class="sm:text-3xl text-2xl font-bold title-font mb-6 text-gray-900">List Product</h2>
                
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-6">
                    <div class="w-full sm:w-1/3">
                        <div class="relative">
                            <input wire:model.live.debounce.300ms="search" 
                                   type="text" 
                                   placeholder="Search..."
                                   class="w-full border border-gray-300 rounded-lg py-3 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <svg class="absolute left-3 top-3 w-5 h-5 text-gray-400" 
                                 fill="none" 
                                 stroke="currentColor" 
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" 
                                      stroke-linejoin="round" 
                                      stroke-width="2" 
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            @if($items->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-xl">
                    <p class="text-xl font-medium text-gray-600 mb-2">Products not found</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($items as $item)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300"
                         wire:key="{{ $item->id }}">

                        <div class="p-4 bg-gray-50">
                            <div class="flex items-center gap-2 mb-3">

                                <span class="text-sm font-semibold text-gray-700 bg-gray-200 px-2 py-1 rounded">
                                    ID: {{ $item->id }}
                                </span>

                                <h3 class="text-base font-bold text-gray-800 truncate flex-1" 
                                    title="{{ $item->name }}">
                                    {{ $item->name }}
                                </h3>
                            </div>

                            <div class="h-40 bg-gray-100 rounded-lg overflow-hidden mb-4">
                                @if($item->image)
                                <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" 
                                     src="{{ $item->image }}" 
                                     alt="">
                                @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                    <span class="text-gray-400">No image</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-4">
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 line-clamp-3 h-16" 
                                   title="{{ $item->description }}">
                                    {{ $item->description }}
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">

                                <div class="text-center bg-blue-50 py-3 rounded-lg">
                                    <div class="text-xs text-gray-500 mb-1">Priceе</div>
                                    <div class="text-xl font-bold text-blue-700">
                                        ${{ number_format($item->price, 2) }}
                                    </div>
                                </div>

                                <div class="text-center bg-green-50 py-3 rounded-lg">
                                    <div class="text-xs text-gray-500 mb-1">Count</div>
                                    <div class="text-xl font-bold {{ $item->count > 0 ? 'text-green-700' : 'text-red-700' }}">
                                        {{ $item->count }}
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6 h-25">
                                <div class=" flex flex-col items-center justify-center text-center">
                                    <div class="text-xs text-gray-500 mb-1">Category</div>
                                    <div class="text-base font-semibold text-blue-800">
                                        {{ $item->category->name ?? 'Not Category' }}
                                    </div>
                                </div>

                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="text-xs text-gray-500 mb-1">Country</div>
                                    <div class="text-base font-semibold text-green-800">
                                        {{ $item->country->name ?? 'Not Country' }}
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <button onclick="alert('Корзина еще не сделана')"
                                        class="w-full py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 
                                               transition flex items-center justify-center gap-2">
                                    Buy
                                </button>

                                <button wire:click="deleteItem({{ $item->id }})"
                                        class="w-full py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 
                                               transition flex items-center justify-center gap-2">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-10">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </section>
</div>