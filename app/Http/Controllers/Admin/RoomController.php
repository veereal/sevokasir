<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::query()->withCount('bookings')->orderBy('name')->paginate(12);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $room = new Room();

        return view('admin.rooms.form', compact('room'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRoom($request);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        $validated['facilities'] = $this->parseFacilities($validated['facilities_text'] ?? '');
        unset($validated['facilities_text']);
        Room::query()->create($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $this->validateRoom($request, $room);
        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        $validated['facilities'] = $this->parseFacilities($validated['facilities_text'] ?? '');
        unset($validated['facilities_text']);
        $room->update($validated);

        return redirect()->route('admin.rooms.index')->with('success', 'Informasi ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->exists()) {
            $room->update(['is_active' => false, 'is_bookable' => false]);
            return back()->with('success', 'Ruangan memiliki riwayat pengajuan, sehingga dinonaktifkan alih-alih dihapus.');
        }

        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    private function validateRoom(Request $request, ?Room $room = null): array
    {
        $request->merge([
            'is_bookable' => $request->boolean('is_bookable'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('rooms', 'slug')->ignore($room?->id)],
            'code' => ['nullable', 'string', 'max:60', Rule::unique('rooms', 'code')->ignore($room?->id)],
            'category' => ['required', 'string', 'max:80'],
            'building' => ['required', 'string', 'max:160'],
            'location_detail' => ['nullable', 'string', 'max:160'],
            'managing_unit' => ['nullable', 'string', 'max:160'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'minimum_participants' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'maximum_duration_minutes' => ['nullable', 'integer', 'min:15', 'max:1440'],
            'minimum_notice_hours' => ['nullable', 'integer', 'min:1', 'max:2160'],
            'operating_hours' => ['nullable', 'string', 'max:240'],
            'description' => ['nullable', 'string', 'max:3000'],
            'booking_policy' => ['nullable', 'string', 'max:5000'],
            'general_rules' => ['nullable', 'string', 'max:5000'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'facilities_text' => ['nullable', 'string', 'max:2000'],
            'is_bookable' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    private function parseFacilities(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
