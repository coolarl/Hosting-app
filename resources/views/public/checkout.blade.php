@extends('layouts.public')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-16">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="bg-blue-600 px-8 py-6">
            <h1 class="text-white text-2xl font-bold">Checkout Order</h1>
            <p class="text-blue-100 mt-1">Lengkapi data untuk melanjutkan pemesanan via WhatsApp.</p>
        </div>

        <div class="p-8">
            <div class="mb-8 p-4 bg-blue-50 rounded-lg border border-blue-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-blue-900">Produk yang dipilih:</h3>
                    <p class="text-lg text-blue-700 font-semibold">{{ $product->name }}</p>
                </div>
                <div class="text-right">
                    @if($product->price_monthly)
                        <p class="text-gray-600 text-sm">Monthly: <strong>Rp {{ number_format($product->price_monthly, 0, ',', '.') }}</strong></p>
                    @endif
                    @if($product->price_yearly)
                        <p class="text-gray-600 text-sm">Yearly: <strong>Rp {{ number_format($product->price_yearly, 0, ',', '.') }}</strong></p>
                    @endif
                </div>
            </div>

            <form action="{{ route('checkout.submit', $product->id) }}" method="POST" target="_blank">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ $user->name }}" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-3 border">
                        <p class="text-xs text-gray-500 mt-1">Logged in as {{ $user->name }}</p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ $user->email }}" readonly class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-3 border">
                    </div>

                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp" required placeholder="08..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-3 border">
                    </div>

                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-700">Durasi Langganan</label>
                        <select name="duration" id="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-3 border">
                            @if($product->price_monthly)
                                <option value="monthly">Bulanan (Rp {{ number_format($product->price_monthly, 0, ',', '.') }})</option>
                            @endif
                            @if($product->price_yearly)
                                <option value="yearly" selected>Tahunan (Rp {{ number_format($product->price_yearly, 0, ',', '.') }})</option>
                            @endif
                        </select>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-lg shadow transition flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            <span>Order via WhatsApp</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
