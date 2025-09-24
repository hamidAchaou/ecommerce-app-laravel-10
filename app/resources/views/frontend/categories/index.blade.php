@extends('layouts.app')

@section('title', 'Categories | ' . config('app.name'))
@section('meta_description',
    'Browse Moroccan craft categories including textiles, leatherwork, pottery, jewelry, and
    woodwork — preserving Morocco’s cultural heritage.')

@section('content')

    {{-- Hero --}}
    <section class="relative bg-gradient-to-r from-red-50 via-white to-red-50 py-12">
        <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900">
                Explore <span class="text-red-600">Categories</span>
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">
                Discover Morocco’s timeless traditions through our artisan categories — from weaving and pottery to jewelry
                and woodwork.
            </p>
        </div>
        <div class="absolute inset-0 opacity-10 bg-[url('/assets/images/pattern-morocco.webp')] bg-repeat"></div>
    </section>

    {{-- Categories Section --}}
    <section class="bg-morocco-ivory py-16" x-data="{ showModal: false, modalImage: '' }">
        <div class="max-w-7xl mx-auto px-6">
            <div class="space-y-16" id="categoriesWrapper">
                @foreach ($categories as $index => $category)
                    <div class="category-item flex flex-col {{ $index % 2 == 0 ? 'lg:flex-row' : 'lg:flex-row-reverse' }} lg:items-center gap-8"
                        data-name="{{ strtolower($category->name) }} {{ strtolower($category->description) }}">

                        {{-- Category Image --}}
                        <div class="relative group w-full lg:w-1/2 h-96 rounded-lg shadow-lg border-2 border-morocco-{{ $index % 2 == 0 ? 'blue' : 'green' }} bg-cover bg-center cursor-pointer transition hover:scale-105"
                            style="background-image: url('{{ asset($category->image) }}');"
                            @click="showModal = true; modalImage = '{{ asset($category->image) }}'">

                            {{-- Tooltip --}}
                            <div
                                class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition bg-black/70 text-white text-sm px-3 py-1 rounded-lg shadow-lg">
                                Click to view full image
                            </div>
                        </div>

                        {{-- Category Content --}}
                        <div class="lg:w-1/2">
                            <h3 class="text-2xl font-semibold text-morocco-{{ $index % 2 == 0 ? 'blue' : 'green' }}">
                                {{ $category->name }}
                            </h3>
                            <p class="mt-2 text-gray-700">
                                {{ $category->description }}
                            </p>
                            <a href="{{ route('categories.show', $category->id) }}"
                                class="mt-4 inline-block px-5 py-2 rounded-lg bg-morocco-red text-white font-semibold shadow hover:bg-red-700 transition">
                                Explore
                            </a>
                        </div>
                    </div>
                @endforeach

                {{-- Pagination --}}
                <div class="mt-10 flex justify-center">
                    {{ $categories->appends(request()->query())->links() }}
                </div>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="showModal" x-transition class="fixed inset-0 flex items-center justify-center bg-black/70 z-50"
            @keydown.escape.window="showModal = false">

            <div class="relative max-w-4xl w-full px-4">
                <button class="absolute top-2 right-2 text-white text-3xl" @click="showModal = false">&times;</button>
                <img :src="modalImage" alt="Category Image" class="rounded-lg shadow-lg max-h-[90vh] mx-auto">
            </div>
        </div>
    </section>

@endsection
