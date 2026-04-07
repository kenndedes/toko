@props(['books', 'title' => 'Buku Terbaru', 'desc' => 'Temukan koleksi buku terbaru kami', 'viewAllLink' => '#'])

<!-- Section Header -->
<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $title }}</h2>
        <p class="text-gray-600 text-base md:text-lg">{{ $desc }}</p>
    </div>
    <a href="{{ $viewAllLink }}" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-700 font-semibold text-base md:text-lg transition-colors">
        Lihat Semua
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </a>
</div>

<!-- Books Grid Container -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
    @forelse($books as $book)
        <div class="group">
            <!-- Book Card -->
            <a href="{{ route('user.catalog.show', $book->id) }}" class="block">
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 h-full overflow-hidden">
                    <!-- Book Cover -->
                    <div class="relative aspect-[3/4] bg-gradient-to-br from-purple-100 to-purple-200 overflow-hidden">
                        @if($book->gambar)
                            <img src="{{ asset('storage/' . $book->gambar) }}" 
                                 alt="{{ $book->judul }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <!-- Placeholder -->
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-16 h-16 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                        <!-- NEW Badge -->
                        <div class="absolute top-2 right-2">
                            <span class="bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                NEW
                            </span>
                        </div>
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 text-sm md:text-base mb-2 line-clamp-2 leading-tight min-h-[2.5rem]">
                            {{ $book->judul }}
                        </h3>
                        <p class="text-gray-500 text-xs md:text-sm mb-3 truncate">{{ $book->penulis }}</p>
                        
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <span class="text-purple-600 font-bold text-sm md:text-base">
                                Rp {{ number_format($book->harga, 0, ',', '.') }}
                            </span>
                            @if($book->stok > 0)
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded-full">
                                    Tersedia
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-1 rounded-full">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <p class="text-gray-500 font-medium text-lg">Belum ada buku tersedia</p>
        </div>
    @endforelse
</div>
