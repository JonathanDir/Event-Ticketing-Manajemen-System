

@section('title', 'Tambah Event')

@section('content')

{{-- HEADER --}}
<div class="mb-8">

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Tambah Event

            </h1>

            <p class="text-gray-500 mt-2">

                Lengkapi informasi event yang akan dipublikasikan.

            </p>

        </div>

        <a href="{{ route('admin.events.index') }}"
           class="btn border-[#1B3891] text-[#1B3891] hover:bg-[#1B3891] hover:text-white">

            ← Kembali

        </a>

    </div>

</div>

{{-- ERROR --}}
@if ($errors->any())

<div class="alert alert-error mb-6 shadow">

    <ul class="list-disc ml-5">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

@extends('layouts.admin_layouts')

@push('styles')

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css"/>

@endpush

@section('title', 'Tambah Event')

@section('content')

{{-- HEADER --}}
<div class="mb-8">

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Tambah Event

            </h1>

            <p class="text-gray-500 mt-2">

                Lengkapi informasi event yang akan dipublikasikan.

            </p>

        </div>

        <a href="{{ route('admin.events.index') }}"
           class="btn border-[#1B3891] text-[#1B3891] hover:bg-[#1B3891] hover:text-white">

            ← Kembali

        </a>

    </div>

</div>

{{-- ERROR --}}
@if ($errors->any())

