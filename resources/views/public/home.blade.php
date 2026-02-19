@extends('layouts.public')

@section('content')
    @if(isset($adminStats) && !empty($adminStats))
        <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Admin Dashboard</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-6 flex items-center">
                        <div class="p-3 rounded-full bg-blue-500 text-white mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-blue-500 dark:text-blue-200 text-sm font-medium uppercase">Pending Orders</p>
                            <p class="text-3xl font-bold text-blue-700 dark:text-blue-100">{{ $adminStats['pending_orders'] }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-green-100 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-6 flex items-center">
                        <div class="p-3 rounded-full bg-green-500 text-white mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-green-500 dark:text-green-200 text-sm font-medium uppercase">Active Orders</p>
                            <p class="text-3xl font-bold text-green-700 dark:text-green-100">{{ $adminStats['active_orders'] }}</p>
                        </div>
                    </div>

                    <div class="bg-purple-100 dark:bg-purple-900 border border-purple-200 dark:border-purple-700 rounded-lg p-6 flex items-center">
                        <div class="p-3 rounded-full bg-purple-500 text-white mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-purple-500 dark:text-purple-200 text-sm font-medium uppercase">Total Products</p>
                            <p class="text-3xl font-bold text-purple-700 dark:text-purple-100">{{ $adminStats['total_products'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    @endif



    {{-- Hero Section --}}
    <div class="bg-blue-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-extrabold sm:text-5xl">
                Web Hosting Cepat, Aman, & Stabil
            </h1>
            <p class="mt-4 text-xl text-blue-100 max-w-2xl mx-auto">
                Solusi terbaik untuk website bisnis, blog, dan toko online Anda dengan support 24/7. Dengan Infrastruktur AWS platform yang terpercaya.
            </p>
            <div class="mt-8">
                <a href="#hosting" class="inline-block bg-white text-blue-600 font-bold px-8 py-3 rounded-full shadow-lg hover:bg-gray-100 transition">
                    Lihat Paket
                </a>
            </div>
        </div>
    </div>

    {{-- Hosting Section --}}
    <div id="hosting" class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Paket Hosting Populer</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($hostingProducts as $product)
                <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition overflow-hidden border border-gray-100 flex flex-col">
                    <div class="p-8 flex-grow">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                        <p class="text-gray-500 mt-2">{{ $product->description }}</p>
                        <div class="mt-6">
                            <span class="text-4xl font-extrabold text-blue-600">Rp {{ number_format($product->price_monthly / 1000, 0) }}rb</span>
                            <span class="text-gray-500">
                                @if(str_contains(strtolower($product->name), '2 bulan'))
                                    / 2 bulan
                                @else
                                    / bulan
                                @endif
                            </span>
                        </div>
                        @if($product->price_yearly > 0)
                            <p class="text-sm text-gray-400 mt-1">atau Rp {{ number_format($product->price_yearly, 0, ',', '.') }} /tahun</p>
                        @endif

                        <ul class="mt-6 space-y-4">
                            @foreach($product->features as $feature)
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="font-medium mr-2">{{ $feature->feature_name }}:</span> {{ $feature->feature_value }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="p-8 bg-gray-50 border-t border-gray-100">
                        <a href="{{ route('checkout', $product->id) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                            Pilih Paket
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- VPS Section --}}
    <div id="vps" class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Cloud VPS Performance</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($vpsProducts as $product)
                     <div class="bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-700">
                        <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
                        <p class="text-gray-400 mt-2">{{ $product->description }}</p>
                        <div class="mt-6">
                            <span class="text-3xl font-bold text-blue-400">Rp {{ number_format($product->price_monthly, 0, ',', '.') }}</span>
                            <span class="text-gray-400">/bln</span>
                        </div>
                         <ul class="mt-6 space-y-3">
                            @foreach($product->features as $feature)
                                <li class="flex items-center text-gray-300">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                                    <span class="font-semibold mr-2">{{ $feature->feature_name }}:</span> {{ $feature->feature_value }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('checkout', $product->id) }}" class="mt-8 block w-full bg-white text-gray-900 hover:bg-gray-100 font-bold py-3 px-4 rounded-lg text-center transition">
                            Order VPS
                        </a>
                     </div>
                @endforeach
                @if($vpsProducts->count() < 3)
                    <div class="bg-gray-800 rounded-xl p-8 border border-gray-700 flex flex-col justify-center items-center text-center opacity-75">
                        <h3 class="text-xl font-bold">More Plans Coming Soon</h3>
                        <p class="mt-2 text-gray-400">Contact us for custom specification.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Domain Section --}}
    <div id="domain" class="max-w-5xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-8">Cari Nama Domain</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($domainProducts as $product)
                <div class="border rounded-lg p-6 flex items-center justify-between hover:border-blue-500 transition cursor-pointer group">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 group-hover:text-blue-600">{{ $product->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $product->description }}</p>
                    </div>
                    <div class="text-right">
                         <div class="font-bold text-lg text-gray-900">Rp {{ number_format($product->price_yearly, 0, ',', '.') }}</div>
                         <a href="{{ route('checkout', $product->id) }}" class="text-blue-600 text-sm font-semibold hover:underline">Order</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
