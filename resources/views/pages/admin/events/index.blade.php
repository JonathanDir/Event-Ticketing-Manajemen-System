@extends('layouts.admin_layouts')

@section('title', 'Manajemen Event')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Manajemen Event

            </h1>

            <p class="text-gray-500 mt-1">

                Mengelola seluruh event konser, seminar, workshop, lomba dan kegiatan lainnya.

            </p>

        </div>

        <div class="flex gap-3">

    <a
        href="{{ route('admin.events.export') }}"
        class="btn bg-green-600 hover:bg-green-700 text-white border-none rounded-xl">

        📊 Export Excel

    </a>

    <a
        href="{{ route('admin.events.create') }}"
        class="btn btn-primary rounded-xl">

        Tambahkan Event

    </a>

</div>

    </div>


    {{-- ALERT SUCCESS --}}

    @if(session('success'))

    <div class="alert alert-success shadow">

        <span>

            {{ session('success') }}

        </span>

    </div>

    @endif


    {{-- ALERT ERROR --}}

    @if(session('error'))

    <div class="alert alert-error shadow">

        <span>

            {{ session('error') }}

        </span>

    </div>

    @endif



    {{-- FILTER CARD --}}

    <div class="bg-white rounded-2xl border border-gray-100 shadow-lg">

        <div class="card-body">

            <h2 class="card-title">

                Filter Event

            </h2>

            <form
                method="GET"
                action="{{ route('admin.events.index') }}">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                    {{-- SEARCH --}}

                    <div>

                        <label class="label">

                            <span class="label-text">

                                <b>Cari Event</b>

                            </span>

                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Judul / Lokasi..."
                            class="input input-bordered w-full">

                    </div>


                    {{-- KATEGORI --}}

                    <div>

                        <label class="label">

                            <span class="label-text">

                                <b>Kategori</b>

                            </span>

                        </label>

                        <select
                            name="kategori_id"
                            class="select select-bordered w-full">

                            <option value="">

                                Semua Kategori

                            </option>

                            @if($events->count()==0)

<div class="text-center py-20">

<div class="text-7xl">

🎫

</div>

<h2 class="text-2xl font-bold mt-5">

Belum ada Event

</h2>

<p class="text-gray-500 mt-2">

Klik tombol Tambah Event.

</p>

</div>

@else

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ request('kategori_id') == $category->id ? 'selected' : '' }}>

                                    {{ $category->nama }}

                                </option>

                            @endforeach

                            @endif

                        </select>

                    </div>



                    {{-- SORT --}}

                    <div>

                        <label class="label">

                            <span class="label-text">

                                <b>Urutkan</b>

                            </span>

                        </label>

                        <select
                            name="sort"
                            class="select select-bordered w-full">

                            <option
                                value="asc"
                                {{ request('sort')=='asc' ? 'selected' : '' }}>

                                Tanggal Terdekat

                            </option>

                            <option
                                value="desc"
                                {{ request('sort')=='desc' ? 'selected' : '' }}>

                                Tanggal Terjauh

                            </option>

                        </select>

                    </div>


                    {{-- BUTTON --}}

                    <div class="flex items-end gap-2">

                        <button
    type="submit"
    class="btn flex-1 bg-[#1B3891] hover:bg-[#16307A] text-white border-none rounded-xl shadow-md transition-all duration-200">

    Filter

</button>

                        <a
                            href="{{ route('admin.events.index') }}"
                            class="btn btn-outline">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>



    {{-- CARD TOTAL EVENT --}}

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 flex items-center justify-between">

<div>

<p class="card-subtitle text-black-100">

<b>Total Event</b>

</p>

<h2 class="text-4xl font-bold text-[#1B3891]">

{{ $events->total() }}

</h2>

</div>

<div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">

📅

</div>



    </div>

    <form
method="GET"
class="flex flex-col md:flex-row gap-3 mb-6">

<input

type="text"

name="search"

value="{{ request('search') }}"

placeholder="Cari event..."

class="input input-bordered flex-1">

<button
    type="submit"
    class="btn bg-[#1B3891] hover:bg-[#15307E] text-white border-0 rounded-xl shadow-md">

    Cari

</button>

