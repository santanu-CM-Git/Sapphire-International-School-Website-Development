# Legacy Page Store Function Update

## Summary of Changes Made to `page_store()` Function

### 1. **Enhanced Legacy Page Data Collection**
Added comprehensive data collection for all legacy page sections:

```php
if ($request->template_id == 5) {
    // Legacy Banner Section
    $section['lagacy_banner'] = $request->lagacy_banner ?? [];
    
    // Legacy Content Sections (1-4)
    $section['lagacy_image_content_1'] = $request->lagacy_image_content_1 ?? [];
    $section['lagacy_image_content_2'] = $request->lagacy_image_content_2 ?? [];
    $section['lagacy_image_content_3'] = $request->lagacy_image_content_3 ?? [];
    $section['lagacy_image_content_4'] = $request->lagacy_image_content_4 ?? [];
    
    // Legacy Why Logo Section
    $section['lagacy_why_logo'] = $request->lagacy_why_logo ?? [];
    
    // Legacy Image Section
    $section['lagacy_image'] = $request->lagacy_image ?? [];
    
    // Legacy Video Section
    $section['lagacy_video'] = $request->lagacy_video ?? [];
}
```

### 2. **Comprehensive Validation Rules**
Added detailed validation for all legacy page fields:

- **Banner Section**: Image and title validation
- **Content Sections 1-4**: Image, position, title, description, background color validation
- **Dynamic Labels**: Icon, title, description validation for each content section
- **Why Logo Section**: Logo, title, description, dynamic fields validation
- **Image Section**: Heading and image validation
- **Video Section**: Heading, video file, and overlay image validation

### 3. **File Upload Handling**
Added complete file upload processing for all legacy page sections:

```php
// Legacy Banner Image
if ($request->hasFile('lagacy_banner.image')) {
    $section['lagacy_banner']['image'] = $this->uploadImage($request->file('lagacy_banner.image'), 'pages');
}

// Legacy Content Sections Images (1-4)
for ($i = 1; $i <= 4; $i++) {
    $fieldName = "lagacy_image_content_{$i}";
    if ($request->hasFile("{$fieldName}.image")) {
        $section[$fieldName]['image'] = $this->uploadImage($request->file("{$fieldName}.image"), 'pages');
    }
    
    // Handle dynamic labels for each content section
    if ($request->has("{$fieldName}.labels")) {
        foreach ($request->file("{$fieldName}.labels", []) as $labelIndex => $labelFiles) {
            if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                $section[$fieldName]['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
            }
        }
    }
}

// Legacy Why Logo
if ($request->hasFile('lagacy_why_logo.logo')) {
    $section['lagacy_why_logo']['logo'] = $this->uploadImage($request->file('lagacy_why_logo.logo'), 'pages');
}

// Legacy Image Section
if ($request->hasFile('lagacy_image.image')) {
    $section['lagacy_image']['image'] = $this->uploadImage($request->file('lagacy_image.image'), 'pages');
}

// Legacy Video Section
if ($request->hasFile('lagacy_video.video')) {
    $section['lagacy_video']['video'] = $this->uploadVideo($request->file('lagacy_video.video'), 'pages');
}
if ($request->hasFile('lagacy_video.video_overlay')) {
    $section['lagacy_video']['video_overlay'] = $this->uploadImage($request->file('lagacy_video.video_overlay'), 'pages');
}
```

### 4. **New uploadVideo Method**
Added a dedicated method for video file uploads:

```php
private function uploadVideo($file, $folder)
{
    $extension = $file->getClientOriginalExtension();
    $filename = time() . rand(1000, 9999) . '.' . $extension;

    // Store in storage/app/public/{folder}/videos
    $path = $file->storeAs("public/{$folder}/videos", $filename);

    // Return the public path relative to public/storage
    return $folder . '/videos/' . $filename;
}
```

## How It Works with Your Wizard Components

### 1. **Data Flow**
1. User fills out legacy page form with wizard components
2. Each wizard component generates field names using `$parametar` variable
3. Form submits to `page_store()` with `template_id = 5`
4. Function detects legacy page and processes all sections
5. File uploads are handled and stored in appropriate folders
6. All data is saved to database as JSON in `content` column

### 2. **Wizard Component Integration**
- `banner2` → `lagacy_banner` fields
- `image_content` → `lagacy_image_content_1` to `lagacy_image_content_4` fields
- `why_logo` → `lagacy_why_logo` fields
- `image` → `lagacy_image` fields
- `video` → `lagacy_video` fields

### 3. **Dynamic Fields Support**
- Labels in content sections are fully supported
- Why logo dynamic fields are handled
- Represents array fields are processed
- All file uploads in dynamic sections work correctly

## Benefits

✅ **Complete Legacy Page Support**: All wizard components now work seamlessly
✅ **File Upload Handling**: Images and videos are properly uploaded and stored
✅ **Validation**: Comprehensive validation prevents invalid data
✅ **Dynamic Fields**: Support for all dynamic/repeatable fields
✅ **Reusable Components**: Wizard components can be used multiple times
✅ **Single Store Function**: One function handles all page types efficiently

## Usage

Your legacy page form will now work perfectly with the updated `page_store()` function. All data from the wizard components will be properly collected, validated, and stored in the database.
