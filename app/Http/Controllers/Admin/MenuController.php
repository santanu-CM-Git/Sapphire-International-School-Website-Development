<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageMenu;
use App\Models\Page;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = PageMenu::ordered()->get()->groupBy('title');
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pages = Page::select('slug', 'title')->orderBy('title')->get();
        return view('admin.menu.create', compact('pages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'required|array|min:1',
            'page_slug.*' => 'required|string|max:255'
        ]);

        $pageSlugs = $request->page_slug;
        $createdCount = 0;
        $errors = [];

        // Get the highest order number to continue from
        $maxOrder = PageMenu::max('order') ?? 0;

        // Create a separate menu item for each selected page slug
        foreach ($pageSlugs as $index => $pageSlug) {
            try {
                PageMenu::create([
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'page_slug' => $pageSlug,
                    'order' => $maxOrder + $index + 1, // Auto-assign order based on selection order
                    'status' => 'Active' // Default status
                ]);
                $createdCount++;
            } catch (\Exception $e) {
                $errors[] = "Failed to create menu item for page slug '{$pageSlug}': " . $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $errorMessage = "Some menu items could not be created:\n" . implode("\n", $errors);
            if ($createdCount > 0) {
                $errorMessage .= "\n\nHowever, {$createdCount} menu item(s) were created successfully.";
            }
            return redirect()->route('menu.index')
                ->with('error', $errorMessage);
        }

        $message = $createdCount > 1
            ? "Successfully created {$createdCount} menu items."
            : "Menu item created successfully.";

        return redirect()->route('menu.index')
            ->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(PageMenu $menu)
    {
        return view('admin.menu.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PageMenu $menu)
    {
        $pages = Page::select('slug', 'title')->orderBy('title')->get();
        return view('admin.menu.edit', compact('menu', 'pages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PageMenu $menu)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'required|array|min:1',
            'page_slug.*' => 'required|string|max:255',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:Active,Inactive'
        ]);

        $pageSlugs = $request->page_slug;
        $errors = [];
        $createdCount = 0;

        // If updating a single menu item
        if (count($pageSlugs) == 1) {
            $pageSlug = $pageSlugs[0];

            $menu->update([
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'page_slug' => $pageSlug,
                'order' => $request->order,
                'status' => $request->status
            ]);

            return redirect()->route('menu.index')
                ->with('success', 'Menu item updated successfully.');
        }

        // If updating to multiple page slugs, create new items and delete the old one
        $menu->delete();

        foreach ($pageSlugs as $index => $pageSlug) {
            try {
                PageMenu::create([
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'page_slug' => $pageSlug,
                    'order' => $request->order + $index,
                    'status' => $request->status
                ]);
                $createdCount++;
            } catch (\Exception $e) {
                $errors[] = "Failed to create menu item for page slug '{$pageSlug}': " . $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $errorMessage = "Some menu items could not be updated:\n" . implode("\n", $errors);
            if ($createdCount > 0) {
                $errorMessage .= "\n\nHowever, {$createdCount} menu item(s) were created successfully.";
            }
            return redirect()->route('menu.index')
                ->with('error', $errorMessage);
        }

        $message = $createdCount > 1
            ? "Successfully updated to {$createdCount} menu items."
            : "Menu item updated successfully.";

        return redirect()->route('menu.index')
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PageMenu $menu)
    {
        $menu->delete();

        return redirect()->route('menu.index')
            ->with('success', 'Menu item deleted successfully.');
    }


    /**
     * Show the form for editing a group
     */
    public function editGroup($title)
    {
        $menus = PageMenu::where('title', $title)->ordered()->get();
        $pages = Page::select('slug', 'title')->orderBy('title')->get();

        if ($menus->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Group not found.');
        }

        return view('admin.menu.edit-group', compact('menus', 'pages', 'title'));
    }

    /**
     * Update a group
     */
    public function updateGroup(Request $request, $title)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'page_slug' => 'required|array|min:1',
            'page_slug.*' => 'required|string|max:255'
        ]);

        // Get existing group items to preserve their order range and status
        $existingMenus = PageMenu::where('title', $title)->get();
        $minOrder = $existingMenus->min('order');
        $existingStatus = $existingMenus->first()->status ?? 'Active';

        // Get existing page slugs for this group to avoid conflicts
        $existingPageSlugs = $existingMenus->pluck('page_slug')->toArray();

        // Delete existing items
        PageMenu::where('title', $title)->delete();

        // Create new items with preserved order range and status
        $pageSlugs = $request->page_slug;
        $createdCount = 0;
        $errors = [];

        foreach ($pageSlugs as $index => $pageSlug) {
            try {
                PageMenu::create([
                    'title' => $request->title,
                    'sub_title' => $request->sub_title,
                    'page_slug' => $pageSlug,
                    'order' => $minOrder + $index, // Preserve order range starting from original position
                    'status' => $existingStatus // Preserve existing status
                ]);
                $createdCount++;
            } catch (\Exception $e) {
                $errors[] = "Failed to create menu item for page slug '{$pageSlug}': " . $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $errorMessage = "Some menu items could not be updated:\n" . implode("\n", $errors);
            if ($createdCount > 0) {
                $errorMessage .= "\n\nHowever, {$createdCount} menu item(s) were updated successfully.";
            }
            return redirect()->route('menu.index')
                ->with('error', $errorMessage);
        }

        $message = $createdCount > 1
            ? "Successfully updated group with {$createdCount} menu items."
            : "Group updated successfully.";

        return redirect()->route('menu.index')
            ->with('success', $message);
    }

    /**
     * Delete a group
     */
    public function deleteGroup($title)
    {
        $menus = PageMenu::where('title', $title)->get();

        if ($menus->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Group not found.');
        }

        $count = $menus->count();
        PageMenu::where('title', $title)->delete();

        return redirect()->route('menu.index')
            ->with('success', "Successfully deleted group with {$count} menu items.");
    }
}
