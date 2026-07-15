<x-app-layout>

    {{-- ================= HERO ================= --}}
    <section class="bg-gradient-to-r from-[#1B3891] to-[#3154C7]">

        <div class="max-w-7xl mx-auto px-6 py-24">

            <div class="grid lg:grid-cols-2 gap-12 items-center">

                {{-- LEFT --}}
                <div>

                    <span class="inline-block px-4 py-2 rounded-full bg-white/20 text-white text-sm mb-6">

                        🎫 Bengtix Event Platform

                    </span>

                    <h1 class="text-5xl lg:text-6xl font-black text-white leading-tight">

                        Mau
                        <br>
                        Pesan Tiket ?

                    </h1>

                    <p class="text-blue-100 text-lg mt-6 leading-8">

                        Bengtix merupakan platform pemesanan tiket event yang
                        memudahkan Anda dalam memesan tiket
                        dengan cepat, aman, dan terpercaya.

                    </p>

                    <div class="flex gap-4 mt-10">

                        <a href="#events"
                           class="btn bg-white text-[#1B3891] border-0 hover:bg-gray-100">

                            Jelajahi Event

                        </a>

                        @guest

                        <a href="{{ route('login') }}"
                           class="btn btn-outline border-white text-white hover:bg-white hover:text-[#1B3891]">

                            Login

                        </a>

                        @endguest

                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="flex justify-center">

                    <img
                        src="https://placehold.co/650x450/FFFFFF/1B3891?text=BENGTIX"
                        class="rounded-3xl shadow-2xl">

                </div>

            </div>

        </div>

    </section>


    {{-- ================= EVENT ================= --}}
    <section id="events" class="bg-[#F4F7FC]">

        <div class="max-w-7xl mx-auto px-6 py-16">

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-6 mb-10">

                <div>

                    <h2 class="text-4xl font-bold text-[#1B3891]">

                        Event Terbaru

                    </h2>

                    <p class="text-gray-500 mt-2">

                        Temukan berbagai event terbaik yang tersedia di Bengtix.

                    </p>

                </div>

            </div>


            {{-- FILTER --}}
            <div class="flex flex-wrap gap-3 mb-10">

                <a href="{{ route('home') }}">

                    <x-ui.category-pill
                        :label="'Semua'"
                        :active="!request('kategori')" />

                </a>

                @foreach($categories as $kategori)

                    <a href="{{ route('home',['kategori'=>$kategori->id]) }}">

                        <x-ui.category-pill
                            :label="$kategori->nama"
                            :active="request('kategori') == $kategori->id" />

                    </a>

                @endforeach

            </div>


            {{-- TOTAL EVENT --}}
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 mb-10">

                <div class="p-6 flex justify-between items-center">

                    <div>

                        <h3 class="text-lg font-semibold text-gray-700">

                            Total Event

                        </h3>

                        <p class="text-gray-500 text-sm">

                            Event yang tersedia saat ini

                        </p>

                    </div>

                    <div class="text-5xl font-black text-[#1B3891]">

                        {{ $events->count() }}

                    </div>

                </div>

            </div>


            {{-- LIST EVENT --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8">

                @forelse($events as $event)

                    <x-event-card
                        :title="$event->judul"
                        :date="$event->tanggal_waktu"
                        :location="$event->lokasi"
                        :price="$event->tikets_min_harga"
                        :image="$event->gambar"
                        :href="route('events.show',$event)" />

                @empty

                    <div class="col-span-4">

                        <div class="bg-white rounded-3xl shadow-lg p-20 text-center">

                            <div class="text-7xl">

                                🎫

                            </div>

                            <h2 class="text-3xl font-bold mt-6">

                                Belum Ada Event

                            </h2>

                            <p class="text-gray-500 mt-3">

                                Saat ini belum tersedia event yang dapat ditampilkan.

                            </p>

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


</x-app-layout>