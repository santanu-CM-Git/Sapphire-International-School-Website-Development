# Fixed: Old Function Implementation in Wizard Components

## Problem
The submitted data was not being preserved in input fields when there were validation errors or when editing pages. The wizard components were only using `$page->content[$parametar]` to get old values, but when there's a validation error, the data is stored in Laravel's `old()` function.

## Solution
Updated all wizard components to use `old()` function with fallback to existing page data:

```php
// Before (only page data)
value="{{ $page->content[$parametar]['title'] ?? '' }}"

// After (old data with fallback to page data)
value="{{ old("$parametar.title", $page->content[$parametar]['title'] ?? '') }}"
```

## Files Updated

### 1. **image_content.blade.php**
- ✅ Added missing Image Position field
- ✅ Added missing Background Color field  
- ✅ Updated Title field to use `old()`
- ✅ Updated Description field to use `old()`
- ✅ Updated Image Position select to use `old()`
- ✅ Updated Background Color select to use `old()`
- ✅ Updated dynamic labels to use `old()`

### 2. **banner2.blade.php**
- ✅ Updated Title field to use `old()`

### 3. **why_logo.blade.php**
- ✅ Updated Title field to use `old()`
- ✅ Updated Description field to use `old()`
- ✅ Updated dynamic why_logo fields to use `old()`
- ✅ Updated represents fields to use `old()`

### 4. **image.blade.php**
- ✅ Updated Heading field to use `old()`

### 5. **video.blade.php**
- ✅ Updated Heading field to use `old()`

## How It Works Now

### **For New Pages (No Validation Errors)**
- `old()` returns `null`
- Falls back to `$page->content[$parametar]['field'] ?? ''`
- Shows empty fields

### **For Validation Errors**
- `old()` contains the submitted data
- Shows the user's input even after validation fails
- User doesn't lose their work

### **For Editing Existing Pages**
- `old()` returns `null` (no recent submission)
- Falls back to `$page->content[$parametar]['field']`
- Shows existing saved data

## Example Implementation

```php
// Text Input
<input type="text" name="{{ $parametar }}[title]" 
       value="{{ old("$parametar.title", $page->content[$parametar]['title'] ?? '') }}">

// Textarea
<textarea name="{{ $parametar }}[description]">
{{ old("$parametar.description", $page->content[$parametar]['description'] ?? '') }}
</textarea>

// Select Dropdown
<select name="{{ $parametar }}[img_position]">
    <option value="right" {{ (old("$parametar.img_position", $page->content[$parametar]['img_position'] ?? '')) == 'right' ? 'selected' : '' }}>Right</option>
    <option value="left" {{ (old("$parametar.img_position", $page->content[$parametar]['img_position'] ?? '')) == 'left' ? 'selected' : '' }}>Left</option>
</select>

// Dynamic Fields
@php
    $labels = old("$parametar.labels", $page->content[$parametar]['labels'] ?? []);
@endphp
```

## Benefits

✅ **Data Persistence**: User input is preserved during validation errors
✅ **Better UX**: Users don't lose their work when validation fails
✅ **Edit Support**: Existing page data is properly loaded when editing
✅ **Fallback System**: Graceful handling of both new and existing data
✅ **Consistent Behavior**: All wizard components now work the same way

## Testing

To test the fix:

1. **Fill out a legacy page form with invalid data** (e.g., missing required fields)
2. **Submit the form** - validation should fail
3. **Check that all fields retain their values** - no data should be lost
4. **Edit an existing page** - should show saved data
5. **Create a new page** - should show empty fields

The form now properly handles all scenarios and preserves user input! 🎉
