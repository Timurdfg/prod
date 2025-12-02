<div>
    <section class="text-gray-600 body-font">
        @session('ok')
            <div class="bg-green-400 py-2 text-white text-center">
                {{ session('ok') }}
            </div>
        @endsession
        @session('error')
            <div class="bg-red-400 py-2 text-white text-center">
                {{ session('error') }}
            </div>
        @endsession
        
        <div class="container px-5 py-2 mx-auto">

            <button wire:click='toggleActive' class="border">AddProduct</button>
            
            @if ($is_active)
                <div class="flex flex-col text-center w-full mb-8">
                    <h2 class="sm:text-2xl text-xl font-medium title-font mb-4 text-gray-900">Add Product</h2>
                </div>

                <form wire:submit="addProduct"
                    class="lg:w-2/3 w-full mx-auto space-y-6">
                    
                    <div class="relative">
                        <label for="name" class="block leading-7 text-sm text-gray-600 mb-1">Name Product</label>
                        <input type="text" 
                               id="name" 
                               wire:model="name"
                               class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        @error('name')
                            <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="relative">
                        <label for="description" class="block leading-7 text-sm text-gray-600 mb-1">Description</label>
                        <textarea id="description" 
                                  wire:model="description"
                                  rows="3"
                                  class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out"></textarea>
                        @error('description')
                            <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Цена -->
                        <div class="relative">
                            <label for="price" class="block leading-7 text-sm text-gray-600 mb-1">Price ($)</label>
                            <input type="number" 
                                   id="price" 
                                   wire:model="price"
                                   step="0.01"
                                   min="0.01"
                                   class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            @error('price')
                                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="relative">
                            <label for="count" class="block leading-7 text-sm text-gray-600 mb-1">Count</label>
                            <input type="number" 
                                   id="count" 
                                   wire:model="count"
                                   min="0"
                                   class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            @error('count')
                                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="relative">
                            <label for="category_id" class="block leading-7 text-sm text-gray-600 mb-1">Category</label>
                            <select id="category_id" 
                                    wire:model="category_id"
                                    class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out">
                                <option value="">Change Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="relative">
                            <label for="country_id" class="block leading-7 text-sm text-gray-600 mb-1">Country</label>
                            <select id="country_id" 
                                    wire:model="country_id"
                                    class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-indigo-500 focus:bg-transparent focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700 py-2 px-3 leading-8 transition-colors duration-200 ease-in-out">
                                <option value="">Change Country</option>
                                @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="relative">
                        <label class="block leading-7 text-sm text-gray-600 mb-1 ">Image</label>

                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-12 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-100 bg-opacity-50 hover:bg-gray-200">
                                <input type="file" 
                                       wire:model="image" 
                                       accept="image/*">
                            </label>
                        </div>
                        @error('image')
                            <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="text-center pt-4">
                        <button type="submit"
                                class="text-white bg-indigo-500 border-0 py-3 px-8 focus:outline-none hover:bg-indigo-600 rounded text-lg w-full sm:w-auto">
                            Add Product
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </section>
</div>