<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpaceController extends Controller
{
    public function index()
    {
        $spaces = Space::latest()->get();
        return view('admin.spaces.index', compact('spaces'));
    }

    public function create()
    {
        return view('admin.spaces.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:desk,meeting_room,private_office',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'nullable|numeric|min:0',
            'price_per_day' => 'nullable|numeric|min:0',
            'price_per_month' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $prices = $this->calculatePrices($validated, $validated['type']);
        $validated['price_per_hour'] = $prices['price_per_hour'];
        $validated['price_per_day'] = $prices['price_per_day'];
        $validated['price_per_month'] = $prices['price_per_month'];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('spaces', 'public');
            $validated['image'] = $imagePath;
        }

        Space::create($validated);

        return redirect()
            ->route('admin.spaces.index')
            ->with('success', 'فضای جدید با موفقیت ایجاد شد.');
    }

    public function show(Space $space)
    {
        return view('admin.spaces.show', compact('space'));
    }

    public function edit(Space $space)
    {
        return view('admin.spaces.edit', compact('space'));
    }

    public function update(Request $request, Space $space)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:desk,meeting_room,private_office',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'nullable|numeric|min:0',
            'price_per_day' => 'nullable|numeric|min:0',
            'price_per_month' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $prices = $this->calculatePrices($validated, $validated['type']);
        $validated['price_per_hour'] = $prices['price_per_hour'];
        $validated['price_per_day'] = $prices['price_per_day'];
        $validated['price_per_month'] = $prices['price_per_month'];

        if ($request->hasFile('image')) {
            if ($space->image && Storage::disk('public')->exists($space->image)) {
                Storage::disk('public')->delete($space->image);
            }
            $imagePath = $request->file('image')->store('spaces', 'public');
            $validated['image'] = $imagePath;
        } else {
            unset($validated['image']);
        }

        $space->update($validated);

        return redirect()
            ->route('admin.spaces.index')
            ->with('success', 'فضا با موفقیت ویرایش شد.');
    }

    public function destroy(Space $space)
    {
        if ($space->image && Storage::disk('public')->exists($space->image)) {
            Storage::disk('public')->delete($space->image);
        }
        $space->delete();

        return redirect()
            ->route('admin.spaces.index')
            ->with('success', 'فضا با موفقیت حذف شد.');
    }

    private function calculatePrices(array $data, string $type): array
    {
        $hourly = null;
        $daily = null;
        $monthly = null;

        if ($type === 'meeting_room') {
            $hourly = $data['price_per_hour'] ?? null;
        } elseif ($type === 'desk') {
            $daily = $data['price_per_day'] ?? null;
            $monthly = $data['price_per_month'] ?? null;
            
            if (!is_null($daily) && is_null($monthly)) {
                $monthly = round($daily * 30);
            } elseif (!is_null($monthly) && is_null($daily)) {
                $daily = round($monthly / 30);
            }
        } elseif ($type === 'private_office') {
            $monthly = $data['price_per_month'] ?? null;
        }

        return [
            'price_per_hour' => $hourly,
            'price_per_day' => $daily,
            'price_per_month' => $monthly,
        ];
    }
}