<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    /**
     * Display a listing of slides.
     */
    public function index()
    {
        $slides = Slide::orderBy('order', 'asc')->get();
        return view('admin.slides.index', compact('slides'));
    }
    
    /**
     * Show the form for creating a new slide.
     */
    public function create()
    {
        return view('admin.slides.create');
    }
    
    /**
     * Store a newly created slide in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Upload file
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('slides', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        Slide::create($data);

        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide added successfully!');
    }
    
    /**
     * Show the form for editing the specified slide.
     */
    public function edit($id)
    {
        $slide = Slide::findOrFail($id);
        return view('admin.slides.edit', compact('slide'));
    }
    
    /**
     * Update the specified slide in storage.
     */
    public function update(Request $request, $id)
    {
        $slide = Slide::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($slide->image) {
                $oldPath = str_replace('/storage/', '', $slide->image);
                Storage::disk('public')->delete($oldPath);
            }
            
            $imagePath = $request->file('image')->store('slides', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide updated successfully!');
    }
    
    /**
     * Remove the specified slide from storage.
     */
    public function destroy($id)
    {
        $slide = Slide::findOrFail($id);
        
        // Delete image file
        if ($slide->image) {
            $oldPath = str_replace('/storage/', '', $slide->image);
            Storage::disk('public')->delete($oldPath);
        }
        
        $slide->delete();
        
        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide deleted successfully!');
    }
    
    /**
     * Toggle slide status (active/inactive)
     */
    public function toggleStatus($id)
    {
        $slide = Slide::findOrFail($id);
        $slide->is_active = !$slide->is_active;
        $slide->save();
        
        return redirect()->route('admin.slides.index')
            ->with('success', 'Slide status changed successfully!');
    }
    
    /**
     * Reorder slides
     */
    public function reorder(Request $request)
    {
        $orders = $request->get('orders', []);
        
        foreach ($orders as $id => $order) {
            Slide::where('id', $id)->update(['order' => $order]);
        }
        
        return response()->json(['success' => true]);
    }
}