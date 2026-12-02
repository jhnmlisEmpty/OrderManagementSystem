<div class="container mx-auto mt-5  max-w-full"> 
    <div>
        <div class="flex flex-column sm:flex-row flex-wrap space-y-2 sm:space-y-0 items-center justify-between pl-4">
            <div>
                <h3 class="text-3xl font-bold text-gray-900 mt-4">
                    Inventory
                </h3>
            </div>
        </div>
    
        <div class="relative overflow-x-auto shadow-lg sm:rounded-lg p-4">
            <div class="flex flex-column sm:flex-row flex-wrap space-y-4 sm:space-y-0 items-center justify-between py-4">
                <div>
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 rtl:inset-r-0 rtl:right-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="search" 
                            wire:key="search-input"
                            class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for items" 
                            wire:model.live="search"
                        />
                    </div>                
                </div>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 text-sm text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Sort by Type: {{ $productTypeFilter === '' ? 'All' : $productTypeFilter }}
                        <svg class="h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div x-show="open" style="display: none;" class="absolute right-0 z-20 mt-2 max-h-60 w-56 overflow-y-auto rounded-lg border border-gray-200 bg-white py-1 shadow-lg">
                        <button type="button" data-product-type="" @click="$wire.set('productTypeFilter', $el.dataset.productType); open = false" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100">
                            All Product Types
                        </button>
                        @foreach($productTypes as $productType)
                            <button type="button" data-product-type="{{ $productType }}" @click="$wire.set('productTypeFilter', $el.dataset.productType); open = false" class="block w-full px-4 py-2 text-left text-sm hover:bg-gray-100">
                                {{ $productType }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin'  || auth()->user()->role === 'production')
                <div>
                    <a href="{{ route('add.product') }}" 
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        Add New Product
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

        <!-- Table -->
        <div class=" shadow-lg mt-4 rounded-lg overflow-y-auto overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Image
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Code
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Product Type
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Stock
                        </th>   
                        @if($user->role === 'affiliate')
                            <th scope="col" class="px-6 py-3">
                                Wholesale Price
                            </th>   
                        @endif    
                        <th scope="col" class="px-6 py-3">
                            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin' || auth()->user()->role === 'production')
                                Action
                            @endif 
                        </th>
                    </tr>
                </thead>
    
                <tbody>
                    <!-- Display No Products Message if Empty -->
                    @if($products->isEmpty())
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-500">
                                No products found matching your search criteria.
                            </td>
                        </tr>
                    @else
                        @foreach ($products as $product)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-center">
                                <td class="w-44 p-4">
                                    <img src="{{ asset('storage/' . $product->image) }}" class="h-32 w-32 rounded-lg object-cover justify-center">
                                </td>
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $product->name }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ $product->code }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $product->product_type ?? 'N/A' }}
                                </td>
                              
                                <td class="px-6 py-4">
                                    {{ $product->stocks }}
                                </td>

                                @if($user->role === 'affiliate')
                                    <td class="px-6 py-4">
                                        {{ $product->price ?? 'N/A' }} 
                                @endif
                                <td class="px-6 py-4">
                                    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin' || auth()->user()->role === 'production')
                                        <a href="{{ route('update.product', ['id' => $product->id]) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                                            Edit
                                        </a> |
                                        <button wire:click="deleteProduct({{ $product->id }})" class="font-medium text-red-600 dark:text-red-500 hover:underline">
                                            Delete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
</div>
