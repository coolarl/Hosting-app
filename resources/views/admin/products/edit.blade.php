<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-xl font-bold mb-6">Edit Product: {{ $product->name }}</h2>

                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Product Name</label>
                                <input type="text" name="name" value="{{ $product->name }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1" required>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Type</label>
                                <select name="type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                                    <option value="hosting" {{ $product->type == 'hosting' ? 'selected' : '' }}>Hosting</option>
                                    <option value="vps" {{ $product->type == 'vps' ? 'selected' : '' }}>VPS</option>
                                    <option value="domain" {{ $product->type == 'domain' ? 'selected' : '' }}>Domain</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Monthly Price</label>
                                <input type="number" name="price_monthly" value="{{ $product->price_monthly }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                            </div>
                            <div>
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Yearly Price</label>
                                <input type="number" name="price_yearly" value="{{ $product->price_yearly }}" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
                            </div>
                            <div class="col-span-2">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Description</label>
                                <textarea name="description" rows="4" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">{{ $product->description }}</textarea>
                            </div>
                             <div class="col-span-2">
                                 <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">Features</label>
                                 <div id="features-container" class="space-y-2 mt-2">
                                     @foreach($product->features as $key => $feature)
                                         <div class="flex gap-2">
                                             <input type="text" name="features[{{ $key }}][feature_name]" value="{{ $feature->feature_name }}" placeholder="Feature Name" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                             <input type="text" name="features[{{ $key }}][feature_value]" value="{{ $feature->feature_value }}" placeholder="Value" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                         </div>
                                     @endforeach
                                     @if($product->features->isEmpty())
                                         <div class="flex gap-2">
                                             <input type="text" name="features[0][feature_name]" placeholder="Feature Name" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                             <input type="text" name="features[0][feature_value]" placeholder="Value" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                         </div>
                                     @endif
                                 </div>
                                 <button type="button" onclick="addFeature()" class="text-sm text-blue-500 mt-2">+ Add More Feature</button>
                            </div>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 font-bold py-2 px-4 rounded hover:opacity-90">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let featureCount = {{ $product->features->count() > 0 ? $product->features->count() : 1 }};
        function addFeature() {
            const container = document.getElementById('features-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2';
            div.innerHTML = `
                <input type="text" name="features[${featureCount}][feature_name]" placeholder="Feature Name" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                <input type="text" name="features[${featureCount}][feature_value]" placeholder="Value" class="w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
            `;
            container.appendChild(div);
            featureCount++;
        }
    </script>
</x-app-layout>
