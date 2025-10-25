<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Event::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'harga' => 'nullable|numeric',
            'user_id' => 'nullable|integer',
            'gambar' => 'nullable|file|image|max:2048',
        ]);

        $data = $request->all();

        // simpan file gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            // $data['gambar'] = 'images/' . $filename; // simpan path relatif
            $data['gambar'] = $filename; // simpan path relatif
        }

        $event = Event::create($data);
        return response()->json($event, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $event = Event::find($id);
        if (!$event) return response()->json(['message' => 'Not found'], 404);
        return response()->json($event, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $event = Event::find($id);
    //     if (!$event) return response()->json(['message' => 'Not found'], 404);

    //     $request->validate([
    //         'title' => 'required|string',
    //         'location' => 'required|string',
    //         'description' => 'nullable|string',
    //         'tanggal' => 'nullable|date',
    //         'harga' => 'nullable|numeric',
    //         'user_id' => 'nullable|integer',
    //         'gambar' => 'nullable|file|image|max:2048',
    //     ]);

    //     $data = $request->all();

    //     // jika upload gambar baru
    //     if ($request->hasFile('gambar')) {
    //         // hapus file lama
    //         if ($event->gambar && file_exists(public_path($event->gambar))) {
    //             unlink(public_path($event->gambar));
    //         }

    //         $file = $request->file('gambar');
    //         $filename = time().'_'.$file->getClientOriginalName();
    //         $file->move(public_path('images'), $filename);
    //         // $data['gambar'] = 'images/' . $filename;
    //         $data['gambar'] = $filename;
    //     }

    //     $event->update($data);
    //     // return response()->json($event, 200);
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Event updated successfully',
    //         'data' => $event
    //     ], 200);

    // }

    public function update(Request $request, string $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $request->validate([
            'title' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'tanggal' => 'nullable|date',
            'harga' => 'nullable|numeric',
            'user_id' => 'nullable|integer',
            'gambar' => 'nullable|file|image|max:2048',
        ]);

        $data = $request->only(['title', 'location', 'description', 'tanggal', 'harga', 'user_id']);

        if ($request->hasFile('gambar')) {
            if ($event->gambar && file_exists(public_path('images/' . $event->gambar))) {
                unlink(public_path('images/' . $event->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['gambar'] = $filename;
        }

        $event->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'data' => $event->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::find($id);
        if (!$event) {
            return response()->json(['message' => 'Not found'], 404);
        }

        // Hapus file gambar jika ada
        if ($event->gambar && file_exists(public_path('images/' . $event->gambar))) {
            unlink(public_path('images/' . $event->gambar));
        }

        $event->delete();

        return response()->json(['message' => 'Deleted successfully'], 200);
    }


}
