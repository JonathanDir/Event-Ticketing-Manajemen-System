<?php

namespace App\Http\Controllers;

use App\Exports\EventsExport;
use App\Http\Requests\EventFormRequest;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class EventController extends Controller
{
    /**
     * Export Event ke Excel.
     */
    public function export()
    {
        return Excel::download(
            new EventsExport(),
            'Data_Event.xlsx'
        );
    }

    /**
     * Menampilkan daftar event.
     */
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $events = Event::with(['kategori', 'tikets']);

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $events->where('kategori_id', $request->kategori_id);
        }

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $events->where(function ($query) use ($search) {

                $query->where('judul', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");

            });
        }

        // Sorting
        $sort = $request->get('sort', 'asc');

        $events->orderBy('tanggal_waktu', $sort);

        // Pagination
        $events = $events->paginate(10);

        return view('pages.admin.events.index', [

            'events' => $events,

            'categories' => $categories,

        ]);
    }

    /**
     * Form tambah event.
     */
    public function create()
    {
        return view('pages.admin.events.create', [

            'categories' => Kategori::all(),

        ]);
    }

    /**
     * Simpan event.
     */
    public function store(EventFormRequest $request)
    {
        /*
|--------------------------------------------------------------------------
| Upload Gambar (Crop / Upload Biasa)
|--------------------------------------------------------------------------
*/

$gambar = 'konser.jpg';

/*
|--------------------------------------------------------------------------
| Jika menggunakan Image Crop
|--------------------------------------------------------------------------
*/

if ($request->filled('gambar_crop')) {

    $image = $request->gambar_crop;

    $image = str_replace(
        'data:image/jpeg;base64,',
        '',
        $image
    );

    $image = str_replace(
        ' ',
        '+',
        $image
    );

    $imageName = 'events/' . Str::uuid() . '.jpg';

    Storage::disk('public')->put(
        $imageName,
        base64_decode($image)
    );

    $gambar = $imageName;
}

/*
|--------------------------------------------------------------------------
| Upload biasa (fallback)
|--------------------------------------------------------------------------
*/

elseif ($request->hasFile('gambar')) {

    $gambar = $request
        ->file('gambar')
        ->store('events', 'public');

}

        $event = Event::create([

            'user_id' => Auth::id(),

            'kategori_id' => $request->kategori_id,

            'judul' => $request->judul,

            'deskripsi' => $request->deskripsi,

            'lokasi' => $request->lokasi,

            'gambar' => $gambar,

            'tanggal_waktu' => $request->tanggal_waktu,

        ]);

        foreach ($request->tikets as $tiket) {

            $event->tikets()->create([

                'tipe' => $tiket['tipe'],

                'harga' => $tiket['harga'],

                'stok' => $tiket['stok'],

            ]);

        }

        return redirect()

            ->route('admin.events.index')

            ->with('success', 'Event berhasil ditambahkan.');
    }

    /**
     * Detail Event.
     */
    public function show(Event $event)
    {
        $event->load([

            'kategori',

            'tikets',

        ]);

        $relatedEvents = Event::where('kategori_id', $event->kategori_id)

            ->where('id', '!=', $event->id)

            ->where('tanggal_waktu', '>', now())

            ->take(4)

            ->get();

        return view('events.show', [

            'event' => $event,

            'relatedEvents' => $relatedEvents,

        ]);
    }

    /**
     * Form Edit Event.
     */
    public function edit(Event $event)
    {
        $event->load('tikets');

        return view('pages.admin.events.edit', [

            'event' => $event,

            'categories' => Kategori::all(),

            'hasSales' => $event->hasSales(),

        ]);
    }

    /**
     * Update Event.
     */
    public function update(EventFormRequest $request, Event $event)
    {
        return redirect()

            ->route('admin.events.index')

            ->with('success', 'Fitur update akan dibuat pada langkah berikutnya.');
    }

    /**
 * Bulk Delete Event
 */
public function bulkDelete(Request $request)
{
    // Validasi checkbox
    $request->validate([
        'ids' => 'required|array'
    ]);

    DB::transaction(function () use ($request) {

        foreach ($request->ids as $id) {

            $event = Event::find($id);

            if (!$event) {
                continue;
            }

            // Lewati jika event sudah memiliki transaksi
            if ($event->hasSales()) {
                continue;
            }

            // Hapus gambar jika bukan gambar default
            if (
                $event->gambar &&
                $event->gambar != 'konser.jpg' &&
                Storage::disk('public')->exists($event->gambar)
            ) {
                Storage::disk('public')->delete($event->gambar);
            }

            // Hapus event
            $event->delete();
        }
    });

    return redirect()
        ->route('admin.events.index')
        ->with('success', 'Event terpilih berhasil dihapus.');
}

    /**
     * Hapus Event.
     */
    public function destroy(Event $event)
    {
        if ($event->hasSales()) {

            return back()->with(

                'error',

                'Event tidak dapat dihapus karena sudah memiliki penjualan.'

            );
        }

        if (

            $event->gambar &&

            $event->gambar != 'konser.jpg' &&

            Storage::disk('public')->exists($event->gambar)

        ) {

            Storage::disk('public')->delete($event->gambar);

        }

        $event->delete();

        return redirect()

            ->route('admin.events.index')

            ->with('success', 'Event berhasil dihapus.');
    }
}