<div class="alert alert-error mb-6 shadow">

    <ul class="list-disc ml-5">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form
    action="{{ route('admin.events.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
    <div class="border-b px-8 py-5">
        <h2 class="text-xl font-bold text-[#1B3891]">
            Informasi Event
        </h2>
        <p class="text-gray-500 text-sm mt-1">
            Isi data utama event.
        </p>
    </div>
    <div class="p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Judul --}}
            <div>
                <label class="block font-semibold mb-2">
                    Judul Event
                </label>
                <input
                    type="text"
                    name="judul"
                    value="{{ old('judul') }}"
                    class="input input-bordered w-full focus:border-[#1B3891] focus:outline-none"
                    placeholder="Masukkan judul event"
                    required>
            </div>
            {{-- Kategori --}}
            <div>
                <label class="block font-semibold mb-2">
                    Kategori
                </label>
                <select
                    name="kategori_id"
                    class="select select-bordered w-full focus:border-[#1B3891]"
                    required>
                    <option value="">
                        Pilih Kategori
                    </option>
                    @foreach($categories as $kategori)
                        <option
                            value="{{ $kategori->id }}"
                            {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            {{-- Lokasi --}}
            <div>
                <label class="block font-semibold mb-2">
                    Lokasi Event
                </label>
                <input
                    type="text"
                    name="lokasi"
                    value="{{ old('lokasi') }}"
                    class="input input-bordered w-full focus:border-[#1B3891]"
                    placeholder="Contoh : Gedung F UDINUS"
                    required>
            </div>
            {{-- Tanggal & Waktu --}}
            <div>
                <label class="block font-semibold mb-2">
                    Tanggal & Waktu
                </label>
                <input
                    type="datetime-local"
                    name="tanggal_waktu"
                    class="input input-bordered w-full focus:border-[#1B3891]"
                    required>
            </div>
        </div>


       {{-- Upload Gambar Event --}}
<div class="mt-6">

    <label class="block font-semibold mb-2">
        Gambar Event
    </label>

    <input
        type="file"
        id="gambar"
        name="gambar"
        accept="image/*"
        class="file-input file-input-bordered w-full">

    <input
        type="hidden"
        name="gambar_crop"
        id="gambar_crop">

    {{-- Preview Hasil Crop --}}
    <div class="mt-5">

        <img
            id="preview"
            src=""
            class="hidden rounded-xl border shadow-lg max-h-96 object-cover w-full">

    </div>

</div>

{{-- Area Crop --}}
<div id="cropContainer" class="hidden mt-6">

    <h3 class="font-bold mb-3">
        Crop Gambar
    </h3>

    <div
        class="w-full h-[450px] border rounded-xl overflow-hidden bg-gray-100">

        <img
            id="cropImage"
            class="max-w-full">

    </div>

    <div class="mt-5 flex gap-3">

        <button
            type="button"
            id="btnCrop"
            class="btn btn-success">

            Crop

        </button>

        <button
            type="button"
            id="btnCancelCrop"
            class="btn btn-outline">

            Batal

        </button>

    </div>

</div>

{{-- Tambah menu deskripsi --}}
<div class="mt-6">

    <label class="block font-semibold mb-2">
        Deskripsi Event / Tiket
    </label>

    <textarea
        name="deskripsi"
        rows="4"
        class="textarea textarea-bordered w-full focus:border-[#1B3891]"
        placeholder="Deskripsikan detail event atau tiket...">{{ old('deskripsi') }}</textarea>

</div>

    {{-- Data Tiket --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mt-8">

        <div class="border-b px-8 py-5 flex justify-between items-center">

            <div>

                <h2 class="text-xl font-bold text-[#1B3891]">
                    Data Tiket
                </h2>

                <p class="text-gray-500 text-sm">
                    Tambahkan jenis tiket yang tersedia.
                </p>

            </div>

            <button
                type="button"
                id="addTicket"
                class="btn bg-[#1B3891] hover:bg-[#16307d] text-white border-0">

                Tambah Tiket

            </button>

        </div>

        <div class="p-8">

            <div id="ticketContainer"></div>

        </div>

    </div>

    <div class="flex justify-end mt-8">

        <button
            id="btnSave"
            class="btn bg-[#1B3891] hover:bg-[#16307d] text-white border-0 px-">

            Simpan Event

        </button>

    </div>

</form>

@push('scripts')

<script>

let ticketIndex = 0;

const container = document.getElementById('ticketContainer');
const addButton = document.getElementById('addTicket');
const imageInput=document.getElementById("gambar");

const previewImage=document.getElementById("preview");

const cropImage=document.getElementById("cropImage");

const cropContainer=document.getElementById("cropContainer");

const btnCrop=document.getElementById("btnCrop");

const btnCancel=document.getElementById("btnCancelCrop");

const gambarCrop=document.getElementById("gambar_crop");

let cropper=null;


// ==============================
// Preview + Crop Gambar
// ==============================

if (imageInput) {

    imageInput.addEventListener("change", function (e) {

        const file = e.target.files[0];

        // Tidak memilih file
        if (!file) {
            return;
        }

        // Maksimal 2 MB
        if (file.size > 2 * 1024 * 1024) {

            alert("Ukuran gambar maksimal 2 MB");

            this.value = "";

            return;
        }

        // Format yang diperbolehkan
        const allowed = [
            "image/jpeg",
            "image/png",
            "image/jpg"
        ];

        if (!allowed.includes(file.type)) {

            alert("Format gambar harus JPG atau PNG");

            this.value = "";

            return;
        }

        const reader = new FileReader();

        reader.onload = function (ev) {

    previewImage.classList.add("hidden");

    cropContainer.classList.remove("hidden");

    cropImage.src = ev.target.result;

    if (cropper) {
        cropper.destroy();
        cropper = null;
    }

    cropper = new Cropper(cropImage,{
        aspectRatio:16/9,
        viewMode:1,
        autoCropArea:1,
        responsive:true,
        background:false,
        dragMode:"move",
        guides:true,
        center:true,
        highlight:false,
        cropBoxMovable:true,
        cropBoxResizable:true
    });

};   

reader.readAsDataURL(file);

});


// ==============================
// Tombol Crop
// ==============================

if (btnCrop) {

    btnCrop.addEventListener("click", function () {

        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({

            width: 1280,

            height: 720

        });

        const base64 = canvas.toDataURL("image/jpeg", 0.9);

        // Simpan ke input hidden
        gambarCrop.value = base64;

        // Preview hasil crop
        previewImage.src = base64;

        previewImage.classList.remove("hidden");

        // Tutup area crop
        cropContainer.classList.add("hidden");

        // Hapus cropper
        cropper.destroy();

        cropper = null;

    });

}


// ==============================
// Tombol Batal
// ==============================

if(btnCancel){

    btnCancel.addEventListener("click",function(){

        gambarCrop.value="";

        previewImage.src="";

        previewImage.classList.add("hidden");

        cropContainer.classList.add("hidden");

        if(cropper){
            cropper.destroy();
            cropper=null;
        }

        imageInput.value="";

    });

}


// Tambah Tiket
if(addButton){

    addButton.addEventListener('click', addTicket);

}

function addTicket(){

    ticketIndex++;

    container.insertAdjacentHTML('beforeend',`

<div class="ticket-card border rounded-2xl shadow-md p-6 mb-5 bg-white">

    <div class="flex justify-between items-center mb-5">

        <h3 class="text-lg font-bold text-[#1B3891]">

            🎫 Tiket #${ticketIndex}

        </h3>

        <button
            type="button"
            class="btn btn-error btn-sm btnRemove">

            Hapus

        </button>

    </div>

    <div class="grid md:grid-cols-3 gap-5">

        <div>

            <label class="font-semibold block mb-2">

                Jenis Tiket

            </label>

            <select
                name="tikets[${ticketIndex}][tipe]"
                class="select select-bordered w-full">

                <option value="reguler">Reguler</option>
                <option value="premium">Premium</option>
                <option value="vip">VIP</option>
                <option value="vvip">VVIP</option>

            </select>

        </div>

        <div>

            <label class="font-semibold block mb-2">

                Harga

            </label>

            <input
                type="number"
                name="tikets[${ticketIndex}][harga]"
                class="input input-bordered w-full"
                min="0"
                placeholder="0"
                required>

        </div>

        <div>

            <label class="font-semibold block mb-2">

                Stok

            </label>

            <input
                type="number"
                name="tikets[${ticketIndex}][stok]"
                class="input input-bordered w-full"
                min="0"
                placeholder="0"
                required>

        </div>

    </div>

</div>

`);

}


// Hapus Tiket
container.addEventListener('click',function(e){

    if(e.target.classList.contains('btnRemove')){

        e.target.closest('.ticket-card').remove();

    }

});


// Default
addTicket();


// Loading Button
document.querySelector("form").addEventListener("submit",function(){

    const btn=document.getElementById("btnSave");

    btn.disabled=true;

    btn.innerHTML=`
        <span class="loading loading-spinner loading-sm"></span>
        Menyimpan...
    `;

});

</script>



@endpush

@endsection

@endsection

@push('scripts')
@push('styles')

<style>

/* Background */
body{
    background:#F4F7FC;
}

/* Card */
.card-custom{

    background:#fff;

    border-radius:18px;

    box-shadow:0 10px 30px rgba(0,0,0,.06);

    border:1px solid #ECECEC;

}

/* Input */

.input,
.select,
.textarea,
.file-input{

    border-radius:12px;

}

.input:focus,
.select:focus,
.textarea:focus{

    border-color:#1B3891;

    box-shadow:0 0 0 3px rgba(27,56,145,.15);

}

/* Button */

.btn-primary{

    background:#1B3891;

    border:none;

}

.btn-primary:hover{

    background:#15307E;

}

/* Ticket */

.ticket-card{

    border-radius:16px;

    transition:.25s;

}

.ticket-card:hover{

    transform:translateY(-2px);

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

#cropContainer{

    width:100%;

}

#cropContainer .cropper-container{

    width:100%!important;

    height:450px!important;

}

#cropImage{

    display:block;

    max-width:100%;

}

</style>

@endpush

<script>

document.querySelector("form")

.addEventListener("submit",function(){

const btn=document.getElementById("btnSave");

btn.disabled=true;

btn.innerHTML="Menyimpan...";

});

</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

@endpush