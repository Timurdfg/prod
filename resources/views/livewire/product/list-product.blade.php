<div>
        <section class="text-gray-600 body-font">
        <div class="container px-5 py-2 mx-auto">
            <div class="flex flex-col text-center w-full">
                <h2 class="sm:text-2xl text-xl font-medium title-font mb-4 text-gray-900">List Product</h2>
                <div class="flex justify-between">
                   <input wire:model.live.debounce.300ms="search" type="text" placeholder="Seach..."
                        class="border border-gray-300 p-1">
                </div>
                @if (count($products) < 1)
                    Product not found
                @else
                    <table class="w-full">
                    <thead>
                        <tr class="grid grid-cols-[1fr_1fr_2fr_2fr_1fr_1fr_1fr_1fr_1fr] justify-items-center items-center p-2">
                            @foreach ($fields as $key => $field)

                            <th wire:click='changeField("{{ $field }}")' class="cursor-pointer" wire:key='{{ $key }}'>
                                <x-sort :field="$field" :orderByField="$orderByField" :direction="$orderByDirection" />
                            </th>

                            @endforeach
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="grid grid-cols-[1fr_1fr_2fr_2fr_1fr_1fr_1fr_1fr_1fr] h-50 justify-items-center items-center p-2 odd:bg-white even:bg-gray-50"
                            wire:key="{{ $product->id }}">
                            <td class="font-medium">{{ $product->id }}</td>
                            <td class="truncate font-medium">{{ $product->name }}</td>
                            <td class="text-left">{{ Str::limit($product->description, 300) }}</td>
                            <td>
                                @if($product->image)
                                <img class="w-50 h-40 object-cover rounded" src="{{ $product->image }}" alt="">
                                @else
                                <div class="w-50 h-40 bg-gray-200 rounded flex items-center justify-center">
                                    <span class="text-gray-400 text-xs">No image</span>
                                </div>
                                @endif
                            </td>
                            <td class="justify-center">{{ $product->category->name ?? 'Not Category' }}</td>
                            <td class="justify-center">{{ $product->country->name ?? 'Not Country' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->count }}</td>
                            <td class="grid gap-1">
                                <button wire:click="deleteProduct({{ $product->id }})"
                                        class="px-3 py-1 bg-red-500 text-white hover:bg-red-600 rounded text-sm">
                                    Delete
                                </button>
                                <button onclick="alert('Корзина еще не сделана')"
                                        class="px-3 py-1 bg-blue-500 text-white hover:bg-blue-600 rounded text-sm">
                                    Buy
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
</table>
                    {{ $products->links() }}
                @endif

            </div>

        </div>
    </section>
</div>
