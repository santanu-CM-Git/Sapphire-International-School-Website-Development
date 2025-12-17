<?php

namespace App\Http\Controllers;

use App\Models\sub_menu;
use App\Models\menu;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sub_menus = sub_menu::with('menu')->orderBy('menu_id')->orderBy('order')->get();
        return view('admin.sub_menu.list', compact('sub_menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // If menu_id provided, derive school from that parent menu; else use school_slug query
        $requestedMenuId = request('menu_id');
        $parentMenu = $requestedMenuId ? menu::find($requestedMenuId) : null;
        $schoolSlug = $parentMenu?->school_slug ?: request('school_slug');

        $menus = menu::when($schoolSlug, function ($q) use ($schoolSlug) {
                    $q->where('school_slug', $schoolSlug);
                })
                ->orderBy('title')
                ->get();
        $pages = Page::select('id', 'title', 'slug')
            ->when($schoolSlug, function ($q) use ($schoolSlug) {
                $q->where('school_slug', $schoolSlug);
            })
            ->get();
        return view('admin.sub_menu.create', compact('menus', 'pages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'nullable|string',
            'url' => 'nullable|string|max:500',
            'order' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'icon' => 'nullable|string|max:100'
        ], [
            'menu_id.required' => 'Please select a parent menu.',
            'menu_id.exists' => 'Selected parent menu does not exist.',
            'title.required' => 'Submenu title is required.',
            'title.max' => 'Submenu title cannot exceed 255 characters.',
            'sub_title.max' => 'Sub title cannot exceed 255 characters.',
            'url.max' => 'URL cannot exceed 500 characters.',
            'order.required' => 'Order is required.',
            'order.integer' => 'Order must be a number.',
            'order.min' => 'Order must be at least 1.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
            'icon.max' => 'Icon class cannot exceed 100 characters.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create submenu item
            $sub_menu = sub_menu::create([
                'menu_id' => $request->menu_id,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'page_slug' => $request->page_slug,
                'url' => $request->url,
                'order' => $request->order,
                'status' => $request->status,
                'icon' => $request->icon
            ]);

            // Redirect back to the parent menu's school-specific list
            $parentMenu = menu::find($sub_menu->menu_id);
            $schoolSlug = $parentMenu?->school_slug;
            $targetRoute = 'menus.index';
            if ($schoolSlug && \Illuminate\Support\Facades\Route::has('admin.menus.' . $schoolSlug)) {
                $targetRoute = 'admin.menus.' . $schoolSlug;
            }

            return redirect()->route($targetRoute)
                ->with('success', 'Submenu item created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create submenu item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sub_menu = sub_menu::with('menu')->findOrFail($id);
        return view('admin.sub_menu.show', compact('sub_menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sub_menu = sub_menu::findOrFail($id);
        $parentMenu = menu::find($sub_menu->menu_id);
        $schoolSlug = $parentMenu?->school_slug;
        $menus = menu::when($schoolSlug, function ($q) use ($schoolSlug) {
                $q->where('school_slug', $schoolSlug);
            })
            ->orderBy('title')
            ->get();
        $pages = Page::select('id', 'title', 'slug')
            ->when($schoolSlug, function ($q) use ($schoolSlug) {
                $q->where('school_slug', $schoolSlug);
            })
            ->get();
        return view('admin.sub_menu.edit', compact('sub_menu', 'menus', 'pages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sub_menu = sub_menu::findOrFail($id);

        // Validation rules
        $validator = Validator::make($request->all(), [
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'nullable|string',
            'url' => 'nullable|string|max:500',
            'order' => 'required|integer|min:1',
            'status' => 'required|in:Active,Inactive',
            'icon' => 'nullable|string|max:100'
        ], [
            'menu_id.required' => 'Please select a parent menu.',
            'menu_id.exists' => 'Selected parent menu does not exist.',
            'title.required' => 'Submenu title is required.',
            'title.max' => 'Submenu title cannot exceed 255 characters.',
            'sub_title.max' => 'Sub title cannot exceed 255 characters.',
            'url.max' => 'URL cannot exceed 500 characters.',
            'order.required' => 'Order is required.',
            'order.integer' => 'Order must be a number.',
            'order.min' => 'Order must be at least 1.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
            'icon.max' => 'Icon class cannot exceed 100 characters.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Update submenu item
            $sub_menu->update([
                'menu_id' => $request->menu_id,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'page_slug' => $request->page_slug,
                'url' => $request->url,
                'order' => $request->order,
                'status' => $request->status,
                'icon' => $request->icon
            ]);

            // Redirect back to the parent menu's school-specific list
            $parentMenu = menu::find($request->menu_id);
            $schoolSlug = $parentMenu?->school_slug;
            $targetRoute = 'menus.index';
            if ($schoolSlug && \Illuminate\Support\Facades\Route::has('admin.menus.' . $schoolSlug)) {
                $targetRoute = 'admin.menus.' . $schoolSlug;
            }

            return redirect()->route($targetRoute)
                ->with('success', 'Submenu item updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update submenu item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $sub_menu = sub_menu::findOrFail($id);
            $parentMenu = menu::find($sub_menu->menu_id);
            $schoolSlug = $parentMenu?->school_slug;
            $sub_menu->delete();

            $targetRoute = 'menus.index';
            if ($schoolSlug && \Illuminate\Support\Facades\Route::has('admin.menus.' . $schoolSlug)) {
                $targetRoute = 'admin.menus.' . $schoolSlug;
            }

            return redirect()->route($targetRoute)
                ->with('success', 'Submenu item deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete submenu item: ' . $e->getMessage());
        }
    }

    /**
     * Show submenus for a specific menu
     */
    public function menuSubmenus($menu_id)
    {
        $menu = menu::findOrFail($menu_id);
        $sub_menus = sub_menu::where('menu_id', $menu_id)->orderBy('order')->get();
        return view('admin.sub_menu.menu_submenus', compact('menu', 'sub_menus'));
    }
}