</form>

        {{-- TABEL EVENT --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-lg overflow-hidden">

        <div class="card-body">

            <form
    method="POST"
    action="{{ route('admin.events.bulkDelete') }}"
    id="bulkDeleteForm">

    @csrf
    @method('DELETE')

<div class="overflow-x-auto">

                <table class="table w-full">

                    <thead>

<tr>

<th width="40">

<input
type="checkbox"
id="checkAll"
class="checkbox checkbox-primary">

</th>
<th class="py-5 px-6 font-semibold">Judul Event</th>
<th class="py-5 px-6 font-semibold">Kategori</th>
<th class="py-5 px-6 font-semibold">Tanggal</th>
<th class="py-5 px-6 font-semibold">Lokasi</th>
<th class="py-5 px-6 text-center font-semibold">Status</th>
<th class="py-5 px-6 text-center font-semibold">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <div class="mt-8">

{{ $events->links() }}

</div>

                        @forelse($events as $event)

<tr>

    {{-- CHECKBOX --}}
    <td>
        <input
            type="checkbox"
            name="ids[]"
            value="{{ $event->id }}"
            class="checkbox checkbox-primary eventCheckbox">
    </td>

    {{-- GAMBAR --}}
    <td>

        <div class="avatar">

                                    <div class="w-20 h-20 rounded-xl overflow-hidden border border-gray-200 shadow-sm">

                                        <img
src="{{ $event->image_url }}"
class="object-cover w-full h-full"
alt="{{ $event->judul }}">

                                    </div>

                                </div>

                            </td>

                            {{-- JUDUL --}}
                            <td>

                                <div class="font-semibold text-gray-800 text-[15px]">

                                    {{ $event->judul }}

                                </div>

                               <div class="text-sm text-gray-400 mt-1">

                                    ID :
                                    {{ $event->id }}

                                </div>

                            </td>

                            {{-- KATEGORI --}}
                            <td>

                                <span
class="px-3 py-1 rounded-full text-xs font-semibold
bg-blue-100 text-blue-700">

                                    {{ $event->kategori->nama ?? '-' }}

                                </span>

                            </td>

                            {{-- TANGGAL --}}
                            <td>

                                {{ $event->tanggal_waktu->format('d M Y') }}

                                <br>

                                <span class="text-xs text-gray-500">

                                    {{ $event->tanggal_waktu->format('H:i') }}

                                </span>

                            </td>

                            {{-- LOKASI --}}
                            <td>

                                {{ $event->lokasi }}

                            </td>

                            {{-- STATUS --}}
                            <td>

                               @if($event->status=='Upcoming')

<span class="px-3 py-1 rounded-full
bg-sky-100
text-sky-700
text-xs
font-semibold">

Upcoming

</span>

@elseif($event->status=='Ongoing')

<span class="px-3 py-1 rounded-full
bg-green-100
text-green-700
text-xs
font-semibold">

Ongoing

</span>

@else

<span class="px-3 py-1 rounded-full
bg-red-100
text-red-700
text-xs
font-semibold">

Finished

</span>

@endif

                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

<div class="flex justify-center items-center gap-2 whitespace-nowrap">

<a
href="{{ route('events.show',$event) }}"
class="btn btn-sm bg-sky-500 hover:bg-sky-600 text-white border-none rounded-lg">

View

</a>

<a
href="{{ route('admin.events.edit',$event) }}"
class="btn btn-sm bg-amber-400 hover:bg-amber-500 text-white border-none rounded-lg">

Edit

</a>

<form
action="{{ route('admin.events.destroy',$event) }}"
method="POST"
onsubmit="return confirm('Yakin hapus event?')">

@csrf
@method('DELETE')

<button
type="submit"
class="btn btn-sm bg-rose-500 hover:bg-rose-600 text-white border-none rounded-lg">

Delete

</button>

</form>

</div>

</td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8">

                                <div class="text-center py-10">

                                    <div class="text-5xl">

                                        📅

                                    </div>

                                    <h3 class="font-bold text-lg mt-3">

                                        Belum ada event

                                    </h3>

                                    <p class="text-gray-500">

                                        Silakan tambahkan event pertama.

                                    </p>

                                    <a
                                        href="{{ route('admin.events.create') }}"
                                        class="btn btn-primary mt-4">

                                        Tambah Event

                                    </a>

                                </div>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

                </div>

<div class="mt-6 flex justify-between items-center">

    <button
        type="submit"
        class="btn btn-error"
        onclick="return confirm('Hapus semua event yang dipilih?')">

        🗑 Hapus Data

    </button>

</div>

</form>

            </div>

        </div>

    </div>

        {{-- PAGINATION --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div class="text-sm text-gray-500">

            Menampilkan

            <span class="font-semibold">

                {{ $events->firstItem() ?? 0 }}

            </span>

            -

            <span class="font-semibold">

                {{ $events->lastItem() ?? 0 }}

            </span>

            dari

            <span class="font-semibold">

                {{ $events->total() }}

            </span>

            data.

        </div>

        <div>

            {{ $events->appends(request()->except('page'))->links() }}

        </div>

    </div>

</div>

<script>

document.getElementById('checkAll').addEventListener('change', function () {

    document.querySelectorAll('.eventCheckbox').forEach(function (checkbox) {

        checkbox.checked = document.getElementById('checkAll').checked;

    });

});

</script>

@endsection