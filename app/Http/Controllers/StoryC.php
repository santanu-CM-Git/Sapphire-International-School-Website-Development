<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class StoryC extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stories = Story::orderBy('order', 'asc')->latest()->get();
        return view('admin.stories.index', compact('stories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.stories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm|max:102400', // 100MB max
            'status' => 'nullable|in:active,inactive',
            'order' => 'nullable|integer|min:0',
            'featured' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();

        // Generate slug from title
        $data['slug'] = Str::slug($request->title);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/story'), $imageName);
            $data['image'] = 'story/' . $imageName;
        }

        // Handle video upload
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '_' . Str::random(10) . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('storage/story'), $videoName);
            $data['video'] = 'story/' . $videoName;
        }

        // Set default values
        $data['status'] = $data['status'] ?? 'active';
        $data['order'] = $data['order'] ?? 0;
        $data['featured'] = $request->has('featured') ? true : false;

        Story::create($data);

        return redirect()->route('admin.stories.index')
            ->with('success', 'Story created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Story $story)
    {
        return view('admin.stories.show', compact('story'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Story $story)
    {
        return view('admin.stories.edit', compact('story'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Story $story)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm|max:102400', // 100MB max
            'status' => 'nullable|in:active,inactive',
            'order' => 'nullable|integer|min:0',
            'featured' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();

        // Generate slug from title if title changed
        if ($request->title !== $story->title) {
            $data['slug'] = Str::slug($request->title);
        }

        // Handle featured field
        $data['featured'] = $request->has('featured') ? true : false;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($story->image && file_exists(public_path('storage/' . $story->image))) {
                unlink(public_path('storage/' . $story->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/story'), $imageName);
            $data['image'] = 'story/' . $imageName;
        }

        // Handle video upload
        if ($request->hasFile('video')) {
            // Delete old video if exists
            if ($story->video && file_exists(public_path('storage/' . $story->video))) {
                unlink(public_path('storage/' . $story->video));
            }

            $video = $request->file('video');
            $videoName = time() . '_' . Str::random(10) . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('storage/story'), $videoName);
            $data['video'] = 'story/' . $videoName;
        }

        $story->update($data);

        return redirect()->route('admin.stories.index')
            ->with('success', 'Story updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Story $story)
    {
        // Delete image if exists
        if ($story->image && file_exists(public_path('storage/' . $story->image))) {
            unlink(public_path('storage/' . $story->image));
        }

        // Delete video if exists
        if ($story->video && file_exists(public_path('storage/' . $story->video))) {
            unlink(public_path('storage/' . $story->video));
        }

        $story->delete();

        return redirect()->route('admin.stories.index')
            ->with('success', 'Story deleted successfully.');
    }
}
