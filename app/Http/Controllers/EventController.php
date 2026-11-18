<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
   public function index(Request $request)
{
    $search = $request->query('search');

    $events = Event::query()
        ->when($search, function ($query) use ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        })
        ->get();

    return view('event.index', compact('events'));
}

    
    public function create()
    {
          return view('event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori' => 'required|in:Teknologi,Bisnis',
        'silabus' => 'nullable|string',
        'durasi' => 'required|integer|min:1',
    ]);

    Event::create($data);

    return redirect()
    ->route('events.index')
    ->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $workshop = Workshop::findOrFail($id);

    return view('workshops.show', compact('workshop'));
    }

    
    public function edit(string $id)
    {
        $event = Event::findOrFail($id);

    return view('event.edit', compact('event'));
    }

    
    public function update(Request $request, string $id)
{
    $data = $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'kategori' => 'required|in:Teknologi,Bisnis',
        'silabus' => 'nullable|string',
        'durasi' => 'required|integer|min:1',
    ]);

    $event = Event::findOrFail($id);

    $event->update($data);

    return redirect()
        ->route('events.index')
        ->with('success', 'Event berhasil diperbarui!');
}

  public function destroy(string $id)
{
    $event = Event::findOrFail($id);

    $event->delete();

    return redirect()
        ->route('events.index')
        ->with('success', 'Event berhasil dihapus!');
    }
}