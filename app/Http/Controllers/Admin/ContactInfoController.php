<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contactInfos = ContactInfo::latest()->get();
        return view('admin.contact-info.index', compact('contactInfos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.contact-info.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'locations' => 'required|array|min:1',
            'locations.*.name' => 'required|string|max:255',
            'locations.*.address' => 'required|string',
            'locations.*.phone' => 'required|string|max:20',
            'locations.*.email' => 'required|email|max:255',
            'locations.*.map_iframe' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        ContactInfo::create([
            'title' => $request->title,
            'map_iframe' => null, // No longer using global map_iframe
            'content' => json_encode($request->locations)
        ]);

        return redirect()->route('admin.contact-info.index')
            ->with('success', 'Contact information created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ContactInfo $contactInfo)
    {
        $locations = json_decode($contactInfo->content, true) ?? [];
        return view('admin.contact-info.show', compact('contactInfo', 'locations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContactInfo $contactInfo)
    {
        $locations = json_decode($contactInfo->content, true) ?? [];
        return view('admin.contact-info.edit', compact('contactInfo', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContactInfo $contactInfo)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'locations' => 'required|array|min:1',
            'locations.*.name' => 'required|string|max:255',
            'locations.*.address' => 'required|string',
            'locations.*.phone' => 'required|string|max:20',
            'locations.*.email' => 'required|email|max:255',
            'locations.*.map_iframe' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $contactInfo->update([
            'title' => $request->title,
            'map_iframe' => null, // No longer using global map_iframe
            'content' => json_encode($request->locations)
        ]);

        return redirect()->route('admin.contact-info.index')
            ->with('success', 'Contact information updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ContactInfo $contactInfo)
    {
        $contactInfo->delete();

        return redirect()->route('admin.contact-info.index')
            ->with('success', 'Contact information deleted successfully.');
    }
}
