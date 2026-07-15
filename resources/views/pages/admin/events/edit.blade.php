@extends('layouts.admin_layouts')

@section('title','Edit Event')

@section('content')

<div class="container mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-6">

        <div>
            <h1 class="text-3xl font-bold">
                Edit Event
            </h1>

            <p class="text-gray-500">
                Perbarui informasi event.
            </p>
        </div>

        <a href="{{ route('admin.events.index') }}"
           class="btn btn-outline">
            ← Kembali
        </a>

    </div>

    @if($hasSales)

        <div class="alert alert-warning mb-6">

            <span>
                Event ini sudah memiliki transaksi sehingga beberapa data tidak dapat diubah.
            </span>

        </div>

    @endif

    <form
        action="{{ route('admin.events.update',$event->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card bg-white shadow hover:shadow-xl transition duration-300">

            <div class="card-body">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Judul --}}
                    <div>

                        <label class="label">
                            <span class="label-text">
                                Judul Event
                            </span>
                        </label>

                        <input
                            type="text"
                            name="judul"
                            class="input input-bordered w-full"
                            value="{{ old('judul',$event->judul) }}">

                    </div>

                    {{-- Kategori --}}
                    <div>

                        <label class="label">
                            <span class="label-text">
                                Kategori
                            </span>
                        </label>

                        <select
                            name="kategori_id"
                            class="select select-bordered w-full">

                            @foreach($categories as $kategori)

                                <option
                                    value="{{ $kategori->id }}"
                                    {{ old('kategori_id',$event->kategori_id)==$kategori->id ? 'selected' : '' }}>

                                    {{ $kategori->nama }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Lokasi --}}
                    <div>

                        <label class="label">
                            <span class="label-text">
                                Lokasi
                            </span>
                        </label>

                        <input
                            type="text"
                            name="lokasi"
                            class="input input-bordered w-full"
                            value="{{ old('lokasi',$event->lokasi) }}">

                    </div>

                    {{-- Tanggal --}}
                    <div>

                        <label class="label">
                            <span class="label-text">
                                Tanggal & Waktu
                            </span>
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_waktu"
                            class="input input-bordered w-full"
                            value="{{ old('tanggal_waktu', optional($event->tanggal_waktu)->format('Y-m-d\TH:i')) }}"
                            {{ $hasSales ? 'readonly' : '' }}>

                    </div>

                    {{-- Gambar --}}
                    <div class="md:col-span-2">

                        <label class="label">
                            <span class="label-text">
                                Gambar Event
                            </span>
                        </label>

                        <img

id="preview"

src="{{ $event->image_url }}"

class="rounded-lg border w-full max-w-lg">

                        <input
                            type="file"
                            name="gambar"
                            class="file-input file-input-bordered w-full">

                        <div class="text-sm text-gray-500 mt-2">

                            Kosongkan jika tidak ingin mengganti gambar.

                        </div>

                    </div>

                    {{-- Deskripsi --}}
                    <div class="md:col-span-2">

                        <label class="label">
                            <span class="label-text">
                                Deskripsi
                            </span>
                        </label>

                        <textarea
                            rows="6"
                            name="deskripsi"
                            class="textarea textarea-bordered w-full">{{ old('deskripsi',$event->deskripsi) }}</textarea>

                    </div>

                </div>

            </div>

        </div>

        <div class="card bg-white shadow mt-6">

            <div class="card-body">

                <div class="flex justify-between items-center">

                    <h2 class="text-xl font-bold">

                        Tiket

                    </h2>

                    @if(!$hasSales)

                    <button

id="btnSave"

class="btn btn-primary">

Tambahkan Tiket

</button>

                    @endif

                </div>

                <div
                    id="ticketContainer"
                    class="mt-6">

                </div>

            </div>

        </div>

        <div class="flex justify-end gap-3 mt-6">

            <a
                href="{{ route('admin.events.index') }}"
                class="btn">

                Batal

            </a>

            <button
                type="submit"
                class="btn btn-success">

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

<script>

const existingTickets = @json($event->tikets->values());

const hasSales = @json($hasSales);

let ticketIndex = existingTickets.length;

const ticketContainer = document.getElementById('ticketContainer');

function createTicket(ticket = null)
{
    const index = ticketIndex++;

    ticketContainer.insertAdjacentHTML('beforeend', `
        <div class="ticket-card border rounded-lg p-5 mb-4 bg-gray-50">

            <input
                type="hidden"
                name="tikets[${index}][id]"
                value="${ticket ? ticket.id : ''}">

            <div class="flex justify-between items-center mb-4">

                <h3 class="font-bold">
                    Tiket
                </h3>

                ${
                    !hasSales
                    ?
                    `<button
                        type="button"
                        class="btn btn-error btn-sm btnRemove">

                        Hapus

                    </button>`
                    :
                    ''
                }

            </div>

            <div class="grid md:grid-cols-3 gap-4">

                <div>

                    <label class="label">
                        <span class="label-text">
                            Tipe
                        </span>
                    </label>

                    <select
                        name="tikets[${index}][tipe]"
                        class="select select-bordered w-full">

                        <option
                            value="reguler"
                            ${(ticket && ticket.tipe=='reguler') ? 'selected' : ''}>

                            Reguler

                        </option>

                        <option
                            value="premium"
                            ${(ticket && ticket.tipe=='premium') ? 'selected' : ''}>

                            Premium

                        </option>

                    </select>

                </div>

                <div>

                    <label class="label">
                        <span class="label-text">
                            Harga
                        </span>
                    </label>

                    <input
                        type="number"
                        name="tikets[${index}][harga]"
                        class="input input-bordered w-full"
                        value="${ticket ? ticket.harga : ''}">

                </div>

                <div>

                    <label class="label">
                        <span class="label-text">
                            Stok
                        </span>
                    </label>

                    <input
                        type="number"
                        name="tikets[${index}][stok]"
                        class="input input-bordered w-full"
                        value="${ticket ? ticket.stok : ''}">

                </div>

            </div>

        </div>
    `);
}

existingTickets.forEach(function(ticket){

    createTicket(ticket);

});

const btnTambah = document.getElementById('btnTambah');

if(btnTambah){

    btnTambah.addEventListener('click',function(){

        createTicket();

    });

}

ticketContainer.addEventListener('click',function(e){

    if(e.target.classList.contains('btnRemove')){

        e.target.closest('.ticket-card').remove();

    }

});
</script>

@endsection

@push('scripts')

<script>

const gambar=document.querySelector('input[name="gambar"]');

gambar.addEventListener('change',function(){

    const file=this.files[0];

    if(file){

        document.getElementById('preview').src=
        URL.createObjectURL(file);

    }

});

</script>

@endpush

@push('scripts')

<script>

document.querySelector("form")

.addEventListener("submit",function(){

const btn=document.getElementById("btnSave");

btn.disabled=true;

btn.innerHTML="Menyimpan...";

});

</script>

@endpush