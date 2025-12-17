<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PageBuilder extends Controller
{
    // Template controller function
    public function template_create()
    {
        return view('admin.template.form', [
            'template' => Template::all()
        ]);
    }

    public function template_store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
            'view_file' => 'required',
            'frontend_view_file' => 'nullable'
        ]);

        $template = Template::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'view_file' => $request->view_file,
            'frontend_view_file' => $request->frontend_view_file
        ]);
        if ($template) {
            return redirect()->route('admin.template.create')->with('success', 'Template created successfully!');
        } else {
            return redirect()->route('admin.template.create')->with('error', 'Something Went Wrong!');
        }
    }

    public function template_list()
    {
        $templates = Template::withCount('pages')->get();
        return view('admin.template.list', [
            'templates' => $templates
        ]);
    }

    public function template_edit(Template $template)
    {
        //dd($template);
        return view('admin.template.edit', compact('template'));
    }

    public function template_update(Request $request, Template $template)
    {
        // validate incoming data
        $request->validate([
            'name'      => 'required|string',
            'slug'      => 'required|string|unique:templates,slug,' . $template->id,
            'view_file' => 'required|string',
            'frontend_view_file' => 'nullable|string'
        ]);

        // update template
        $template->update([
            'name'      => $request->name,
            'slug'      => $request->slug,
            'view_file' => $request->view_file,
            'frontend_view_file' => $request->frontend_view_file
        ]);

        return redirect()->route('admin.template.edit', $template->id)
            ->with('success', 'Template updated successfully!');
    }

    public function template_destroy(Template $template)
    {
        // Check if template is being used by any pages
        $pagesUsingTemplate = Page::where('templete_id', $template->id)->count();

        if ($pagesUsingTemplate > 0) {
            return redirect()->route('admin.template.list')
                ->with('error', "Cannot delete template '{$template->name}' because it is being used by {$pagesUsingTemplate} page(s). Please remove or reassign these pages first.");
        }

        $template->delete();
        return redirect()->route('admin.template.list')->with('success', 'Template deleted successfully!');
    }


    /// pages
    public function page_index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user && is_null($user->school_id);
        if ($isSuperAdmin) {
            // Super admin: view all pages
            $pages = Page::with('template')->get();
        } else {
            // Admin: restrict to assigned school
            $schoolSlug = $user?->school?->slug;
            $pages = Page::with('template')
                ->when($schoolSlug, function ($q) use ($schoolSlug) {
                    $q->where('school_slug', $schoolSlug);
                })
                ->get();
        }

        return view('admin.page.index', [
            'pages' => $pages,
            'isSuperAdmin' => $isSuperAdmin,
            'userSchoolSlug' => $user?->school?->slug
        ]);
    }

    public function page_create()
    {
        // dd($page->template->name);
        return view('admin.page.form', [
            'templates' => Template::all(),
            'schools' => \App\Models\School::all(),
            'inputs' => ''
        ]);
    }

    public function page_with_template(Request $request, $template_slug)
    {
        // dd($template_slug);
        $template = Template::where('slug', $template_slug)->first();
        // dd($template);
        return view('admin.page.form', [
            'templates' => Template::all(),
            'schools' => \App\Models\School::all(),
            'inputs' => $template,
            'template_slug' => $template_slug,
            'page' => null // Add null page for create mode
        ]);
    }



        public function page_store(Request $request)
        {
                // Auto-register template if missing (tolerate both spellings)
            if ($request->template_slug === 'ananad-vihar-home' || $request->template_slug === 'anand-vihar-home') {
                $tpl = Template::where('slug', $request->template_slug)->first();
                if (!$tpl) {
                    Template::create([
                        'name' => 'Anand Vihar Home',
                        'slug' => $request->template_slug,
                        'view_file' => 'ananad_vihar_home',
                        'frontend_view_file' => 'frontend.ananad_vihar_home',
                    ]);
                } else {
                    if (empty($tpl->frontend_view_file)) {
                        $tpl->update(['frontend_view_file' => 'frontend.ananad_vihar_home']);
                    }
                    if ($tpl->view_file !== 'ananad_vihar_home') {
                        $tpl->update(['view_file' => 'ananad_vihar_home']);
                    }
                }
            }

            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'template_slug' => 'required|exists:templates,slug'
            ]);

            // Convert template_slug to template_id
            $template = Template::where('slug', $request->template_slug)->first();
            $request->merge(['template_id' => $template->id]);

                // Feorm validation

                if ($request->template_slug == 'our-legacy') {
                    $request->validate([
                        // Legacy Banner Section
                        'lagacy_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_banner.title' => 'nullable|string',

                        // Legacy Content Sections (1-4)
                        'lagacy_image_content_1.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_1.title' => 'nullable|string',
                        'lagacy_image_content_1.description' => 'nullable|string',

                        'lagacy_image_content_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_2.title' => 'nullable|string',
                        'lagacy_image_content_2.description' => 'nullable|string',

                        'lagacy_image_content_3.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_3.title' => 'nullable|string',
                        'lagacy_image_content_3.description' => 'nullable|string',

                        'lagacy_image_content_4.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_4.title' => 'nullable|string',
                        'lagacy_image_content_4.description' => 'nullable|string',

                        // Dynamic labels validation
                        'lagacy_image_content_1.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_1.labels.*.title' => 'nullable|string',
                        'lagacy_image_content_1.labels.*.desc' => 'nullable|string',

                        'lagacy_image_content_2.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_2.labels.*.title' => 'nullable|string',
                        'lagacy_image_content_2.labels.*.desc' => 'nullable|string',

                        'lagacy_image_content_3.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_3.labels.*.title' => 'nullable|string',
                        'lagacy_image_content_3.labels.*.desc' => 'nullable|string',

                        'lagacy_image_content_4.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_image_content_4.labels.*.title' => 'nullable|string',
                        'lagacy_image_content_4.labels.*.desc' => 'nullable|string',

                        // Legacy Why Logo Section
                        'lagacy_why_logo.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'lagacy_why_logo.title' => 'nullable|string',
                        'lagacy_why_logo.description' => 'nullable|string',

                        // Dynamic Why Logo fields
                        'lagacy_why_logo.why_logo.*.title' => 'nullable|string',
                        'lagacy_why_logo.why_logo.*.description' => 'nullable|string',
                        'lagacy_why_logo.represents.*' => 'nullable|string',

                        // Legacy Image Section
                        'lagacy_image.heading' => 'nullable|string',
                        'lagacy_image.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                        // Legacy Video Section
                        'lagacy_video.heading' => 'nullable|string',
                        'lagacy_video.video' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv', // 10MB max for video
                        'lagacy_video.video_overlay' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    ], [
                        // Custom error messages
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                        'lagacy_video.video.mimes' => 'The video must be a file of type: mp4, avi, mov, wmv, flv.',
                        'lagacy_video.video.max' => 'The video may not be greater than 10MB.',
                    ]);
                } elseif ($request->template_slug == 'facilitators-enablement') {
                    $request->validate([
                        // Facilitator Enablement Banner Section
                        'facilitator_enablement_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'facilitator_enablement_banner.title' => 'nullable|string',

                        // Facilitator Content Section - First
                        'facilitator_enablement_facilitator_content.first.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'facilitator_enablement_facilitator_content.first.heading' => 'nullable|string',
                        'facilitator_enablement_facilitator_content.first.description' => 'nullable|string',

                        // Facilitator Content Section - Second
                        'facilitator_enablement_facilitator_content.second.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'facilitator_enablement_facilitator_content.second.title' => 'nullable|string',
                        'facilitator_enablement_facilitator_content.second.description' => 'nullable|string',
                        'facilitator_enablement_facilitator_content.second.subtitle' => 'nullable|string',
                        'facilitator_enablement_facilitator_content.second.text_area' => 'nullable|string',

                        // Facilitator Content Section - Third
                        'facilitator_enablement_facilitator_content.third.image_one' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'facilitator_enablement_facilitator_content.third.image_two' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'facilitator_enablement_facilitator_content.third.content' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'admission-procedure') {
                    $request->validate([
                        // Admission Procedure Banner Section
                        'admission_procedure_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'admission_procedure_banner.title' => 'nullable|string',

                        // Admission Procedure Content Box 2
                        'admission_procedure_content_box_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'admission_procedure_content_box_2.title' => 'nullable|string',
                        'admission_procedure_content_box_2.description' => 'nullable|string',

                        // Admission Procedure Point Box One
                        'admission_procedure_point_box_one.title' => 'nullable|string',
                        'admission_procedure_point_box_one.points.*' => 'nullable|string',

                        // Admission Procedure Point Box Two
                        'admission_procedure_point_box_two.title' => 'nullable|string',
                        'admission_procedure_point_box_two.points.*' => 'nullable|string',

                        // Admission Procedure Point Box Three
                        'admission_procedure_point_box_three.title' => 'nullable|string',
                        'admission_procedure_point_box_three.points.*' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'programs-for-careers') {
                    $request->validate([
                        // Programs for Careers Banner Section
                        'programs_career_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'programs_career_banner.title' => 'nullable|string',

                        // Programs for Careers Content Box 4
                        'programs_career_content_box_4.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'programs_career_content_box_4.title' => 'nullable|string',
                        'programs_career_content_box_4.description' => 'nullable|string',
                        'programs_career_content_box_4.sub_title' => 'nullable|string',

                        // Programs for Careers Point Box
                        'programs_career_point_box.title' => 'nullable|string',
                        'programs_career_point_box.points.*' => 'nullable|string',

                        // Programs for Careers Candidates Apply
                        'programs_career_candidates_apply.title' => 'nullable|string',
                        'programs_career_candidates_apply.button_link' => 'nullable|url',
                        'programs_career_candidates_apply.content' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'professional-development-programs') {
                    $request->validate([
                        // Professional Development Programs Banner Section
                        'professional_development_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'professional_development_banner.title' => 'nullable|string',

                        // Professional Development Programs Image Content
                        'professional_development_image_content.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'professional_development_image_content.title' => 'nullable|string',
                        'professional_development_image_content.description' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'alums_and_beyond') {
                    $request->validate([
                        // Alums and Beyond Banner Section
                        'alums_beyond_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'alums_beyond_banner.title' => 'nullable|string',

                        // Alums and Beyond Content
                        'alums_beyond_alums_and_beyond.title' => 'nullable|string',
                        'alums_beyond_alums_and_beyond.description' => 'nullable|string',
                        'alums_beyond_alums_and_beyond.main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'alums_beyond_alums_and_beyond.subtitle' => 'nullable|string',
                        'alums_beyond_alums_and_beyond.alumnis.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'alums_beyond_alums_and_beyond.alumnis.*.text' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'withdrawal-and-transfer-certificate') {
                    $request->validate([
                        // Withdrawal Transfer Banner Section
                        'withdrawl_transfer_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'withdrawl_transfer_banner.title' => 'nullable|string',

                        // Withdrawal Rules Section
                        'withdrawl_transfer_rules.heading' => 'nullable|string',
                        'withdrawl_transfer_rules.sections.*.title' => 'nullable|string',
                        'withdrawl_transfer_rules.sections.*.points.*' => 'nullable|string',

                        // Transfer Certificate Section
                        'transfer_certificate.heading' => 'nullable|string',
                        'transfer_certificate.certificates.*.title' => 'nullable|string',
                        'transfer_certificate.certificates.*.url' => 'nullable|url',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                        '*.url' => 'The :attribute must be a valid URL.',
                    ]);
                } elseif ($request->template_slug == 'home') {
                    // Custom validation for gallery images to handle mixed file/hidden inputs
                    $validator = \Validator::make($request->all(), [
                        // Banner Section
                        'banner.title' => 'nullable|string',
                        'banner.subtitle' => 'nullable|string',
                        'banner.linktext' => 'nullable|string',
                        'banner.link' => 'nullable|url',
                        'banner.image' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm,jpeg,png,jpg,gif,svg',
                        'banner.sm_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                        // Welcome Section
                        'welcome.heading' => 'nullable|string',
                        'welcome.content' => 'nullable|string',
                        'welcome.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'welcome.sm_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'welcome.label.*.label' => 'nullable|string',
                        'welcome.label.*.details' => 'nullable|string',

                        // Education & Facilities Section
                        'education_facilities.title' => 'nullable|string',
                        'education_facilities.description' => 'nullable|string',
                        'education_facilities.facilities.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'education_facilities.facilities.*.label' => 'nullable|string',
                        'education_facilities.stats.*.number' => 'nullable|string',
                        'education_facilities.stats.*.description' => 'nullable|string',

                        // Why Sapphire Section
                        'why_sapphire.heading' => 'nullable|string',
                        'why_sapphire.features.*.number' => 'nullable|string',
                        'why_sapphire.features.*.title' => 'nullable|string',
                        'why_sapphire.features.*.description' => 'nullable|string',
                        'why_sapphire.features.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                        // Curriculum Section
                        'curriculum.title' => 'nullable|string',
                        'curriculum.description' => 'nullable|string',
                        'curriculum.cta_text' => 'nullable|string',
                        'curriculum.levels.*.tab_label' => 'nullable|string',
                        'curriculum.levels.*.tab_sub' => 'nullable|string',
                        'curriculum.levels.*.card_heading' => 'nullable|string',
                        'curriculum.levels.*.age_range' => 'nullable|string',
                        'curriculum.levels.*.description' => 'nullable|string',
                        'curriculum.levels.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'curriculum.levels.*.button' => 'nullable|string',

                        // Gallery Section
                        'gallery.title' => 'nullable|string',
                        'gallery.subtitle' => 'nullable|string',
                        'gallery.images.*' => 'nullable',

                        // Community Section
                        'community.title' => 'nullable|string',
                        'community.subtitle' => 'nullable|string',
                        'community.link_text' => 'nullable|string',
                        'community.link' => 'nullable|string',
                        'community.images' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg',

                        // Collaboration Section
                        'collaborations.logos.*' => 'nullable',

                        // Testimonial Section
                        'testimonials.title' => 'nullable|string',
                        'testimonials.items.*.name' => 'nullable|string',
                        'testimonials.items.*.relation' => 'nullable|string',
                        'testimonials.items.*.thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'testimonials.items.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm',

                        // Voice Section
                        'voices.title' => 'nullable|string',
                        'voices.description' => 'nullable|string',
                        'voices.cta_text' => 'nullable|string',
                        'voices.items.*.name' => 'nullable|string',
                        'voices.items.*.designation' => 'nullable|string',
                        'voices.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'voices.items.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                        '*.url' => 'The :attribute must be a valid URL.',
                    ]);

                    // Add custom validation for gallery images
                    $validator->after(function ($validator) use ($request) {
                        if ($request->has('gallery.images')) {
                            $images = $request->gallery['images'] ?? [];
                            foreach ($images as $index => $image) {
                                if ($request->hasFile("gallery.images.{$index}")) {
                                    $file = $request->file("gallery.images.{$index}");
                                    if (!in_array($file->getClientMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'])) {
                                        $validator->errors()->add("gallery.images.{$index}", "The gallery.images.{$index} must be a file of type: jpeg, png, jpg, gif, svg.");
                                    }
                                }
                            }
                        }
                    });

                    // Add custom validation for collaboration logos
                    $validator->after(function ($validator) use ($request) {
                        if ($request->has('collaborations.logos')) {
                            $logos = $request->collaborations['logos'] ?? [];
                            foreach ($logos as $index => $logo) {
                                if ($request->hasFile("collaborations.logos.{$index}")) {
                                    $file = $request->file("collaborations.logos.{$index}");
                                    if (!in_array($file->getClientMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'])) {
                                        $validator->errors()->add("collaborations.logos.{$index}", "The collaborations.logos.{$index} must be a file of type: jpeg, png, jpg, gif, svg.");
                                    }
                                }
                            }
                        }
                    });

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator)->withInput();
                    }
                }

                if ($request->template_slug == 'our-core-values') {
                    $request->validate([
                        // Core Values Banner Section
                        'corevalue_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'corevalue_banner.title' => 'nullable|string',

                        // Core Values Image Content Section
                        'corevalue_image_content.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'corevalue_image_content.title' => 'nullable|string',
                        'corevalue_image_content.description' => 'nullable|string',

                        // Dynamic labels validation for core value image content
                        'corevalue_image_content.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'corevalue_image_content.labels.*.title' => 'nullable|string',
                        'corevalue_image_content.labels.*.desc' => 'nullable|string',

                        // Core Values What We Stand For Section
                        'corevalue_what_stand_for.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'corevalue_what_stand_for.title' => 'nullable|string',
                        'corevalue_what_stand_for.description' => 'nullable|string',

                        // Dynamic core values validation
                        'corevalue_what_stand_for.values.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'corevalue_what_stand_for.values.*.title' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                }

                if ($request->template_slug == 'leader-message') {
                    $request->validate([
                        // Why Sapphire Banner Section
                        'why_sapphire_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'why_sapphire_banner.title' => 'nullable|string',

                        // Why Sapphire School Section
                        'why_sapphire_school.heading' => 'nullable|string',
                        'why_sapphire_school.description' => 'nullable|string',
                        'why_sapphire_school.items.*.title' => 'nullable|string',
                        'why_sapphire_school.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'why_sapphire_school.items.*.link' => 'nullable|url',

                        // Our Differentiator Section
                        'our_differentiator.heading' => 'nullable|string',
                        'our_differentiator.description' => 'nullable|string',
                        'our_differentiator.ginie_title' => 'nullable|string',
                        'our_differentiator.intro_vision' => 'nullable|string',
                        'our_differentiator.ginie_unique_desc' => 'nullable|string',
                        'our_differentiator.empowering_desc' => 'nullable|string',
                        'our_differentiator.unique_points.*' => 'nullable|string',

                        // Student Led Conference Section
                        'why_sapphire_student_led_conference.heading' => 'nullable|string',
                        'why_sapphire_student_led_conference.description' => 'nullable|string',
                        'why_sapphire_student_led_conference.blocks.*.title' => 'nullable|string',
                        'why_sapphire_student_led_conference.blocks.*.description' => 'nullable|string',

                        // Big Content Image Section
                        'why_sapphire_big_content_image.heading' => 'nullable|string',
                        'why_sapphire_big_content_image.description' => 'nullable|string',
                        'why_sapphire_big_content_image.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'why_sapphire_big_content_image.image_position' => 'nullable|in:left,right',
                        'why_sapphire_big_content_image.blocks.*.title' => 'nullable|string',
                        'why_sapphire_big_content_image.blocks.*.description' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                        '*.url' => 'The :attribute must be a valid URL.',
                    ]);
                }

                if ($request->template_slug == 'parent-as-partners') {
                    $request->validate([
                        // Parent Partners Banner Section
                        'parent_partners_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'parent_partners_banner.title' => 'nullable|string',

                        // Parent Partners Content Box 3 Section
                        'parent_partners_content_box_3.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'parent_partners_content_box_3.title' => 'nullable|string',
                        'parent_partners_content_box_3.subtitle' => 'nullable|string',
                        'parent_partners_content_box_3.description' => 'nullable|string',
                        'parent_partners_content_box_3.points.*' => 'nullable|string',

                        // Parent Partners Content Grid Section
                        'parent_partners_content_grid.title' => 'nullable|string',
                        'parent_partners_content_grid.description' => 'nullable|string',
                        'parent_partners_content_grid.items.*.title' => 'nullable|string',
                        'parent_partners_content_grid.items.*.description' => 'nullable|string',
                        'parent_partners_content_grid.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                        // Parent Partners Image Content Grid Section
                        'parent_partners_image_content_grid.title' => 'nullable|string',
                        'parent_partners_image_content_grid.description' => 'nullable|string',
                        'parent_partners_image_content_grid.items.*.title' => 'nullable|string',
                        'parent_partners_image_content_grid.items.*.description' => 'nullable|string',
                        'parent_partners_image_content_grid.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                        // Parent Partners Points Box Section
                        'parent_partners_point_box.title' => 'nullable|string',
                        'parent_partners_point_box.description' => 'nullable|string',
                        'parent_partners_point_box.points.*' => 'nullable|string',

                        // Parent Partners Collaboration Section
                        'parent_partners_collaboration.heading' => 'nullable|string',
                        'parent_partners_collaboration.description' => 'nullable|string',
                        'parent_partners_collaboration.items.*.title' => 'nullable|string',
                        'parent_partners_collaboration.items.*.description' => 'nullable|string',
                        'parent_partners_collaboration.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                }

                if ($request->template_slug == 'withdrawal_transfer') {
                    $request->validate([
                        // Withdrawal Transfer Banner Section
                        'withdrawl_transfer_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'withdrawl_transfer_banner.title' => 'nullable|string',

                        // Withdrawal Transfer Rules Section
                        'withdrawl_transfer_rules.heading' => 'nullable|string',
                        'withdrawl_transfer_rules.sections.*.title' => 'nullable|string',
                        'withdrawl_transfer_rules.sections.*.points.*' => 'nullable|string',

                        // Transfer Certificate Section
                        'transfer_certificate.heading' => 'nullable|string',
                        'transfer_certificate.certificates.*.title' => 'nullable|string',
                        'transfer_certificate.certificates.*.url' => 'nullable|url',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                        '*.url' => 'The :attribute must be a valid URL.',
                    ]);
                } elseif ($request->template_slug == 'incredible-stories') {
                    $request->validate([
                        // Stories Banner Section
                        'stories_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'stories_banner.main_title' => 'nullable|string',
                        'stories_banner.sub_title' => 'nullable|string',
                        'stories_banner.short_details' => 'nullable|string',
                        'stories_banner.button_text' => 'nullable|string',
                        'stories_banner.button_link' => 'nullable|string',
                        'stories_banner.blocks.*.video_link' => 'nullable|string',


                        // Stories Content Box
                        'stories_content_box_2.title' => 'nullable|string',
                        'stories_content_box_2.description' => 'nullable|string',
                        'stories_content_box_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'stories_content_box_2.points.*' => 'nullable|string',


                        // Role Models Section
                        'stories_role_model.heading_tagline' => 'nullable|string',
                        'stories_role_model.description_tagline' => 'nullable|string',
                        'stories_role_model.stories_tagline.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                        'stories_role_model.stories_tagline.*.video_url' => 'nullable|string',
                        'stories_role_model.stories_tagline.*.title' => 'nullable|string',
                        'stories_role_model.stories_tagline.*.tagline' => 'nullable|string',
                    ], [
                        '*.image' => 'The :attribute must be a valid image file.',
                        '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                        '*.max' => 'The :attribute may not be greater than 2MB.',
                    ]);
                } elseif ($request->template_slug == 'faq') {
                    // FAQ page sections
                    $request->validate([
                        // Add any additional validation rules for FAQ page
                    ], [
                        // Add any custom error messages for FAQ page
                    ]);
                }

                // Set sections
                $section = [];

                if ($request->template_slug == 'home') {
                    // Assign sections from request
                    $section['banner'] = $request->banner ?? [];
                    $section['welcome'] = $request->welcome ?? [];
                    $section['education_facilities'] = $request->education_facilities ?? [];
                    $section['why_sapphire'] = $request->why_sapphire ?? [];
                    $section['curriculum'] = $request->curriculum ?? [];
                    $section['gallery'] = $request->gallery ?? [];
                    $section['community'] = $request->community ?? [];
                    $section['collaborations'] = $request->collaborations ?? [];
                    $section['testimonials'] = $request->testimonials ?? [];
                    $section['voices'] = $request->voices ?? [];
                } elseif ($request->template_slug == 'withdrawal_transfer') {
                    // Withdrawal Transfer page sections
                    $section['withdrawl_transfer_banner'] = $request->withdrawl_transfer_banner ?? [];
                    $section['withdrawl_transfer_rules'] = $request->withdrawl_transfer_rules ?? [];
                    $section['transfer_certificate'] = $request->transfer_certificate ?? [];
                } elseif ($request->template_slug == 'incredible-stories') {
                    // Incredible Stories page sections
                    $section['stories_banner'] = $request->stories_banner ?? [];
                    $section['stories_content_box_2'] = $request->stories_content_box_2 ?? [];
                    $section['stories_role_model'] = $request->stories_role_model ?? [];
                } elseif ($request->template_slug == 'faq') {
                    // FAQ page sections
                    $section['faq_section'] = $request->faq_section ?? [];
                } elseif ($request->template_slug == 'ananad-vihar-home' || $request->template_slug == 'anand-vihar-home') {
                    // Anand Vihar Home custom sections
                    $section['ananad_vihar_home_banner'] = $request->ananad_vihar_home_banner ?? [];
                    $section['ananad_vihar_home_section2'] = $request->ananad_vihar_home_section2 ?? [];
                    $section['ananad_vihar_home_programs_gallery'] = $request->ananad_vihar_home_programs_gallery ?? [];
                    $section['ananad_vihar_home_main_gallery'] = $request->ananad_vihar_home_main_gallery ?? [];
                    $section['ananad_vihar_home_testimonial'] = $request->ananad_vihar_home_testimonial ?? [];
                    $section['ananad_vihar_home_counters'] = $request->ananad_vihar_home_counters ?? [];
                }








                // File Uploads
                if ($request->template_slug == 'home') {
                    // Banner
                    if ($request->hasFile('banner.image')) {
                        $section['banner']['image'] = $this->uploadImage($request->file('banner.image'), 'pages');
                    }
                    if ($request->hasFile('banner.sm_image')) {
                        $section['banner']['sm_image'] = $this->uploadImage($request->file('banner.sm_image'), 'pages');
                    }

                    // Welcome
                    if ($request->hasFile('welcome.image')) {
                        $section['welcome']['image'] = $this->uploadImage($request->file('welcome.image'), 'pages');
                    }
                    if ($request->hasFile('welcome.sm_image')) {
                        $section['welcome']['sm_image'] = $this->uploadImage($request->file('welcome.sm_image'), 'pages');
                    }

                    // Education Facilities
                    if (isset($request->education_facilities['facilities'])) {
                        foreach ($request->file('education_facilities.facilities', []) as $index => $facility) {
                            if (isset($facility['icon'])) {
                                $section['education_facilities']['facilities'][$index]['icon'] =
                                    $this->uploadImage($facility['icon'], 'pages');
                            }
                        }
                    }

                    // Why Sapphire Features
                    if ($request->has('why_sapphire.features')) {
                        foreach ($request->file('why_sapphire.features', []) as $index => $feature) {
                            if (isset($feature['image']) && $feature['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['why_sapphire']['features'][$index]['image'] =
                                    $this->uploadImage($feature['image'], 'pages');
                            } else {
                                $section['why_sapphire']['features'][$index]['image'] = $request->input("old_images.$index");
                            }
                        }
                    }

                    // Curriculum
                    if (isset($request->curriculum['levels'])) {
                        foreach ($request->curriculum['levels'] as $index => $level) {
                            if ($request->hasFile("curriculum.levels.$index.image")) {
                                $uploadedImage = $request->file("curriculum.levels.$index.image");
                                $imagePath = $this->uploadImage($uploadedImage, 'pages');
                                $section['curriculum']['levels'][$index]['image'] = $imagePath;
                            } else {
                                $section['curriculum']['levels'][$index]['image'] = $request->input("old_curriculum_images.$index");
                            }
                        }
                    }

                    // Gallery
                    if (isset($request->gallery['images'])) {
                        foreach ($request->gallery['images'] as $index => $file) {
                            if ($file && $request->hasFile("gallery.images.$index")) {
                                $uploadedImage = $request->file("gallery.images.$index");
                                $imagePath = $this->uploadImage($uploadedImage, 'pages/gallery');
                                $section['gallery']['images'][$index] = $imagePath;
                            } else {
                                $section['gallery']['images'][$index] = $request->input("old_gallery_images.$index") ?? null;
                            }
                        }
                    }

                    // Community
                    if ($request->hasFile('community.images')) {
                        $section['community']['images'] = $this->uploadImage($request->file('community.images'), 'pages');
                    }

                    // Collaborations
                    if ($request->hasFile('collaborations.logos')) {
                        foreach ($request->file('collaborations.logos') as $index => $file) {
                            if ($file) {
                                $filename = time() . "_collab_{$index}." . $file->getClientOriginalExtension();
                                $file->storeAs('public/page', $filename);
                                $section['collaborations']['logos'][$index] = 'page/' . $filename;
                            }
                        }
                    }
                }

                // Handle uploads for ananad/anand-vihar-home
                if ($request->template_slug == 'ananad-vihar-home' || $request->template_slug == 'anand-vihar-home') {
                    // Banner image
                    if ($request->hasFile('ananad_vihar_home_banner.image')) {
                        $section['ananad_vihar_home_banner']['image'] = $this->uploadImage($request->file('ananad_vihar_home_banner.image'), 'pages');
                    } else {
                        $section['ananad_vihar_home_banner']['image'] = $request->ananad_vihar_home_banner['existing_image'] ?? ($section['ananad_vihar_home_banner']['image'] ?? null);
                    }

                    // Section2 items (title + banner)
                    $sec2Items = $request->input('ananad_vihar_home_section2.items', []);
                    foreach (array_keys($sec2Items) as $idx) {
                        if ($request->hasFile("ananad_vihar_home_section2.items.$idx.image")) {
                            $section['ananad_vihar_home_section2']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_section2.items.$idx.image"), 'pages');
                        } else {
                            $section['ananad_vihar_home_section2']['items'][$idx]['image'] = $request->input("ananad_vihar_home_section2.items.$idx.existing_image");
                        }
                    }

                    // Programs gallery items (title + years + image)
                    $pgItems = $request->input('ananad_vihar_home_programs_gallery.items', []);
                    foreach (array_keys($pgItems) as $idx) {
                        if ($request->hasFile("ananad_vihar_home_programs_gallery.items.$idx.image")) {
                            $section['ananad_vihar_home_programs_gallery']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_programs_gallery.items.$idx.image"), 'pages');
                        } else {
                            $section['ananad_vihar_home_programs_gallery']['items'][$idx]['image'] = $request->input("ananad_vihar_home_programs_gallery.items.$idx.existing_image");
                        }
                        // text fields for each program item
                        $itemData = $request->input("ananad_vihar_home_programs_gallery.items.$idx", []);
                        if (isset($itemData['title'])) {
                            $section['ananad_vihar_home_programs_gallery']['items'][$idx]['title'] = $itemData['title'];
                        }
                        if (isset($itemData['years'])) {
                            $section['ananad_vihar_home_programs_gallery']['items'][$idx]['years'] = $itemData['years'];
                        }
                    }

                    // Store section level title/description for programs gallery
                    if ($request->has('ananad_vihar_home_programs_gallery.title')) {
                        $section['ananad_vihar_home_programs_gallery']['title'] = $request->input('ananad_vihar_home_programs_gallery.title');
                    }
                    if ($request->has('ananad_vihar_home_programs_gallery.description')) {
                        $section['ananad_vihar_home_programs_gallery']['description'] = $request->input('ananad_vihar_home_programs_gallery.description');
                    }

                    // Testimonial items (image per testimonial)
                    $tItems = $request->input('ananad_vihar_home_testimonial.items', []);
                    foreach (array_keys($tItems) as $idx) {
                        if ($request->hasFile("ananad_vihar_home_testimonial.items.$idx.image")) {
                            $section['ananad_vihar_home_testimonial']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_testimonial.items.$idx.image"), 'pages');
                        } else {
                            $section['ananad_vihar_home_testimonial']['items'][$idx]['image'] = $request->input("ananad_vihar_home_testimonial.items.$idx.existing_image");
                        }
                    }

                    // Main gallery image (single)
                    if ($request->hasFile('ananad_vihar_home_main_gallery.image')) {
                        $section['ananad_vihar_home_main_gallery']['image'] = $this->uploadImage($request->file('ananad_vihar_home_main_gallery.image'), 'pages/gallery');
                    } else {
                        $section['ananad_vihar_home_main_gallery']['image'] = $request->input('ananad_vihar_home_main_gallery.existing_image');
                    }
                }

                if ($request->template_slug == 'our-legacy') {

                    // Legacy Banner Section
                    $section['lagacy_banner'] = $request->lagacy_banner ?? [];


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
                }

                // Handle file uploads for core values page (template_slug == 'our-core-values')
                if ($request->template_slug == 'our-core-values') {
                    // Core Values Banner Image
                    if ($request->hasFile('corevalue_banner.image')) {
                        $section['corevalue_banner']['image'] = $this->uploadImage($request->file('corevalue_banner.image'), 'pages');
                    }

                    // Core Values Image Content
                    if ($request->hasFile('corevalue_image_content.image')) {
                        $section['corevalue_image_content']['image'] = $this->uploadImage($request->file('corevalue_image_content.image'), 'pages');
                    }

                    // Handle dynamic labels for core value image content
                    if ($request->has('corevalue_image_content.labels')) {
                        foreach ($request->file('corevalue_image_content.labels', []) as $labelIndex => $labelFiles) {
                            $removeFlag = $request->input("corevalue_image_content.labels.$labelIndex.remove");
                            if ((string)$removeFlag === '1') { continue; }
                            if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['corevalue_image_content']['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
                            }
                        }
                    }

                    // Core Values What We Stand For
                    if ($request->hasFile('corevalue_what_stand_for.image')) {
                        $section['corevalue_what_stand_for']['image'] = $this->uploadImage($request->file('corevalue_what_stand_for.image'), 'pages');
                    }

                    // Handle dynamic core values
                    if ($request->has('corevalue_what_stand_for.values')) {
                        foreach ($request->file('corevalue_what_stand_for.values', []) as $valueIndex => $valueFiles) {
                            $removeFlag = $request->input("corevalue_what_stand_for.values.$valueIndex.remove");
                            if ((string)$removeFlag === '1') { continue; }
                            if (isset($valueFiles['icon']) && $valueFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['corevalue_what_stand_for']['values'][$valueIndex]['icon'] = $this->uploadImage($valueFiles['icon'], 'pages');
                            }
                        }
                    }
                }

                // Handle file uploads for why sapphire page (template_slug == 'why-sapphire')
                if ($request->template_slug == 'why-sapphire') {
                    // Why Sapphire Banner Image
                    if ($request->hasFile('why_sapphire_banner.image')) {
                        $section['why_sapphire_banner']['image'] = $this->uploadImage($request->file('why_sapphire_banner.image'), 'pages');
                    }

                    // Why Sapphire School Items Images
                    if ($request->has('why_sapphire_school.items')) {
                        foreach ($request->file('why_sapphire_school.items', []) as $itemIndex => $itemFiles) {
                            if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['why_sapphire_school']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                            }
                        }

                        // Also store the text data for school items
                        foreach ($request->input('why_sapphire_school.items', []) as $itemIndex => $itemData) {
                            if (isset($itemData['title'])) {
                                $section['why_sapphire_school']['items'][$itemIndex]['title'] = $itemData['title'];
                            }
                            if (isset($itemData['link'])) {
                                $section['why_sapphire_school']['items'][$itemIndex]['link'] = $itemData['link'];
                            }
                        }
                    }

                    // Our Differentiator Image
                    if ($request->hasFile('our_differentiator.image')) {
                        $section['our_differentiator']['image'] = $this->uploadImage($request->file('our_differentiator.image'), 'pages');
                    }

                    // Big Content Image
                    if ($request->hasFile('why_sapphire_big_content_image.image')) {
                        $section['why_sapphire_big_content_image']['image'] = $this->uploadImage($request->file('why_sapphire_big_content_image.image'), 'pages');
                    }

                    // Store text data for why_sapphire_banner
                    if ($request->has('why_sapphire_banner.title')) {
                        $section['why_sapphire_banner']['title'] = $request->input('why_sapphire_banner.title');
                    }

                    // Store text data for why_sapphire_school
                    if ($request->has('why_sapphire_school.heading')) {
                        $section['why_sapphire_school']['heading'] = $request->input('why_sapphire_school.heading');
                    }
                    if ($request->has('why_sapphire_school.description')) {
                        $section['why_sapphire_school']['description'] = $request->input('why_sapphire_school.description');
                    }

                    // Store text data for our_differentiator
                    if ($request->has('our_differentiator.heading')) {
                        $section['our_differentiator']['heading'] = $request->input('our_differentiator.heading');
                    }
                    if ($request->has('our_differentiator.description')) {
                        $section['our_differentiator']['description'] = $request->input('our_differentiator.description');
                    }
                    if ($request->has('our_differentiator.ginie_title')) {
                        $section['our_differentiator']['ginie_title'] = $request->input('our_differentiator.ginie_title');
                    }
                    if ($request->has('our_differentiator.intro_vision')) {
                        $section['our_differentiator']['intro_vision'] = $request->input('our_differentiator.intro_vision');
                    }
                    if ($request->has('our_differentiator.ginie_unique_desc')) {
                        $section['our_differentiator']['ginie_unique_desc'] = $request->input('our_differentiator.ginie_unique_desc');
                    }
                    if ($request->has('our_differentiator.empowering_desc')) {
                        $section['our_differentiator']['empowering_desc'] = $request->input('our_differentiator.empowering_desc');
                    }

                    // Handle dynamic unique points for our_differentiator
                    if ($request->has('our_differentiator.unique_points')) {
                        $section['our_differentiator']['unique_points'] = $request->input('our_differentiator.unique_points', []);
                    }

                    // Store text data for student_led_conference
                    if ($request->has('why_sapphire_student_led_conference.heading')) {
                        $section['why_sapphire_student_led_conference']['heading'] = $request->input('why_sapphire_student_led_conference.heading');
                    }
                    if ($request->has('why_sapphire_student_led_conference.description')) {
                        $section['why_sapphire_student_led_conference']['description'] = $request->input('why_sapphire_student_led_conference.description');
                    }

                    // Handle dynamic blocks for student_led_conference
                    if ($request->has('why_sapphire_student_led_conference.blocks')) {
                        $section['why_sapphire_student_led_conference']['blocks'] = $request->input('why_sapphire_student_led_conference.blocks', []);
                    }

                    // Store text data for big_content_image
                    if ($request->has('why_sapphire_big_content_image.heading')) {
                        $section['why_sapphire_big_content_image']['heading'] = $request->input('why_sapphire_big_content_image.heading');
                    }
                    if ($request->has('why_sapphire_big_content_image.description')) {
                        $section['why_sapphire_big_content_image']['description'] = $request->input('why_sapphire_big_content_image.description');
                    }
                    if ($request->has('why_sapphire_big_content_image.image_position')) {
                        $section['why_sapphire_big_content_image']['image_position'] = $request->input('why_sapphire_big_content_image.image_position');
                    }

                    // Handle dynamic blocks for big_content_image
                    if ($request->has('why_sapphire_big_content_image.blocks')) {
                        $section['why_sapphire_big_content_image']['blocks'] = $request->input('why_sapphire_big_content_image.blocks', []);
                    }
                }

                // Handle file uploads for parent as partners page (template_slug == 'parent-as-partners')
                if ($request->template_slug == 'parent-as-partners') {
                    // Parent Partners Banner Image
                    if ($request->hasFile('parent_partners_banner.image')) {
                        $section['parent_partners_banner']['image'] = $this->uploadImage($request->file('parent_partners_banner.image'), 'pages');
                    }

                    // Parent Partners Content Box 3 Image
                    if ($request->hasFile('parent_partners_content_box_3.image')) {
                        $section['parent_partners_content_box_3']['image'] = $this->uploadImage($request->file('parent_partners_content_box_3.image'), 'pages');
                    }

                    // Parent Partners Content Grid Items Images
                    if ($request->has('parent_partners_content_grid.items')) {
                        foreach ($request->file('parent_partners_content_grid.items', []) as $itemIndex => $itemFiles) {
                            $remove = $request->input("parent_partners_content_grid.items.$itemIndex.remove");
                            if ((string)$remove === '1') { continue; }
                            if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['parent_partners_content_grid']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                            } else {
                                $existing = $request->input("parent_partners_content_grid.items.$itemIndex.existing_image");
                                if ($existing) {
                                    $section['parent_partners_content_grid']['items'][$itemIndex]['image'] = $existing;
                                }
                            }
                        }
                    }

                    // Parent Partners Image Content Grid Items Images
                    if ($request->has('parent_partners_image_content_grid.items')) {
                        foreach ($request->file('parent_partners_image_content_grid.items', []) as $itemIndex => $itemFiles) {
                            $remove = $request->input("parent_partners_image_content_grid.items.$itemIndex.remove");
                            if ((string)$remove === '1') { continue; }
                            if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['parent_partners_image_content_grid']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                            } else {
                                $existing = $request->input("parent_partners_image_content_grid.items.$itemIndex.existing_image");
                                if ($existing) {
                                    $section['parent_partners_image_content_grid']['items'][$itemIndex]['image'] = $existing;
                                }
                            }
                        }
                    }

                    // Parent Partners Collaboration Items Images
                    if ($request->has('parent_partners_collaboration.items')) {
                        foreach ($request->file('parent_partners_collaboration.items', []) as $itemIndex => $itemFiles) {
                            $remove = $request->input("parent_partners_collaboration.items.$itemIndex.remove");
                            if ((string)$remove === '1') { continue; }
                            if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['parent_partners_collaboration']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                            } else {
                                $existing = $request->input("parent_partners_collaboration.items.$itemIndex.existing_image");
                                if ($existing) {
                                    $section['parent_partners_collaboration']['items'][$itemIndex]['image'] = $existing;
                                }
                            }
                        }
                    }

                    // Store text data for parent_partners_banner
                    if ($request->has('parent_partners_banner.title')) {
                        $section['parent_partners_banner']['title'] = $request->input('parent_partners_banner.title');
                    }

                    // Store text data for parent_partners_content_box_3
                    if ($request->has('parent_partners_content_box_3.title')) {
                        $section['parent_partners_content_box_3']['title'] = $request->input('parent_partners_content_box_3.title');
                    }
                    if ($request->has('parent_partners_content_box_3.subtitle')) {
                        $section['parent_partners_content_box_3']['subtitle'] = $request->input('parent_partners_content_box_3.subtitle');
                    }
                    if ($request->has('parent_partners_content_box_3.description')) {
                        $section['parent_partners_content_box_3']['description'] = $request->input('parent_partners_content_box_3.description');
                    }
                    if ($request->has('parent_partners_content_box_3.points')) {
                        $section['parent_partners_content_box_3']['points'] = $request->input('parent_partners_content_box_3.points', []);
                    }

                    // Store text data for parent_partners_content_grid
                    if ($request->has('parent_partners_content_grid.title')) {
                        $section['parent_partners_content_grid']['title'] = $request->input('parent_partners_content_grid.title');
                    }
                    if ($request->has('parent_partners_content_grid.description')) {
                        $section['parent_partners_content_grid']['description'] = $request->input('parent_partners_content_grid.description');
                    }

                    // Store text data for parent_partners_content_grid items with removals
                    if ($request->has('parent_partners_content_grid.items')) {
                        foreach ($request->input('parent_partners_content_grid.items', []) as $itemIndex => $itemData) {
                            if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                                unset($section['parent_partners_content_grid']['items'][$itemIndex]);
                                continue;
                            }
                            if (isset($itemData['title'])) {
                                $section['parent_partners_content_grid']['items'][$itemIndex]['title'] = $itemData['title'];
                            }
                            if (isset($itemData['description'])) {
                                $section['parent_partners_content_grid']['items'][$itemIndex]['description'] = $itemData['description'];
                            }
                        }
                        if (isset($section['parent_partners_content_grid']['items'])) {
                            $section['parent_partners_content_grid']['items'] = array_values($section['parent_partners_content_grid']['items']);
                        }
                    }

                    // Store text data for parent_partners_image_content_grid
                    if ($request->has('parent_partners_image_content_grid.title')) {
                        $section['parent_partners_image_content_grid']['title'] = $request->input('parent_partners_image_content_grid.title');
                    }
                    if ($request->has('parent_partners_image_content_grid.description')) {
                        $section['parent_partners_image_content_grid']['description'] = $request->input('parent_partners_image_content_grid.description');
                    }

                    // Store text data for parent_partners_image_content_grid items with removals
                    if ($request->has('parent_partners_image_content_grid.items')) {
                        foreach ($request->input('parent_partners_image_content_grid.items', []) as $itemIndex => $itemData) {
                            if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                                unset($section['parent_partners_image_content_grid']['items'][$itemIndex]);
                                continue;
                            }
                            if (isset($itemData['title'])) {
                                $section['parent_partners_image_content_grid']['items'][$itemIndex]['title'] = $itemData['title'];
                            }
                            if (isset($itemData['description'])) {
                                $section['parent_partners_image_content_grid']['items'][$itemIndex]['description'] = $itemData['description'];
                            }
                        }
                        if (isset($section['parent_partners_image_content_grid']['items'])) {
                            $section['parent_partners_image_content_grid']['items'] = array_values($section['parent_partners_image_content_grid']['items']);
                        }
                    }

                    // Store text data for parent_partners_point_box
                    if ($request->has('parent_partners_point_box.title')) {
                        $section['parent_partners_point_box']['title'] = $request->input('parent_partners_point_box.title');
                    }
                    if ($request->has('parent_partners_point_box.description')) {
                        $section['parent_partners_point_box']['description'] = $request->input('parent_partners_point_box.description');
                    }

                    // Handle dynamic points for parent_partners_point_box
                    if ($request->has('parent_partners_point_box.points')) {
                        $section['parent_partners_point_box']['points'] = $request->input('parent_partners_point_box.points', []);
                    }

                    // Store text data for parent_partners_collaboration
                    if ($request->has('parent_partners_collaboration.heading')) {
                        $section['parent_partners_collaboration']['heading'] = $request->input('parent_partners_collaboration.heading');
                    }
                    if ($request->has('parent_partners_collaboration.description')) {
                        $section['parent_partners_collaboration']['description'] = $request->input('parent_partners_collaboration.description');
                    }

                    // Store text data for parent_partners_collaboration items with removals
                    if ($request->has('parent_partners_collaboration.items')) {
                        foreach ($request->input('parent_partners_collaboration.items', []) as $itemIndex => $itemData) {
                            if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                                unset($section['parent_partners_collaboration']['items'][$itemIndex]);
                                continue;
                            }
                            if (isset($itemData['title'])) {
                                $section['parent_partners_collaboration']['items'][$itemIndex]['title'] = $itemData['title'];
                            }
                            if (isset($itemData['description'])) {
                                $section['parent_partners_collaboration']['items'][$itemIndex]['description'] = $itemData['description'];
                            }
                        }
                        if (isset($section['parent_partners_collaboration']['items'])) {
                            $section['parent_partners_collaboration']['items'] = array_values($section['parent_partners_collaboration']['items']);
                        }
                    }
                }

                // Handle file uploads for withdrawal transfer page (template_slug == 'withdrawal_transfer')
                if ($request->template_slug == 'withdrawal_transfer') {
                    // Debug: Log template slug
                    \Log::info('Processing withdrawal_transfer template in page_store', ['template_slug' => $request->template_slug]);

                    // Withdrawal Transfer Banner Image
                    if ($request->hasFile('withdrawl_transfer_banner.image')) {
                        \Log::info('Banner image file found in page_store, uploading...');
                        $section['withdrawl_transfer_banner']['image'] = $this->uploadImage($request->file('withdrawl_transfer_banner.image'), 'pages');
                        \Log::info('Banner image uploaded in page_store', ['path' => $section['withdrawl_transfer_banner']['image']]);
                    } else {
                        \Log::info('No banner image file found in page_store request');
                    }

                    // Store text data for withdrawl_transfer_banner
                    if ($request->has('withdrawl_transfer_banner.title')) {
                        $section['withdrawl_transfer_banner']['title'] = $request->input('withdrawl_transfer_banner.title');
                    }

                    // Store text data for withdrawl_transfer_rules
                    if ($request->has('withdrawl_transfer_rules.heading')) {
                        $section['withdrawl_transfer_rules']['heading'] = $request->input('withdrawl_transfer_rules.heading');
                    }

                    // Store text data for withdrawl_transfer_rules sections
                    if ($request->has('withdrawl_transfer_rules.sections')) {
                        foreach ($request->input('withdrawl_transfer_rules.sections', []) as $sIndex => $sectionData) {
                            if (isset($sectionData['title'])) {
                                $section['withdrawl_transfer_rules']['sections'][$sIndex]['title'] = $sectionData['title'];
                            }
                            if (isset($sectionData['points'])) {
                                $section['withdrawl_transfer_rules']['sections'][$sIndex]['points'] = $sectionData['points'];
                            }
                        }
                    }

                    // Store text data for transfer_certificate
                    if ($request->has('transfer_certificate.heading')) {
                        $section['transfer_certificate']['heading'] = $request->input('transfer_certificate.heading');
                    }

                    // Store text data for transfer_certificate certificates
                    if ($request->has('transfer_certificate.certificates')) {
                        foreach ($request->input('transfer_certificate.certificates', []) as $cIndex => $certificateData) {
                            if (isset($certificateData['title'])) {
                                $section['transfer_certificate']['certificates'][$cIndex]['title'] = $certificateData['title'];
                            }
                            if (isset($certificateData['url'])) {
                                $section['transfer_certificate']['certificates'][$cIndex]['url'] = $certificateData['url'];
                            }
                        }
                    }
                }

                // Handle file uploads for incredible stories page (template_slug == 'incredible-stories')
                if ($request->template_slug == 'incredible-stories') {
                    // Stories Banner Image
                    if ($request->hasFile('stories_banner.image')) {
                        $section['stories_banner']['image'] = $this->uploadImage($request->file('stories_banner.image'), 'pages');
                    }

                    // Stories Content Box Image
                    if ($request->hasFile('stories_content_box_2.image')) {
                        $section['stories_content_box_2']['image'] = $this->uploadImage($request->file('stories_content_box_2.image'), 'pages');
                    }

                    // Role Models - preserve existing, apply removals, upload or keep existing image
                    if (isset($page->content['stories_role_model']['stories_tagline'])) {
                        $section['stories_role_model']['stories_tagline'] = $page->content['stories_role_model']['stories_tagline'];
                    }

                    if ($request->has('stories_role_model.stories_tagline')) {
                        foreach ($request->input('stories_role_model.stories_tagline', []) as $index => $storyData) {
                            // Remove flagged items
                            if (isset($storyData['remove']) && (string)$storyData['remove'] === '1') {
                                unset($section['stories_role_model']['stories_tagline'][$index]);
                                continue;
                            }
                            // Text fields
                            if (isset($storyData['video_url'])) {
                                $section['stories_role_model']['stories_tagline'][$index]['video_url'] = $storyData['video_url'];
                            }
                            if (isset($storyData['title'])) {
                                $section['stories_role_model']['stories_tagline'][$index]['title'] = $storyData['title'];
                            }
                            if (isset($storyData['tagline'])) {
                                $section['stories_role_model']['stories_tagline'][$index]['tagline'] = $storyData['tagline'];
                            }

                            // Image upload or keep existing
                            $fileRow = $request->file("stories_role_model.stories_tagline.$index.image");
                            if ($fileRow instanceof \Illuminate\Http\UploadedFile) {
                                $section['stories_role_model']['stories_tagline'][$index]['image'] = $this->uploadImage($fileRow, 'pages');
                            } else {
                                $existing = $request->input("stories_role_model.stories_tagline.$index.existing_image");
                                if ($existing) {
                                    $section['stories_role_model']['stories_tagline'][$index]['image'] = $existing;
                                }
                            }
                        }
                        if (isset($section['stories_role_model']['stories_tagline'])) {
                            $section['stories_role_model']['stories_tagline'] = array_values($section['stories_role_model']['stories_tagline']);
                        }
                    }
                }

                // Handle file uploads for leader message page (template_slug == 'leader-message')
                if ($request->template_slug == 'leader-message') {
                    // Leader Message Banner Image
                    if ($request->hasFile('leader_msg_banner.image')) {
                        $section['leader_msg_banner']['image'] = $this->uploadImage($request->file('leader_msg_banner.image'), 'pages');
                    }

                    // Leader Message Content Image
                    if ($request->hasFile('leader_message_from_leader.image')) {
                        $section['leader_message_from_leader']['image'] = $this->uploadImage($request->file('leader_message_from_leader.image'), 'pages');
                    }
                }

                // Handle file uploads for leader-message page
                if ($request->template_slug == 'leader-message') {
                    // Leader Message Banner Image
                    if ($request->hasFile('leader_msg_banner.image')) {
                        $section['leader_msg_banner']['image'] = $this->uploadImage($request->file('leader_msg_banner.image'), 'pages');
                    }

                    // Leader Message Tabs Images
                    if ($request->has('leader_message_from_leader.tabs')) {
                        foreach ($request->file('leader_message_from_leader.tabs', []) as $tabIndex => $tabFiles) {
                            $removeFlag = $request->input("leader_message_from_leader.tabs.$tabIndex.remove");
                            if ((string)$removeFlag === '1') { unset($section['leader_message_from_leader']['tabs'][$tabIndex]); continue; }
                            if (isset($tabFiles['image']) && $tabFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['image'] = $this->uploadImage($tabFiles['image'], 'pages');
                            }
                        }

                        // Also store the text data for tabs
                        foreach ($request->input('leader_message_from_leader.tabs', []) as $tabIndex => $tabData) {
                            if (isset($tabData['remove']) && (string)$tabData['remove'] === '1') { unset($section['leader_message_from_leader']['tabs'][$tabIndex]); continue; }
                            if (isset($tabData['name'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['name'] = $tabData['name'];
                            }
                            if (isset($tabData['title'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['title'] = $tabData['title'];
                            }
                            if (isset($tabData['leader_name'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['leader_name'] = $tabData['leader_name'];
                            }
                            if (isset($tabData['leader_position'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['leader_position'] = $tabData['leader_position'];
                            }
                            if (isset($tabData['description'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['description'] = $tabData['description'];
                            }
                            if (isset($tabData['description_2'])) {
                                $section['leader_message_from_leader']['tabs'][$tabIndex]['description_2'] = $tabData['description_2'];
                            }
                        }
                        if (isset($section['leader_message_from_leader']['tabs'])) {
                            $section['leader_message_from_leader']['tabs'] = array_values($section['leader_message_from_leader']['tabs']);
                        }
                    }

                    // Store text data for leader_msg_banner
                    if ($request->has('leader_msg_banner.title')) {
                        $section['leader_msg_banner']['title'] = $request->input('leader_msg_banner.title');
                    }
                }

                // Handle file uploads for awards accolades page
                if ($request->template_slug == 'awards-accolades') {
                    // Awards Accolades Banner Image
                    if ($request->hasFile('award_accolades_banner.image')) {
                        $section['award_accolades_banner']['image'] = $this->uploadImage($request->file('award_accolades_banner.image'), 'pages');
                    }

                    // Store text data for award_accolades_banner
                    if ($request->has('award_accolades_banner.title')) {
                        $section['award_accolades_banner']['title'] = $request->input('award_accolades_banner.title');
                    }

                    // Handle awards and accolades sections
                    if ($request->has('awards_and_accolades_content.sections')) {
                        // Initialize sections array
                        $section['awards_and_accolades_content']['sections'] = [];

                        // Handle file uploads
                        foreach ($request->file('awards_and_accolades_content.sections', []) as $sectionIndex => $sectionFiles) {
                            if (isset($sectionFiles['images'])) {
                                foreach ($sectionFiles['images'] as $imageIndex => $imageFile) {
                                    if (isset($imageFile['file']) && $imageFile['file'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section['awards_and_accolades_content']['sections'][$sectionIndex]['images'][$imageIndex]['file'] =
                                            $this->uploadImage($imageFile['file'], 'pages');
                                    }
                                }
                            }
                        }

                        // Handle text data
                        foreach ($request->input('awards_and_accolades_content.sections', []) as $sectionIndex => $sectionData) {
                            if (isset($sectionData['remove']) && (string)$sectionData['remove'] === '1') {
                                // Skip removed sections
                                continue;
                            }
                            if (isset($sectionData['title'])) {
                                $section['awards_and_accolades_content']['sections'][$sectionIndex]['title'] = $sectionData['title'];
                            }
                            if (isset($sectionData['description'])) {
                                $section['awards_and_accolades_content']['sections'][$sectionIndex]['description'] = $sectionData['description'];
                            }
                        }
                        if (isset($section['awards_and_accolades_content']['sections'])) {
                            $section['awards_and_accolades_content']['sections'] = array_values($section['awards_and_accolades_content']['sections']);
                        }
                    }
                }

                // Handle file uploads for learning stages page
                if ($request->template_slug == 'learning-stages') {
                    // Learning Stages Banner Image
                    if ($request->hasFile('learning_stages_banner.image')) {
                        $section['learning_stages_banner']['image'] = $this->uploadImage($request->file('learning_stages_banner.image'), 'pages');
                    }

                    // Store text data for learning_stages_banner
                    if ($request->has('learning_stages_banner.title')) {
                        $section['learning_stages_banner']['title'] = $request->input('learning_stages_banner.title');
                    }

                    // Handle curriculum tabs
                    if ($request->has('curriculum.tabs')) {
                        $section['curriculum']['tabs'] = [];

                        // Handle file uploads for curriculum tabs
                        foreach ($request->file('curriculum.tabs', []) as $tabIndex => $tabFiles) {
                            $removeTab = $request->input("curriculum.tabs.$tabIndex.remove");
                            if ((string)$removeTab === '1') { continue; }
                            if (isset($tabFiles['image']) && $tabFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['curriculum']['tabs'][$tabIndex]['image'] = $this->uploadImage($tabFiles['image'], 'pages');
                            }

                            // Handle content icons
                            if (isset($tabFiles['contents'])) {
                                foreach ($tabFiles['contents'] as $contentIndex => $contentFiles) {
                                    $removeContent = $request->input("curriculum.tabs.$tabIndex.contents.$contentIndex.remove");
                                    if ((string)$removeContent === '1') { continue; }
                                    if (isset($contentFiles['icon']) && $contentFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] =
                                            $this->uploadImage($contentFiles['icon'], 'pages');
                                    }
                                }
                            }
                        }

                        // Handle text data for curriculum tabs
                        foreach ($request->input('curriculum.tabs', []) as $tabIndex => $tabData) {
                            if (isset($tabData['remove']) && (string)$tabData['remove'] === '1') { continue; }
                            if (isset($tabData['title'])) {
                                $section['curriculum']['tabs'][$tabIndex]['title'] = $tabData['title'];
                            }
                            if (isset($tabData['subtitle'])) {
                                $section['curriculum']['tabs'][$tabIndex]['subtitle'] = $tabData['subtitle'];
                            }

                            // Handle content data
                            if (isset($tabData['contents'])) {
                                foreach ($tabData['contents'] as $contentIndex => $contentData) {
                                    if (isset($contentData['remove']) && (string)$contentData['remove'] === '1') { continue; }
                                    if (isset($contentData['heading'])) {
                                        $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['heading'] = $contentData['heading'];
                                    }

                                    // Handle subcontents
                                    if (isset($contentData['subcontents'])) {
                                        foreach ($contentData['subcontents'] as $subIndex => $subData) {
                                            if (isset($subData['remove']) && (string)$subData['remove'] === '1') { continue; }
                                            if (isset($subData['heading'])) {
                                                $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'][$subIndex]['heading'] = $subData['heading'];
                                            }
                                            if (isset($subData['text'])) {
                                                $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'][$subIndex]['text'] = $subData['text'];
                                            }
                                        }
                                        if (isset($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'])) {
                                            $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'] = array_values($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents']);
                                        }
                                    }
                                }
                                if (isset($section['curriculum']['tabs'][$tabIndex]['contents'])) {
                                    $section['curriculum']['tabs'][$tabIndex]['contents'] = array_values($section['curriculum']['tabs'][$tabIndex]['contents']);
                                }
                            }
                        }
                        if (isset($section['curriculum']['tabs'])) {
                            $section['curriculum']['tabs'] = array_values($section['curriculum']['tabs']);
                        }
                    }
                }

                // Handle file uploads for curriculum pedagogy page
                if ($request->template_slug == 'curriculum-pedagogy') {
                    // Curriculum Pedagogy Banner Image
                    if ($request->hasFile('curriculum_pedagogy_banner.image')) {
                        $section['curriculum_pedagogy_banner']['image'] = $this->uploadImage($request->file('curriculum_pedagogy_banner.image'), 'pages');
                    }

                    // Store text data for curriculum_pedagogy_banner
                    if ($request->has('curriculum_pedagogy_banner.title')) {
                        $section['curriculum_pedagogy_banner']['title'] = $request->input('curriculum_pedagogy_banner.title');
                    }

                    // Handle content sections (1, 2, 3)
                    $contentSections = ['curriculum_pedagogy_content_1', 'curriculum_pedagogy_content_2', 'curriculum_pedagogy_content_3'];

                    foreach ($contentSections as $contentSection) {
                        if ($request->has($contentSection)) {
                            // Handle main image
                            if ($request->hasFile($contentSection . '.image')) {
                                $section[$contentSection]['image'] = $this->uploadImage($request->file($contentSection . '.image'), 'pages');
                            }

                            // Handle text data
                            if ($request->has($contentSection . '.title')) {
                                $section[$contentSection]['title'] = $request->input($contentSection . '.title');
                            }
                            if ($request->has($contentSection . '.description')) {
                                $section[$contentSection]['description'] = $request->input($contentSection . '.description');
                            }

                            // Handle labels
                            if ($request->has($contentSection . '.labels')) {
                                $section[$contentSection]['labels'] = [];

                                // Handle label file uploads
                                foreach ($request->file($contentSection . '.labels', []) as $labelIndex => $labelFiles) {
                                    if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section[$contentSection]['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
                                    }
                                }

                                // Handle label text data
                                foreach ($request->input($contentSection . '.labels', []) as $labelIndex => $labelData) {
                                    if (isset($labelData['title'])) {
                                        $section[$contentSection]['labels'][$labelIndex]['title'] = $labelData['title'];
                                    }
                                    if (isset($labelData['desc'])) {
                                        $section[$contentSection]['labels'][$labelIndex]['desc'] = $labelData['desc'];
                                    }
                                }
                            }
                        }
                    }
                }

                // Handle file uploads for programs for learner page
                if ($request->template_slug == 'programs-for-learner') {
                    // Programs for Learner Banner Image
                    if ($request->hasFile('learner_program_banner.image')) {
                        $section['learner_program_banner']['image'] = $this->uploadImage($request->file('learner_program_banner.image'), 'pages');
                    }

                    // Store text data for learner_program_banner
                    if ($request->has('learner_program_banner.title')) {
                        $section['learner_program_banner']['title'] = $request->input('learner_program_banner.title');
                    }

                    // Handle curriculum tab section
                    if ($request->has('learner_program_curriculum_tab.tabs')) {
                        $section['learner_program_curriculum_tab']['tabs'] = [];

                        // Handle file uploads for curriculum tabs
                        foreach ($request->file('learner_program_curriculum_tab.tabs', []) as $tabIndex => $tabFiles) {
                            // Handle content images
                            if (isset($tabFiles['contents'])) {
                                foreach ($tabFiles['contents'] as $contentIndex => $contentFiles) {
                                    if (isset($contentFiles['image']) && $contentFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image'] =
                                            $this->uploadImage($contentFiles['image'], 'pages');
                                    }
                                    if (isset($contentFiles['icon']) && $contentFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] =
                                            $this->uploadImage($contentFiles['icon'], 'pages');
                                    }
                                }
                            }

                            // Handle gallery images
                            if (isset($tabFiles['gallery']['items'])) {
                                foreach ($tabFiles['gallery']['items'] as $galleryIndex => $galleryFiles) {
                                    if (isset($galleryFiles['image']) && $galleryFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['image'] =
                                            $this->uploadImage($galleryFiles['image'], 'pages');
                                    }
                                }
                            }
                        }

                        // Handle text data for curriculum tabs
                        foreach ($request->input('learner_program_curriculum_tab.tabs', []) as $tabIndex => $tabData) {
                            if (isset($tabData['name'])) {
                                $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['name'] = $tabData['name'];
                            }

                            // Handle content data
                            if (isset($tabData['contents'])) {
                                foreach ($tabData['contents'] as $contentIndex => $contentData) {
                                    if (isset($contentData['heading'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['heading'] = $contentData['heading'];
                                    }
                                    if (isset($contentData['description'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['description'] = $contentData['description'];
                                    }
                                    if (isset($contentData['image_position'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image_position'] = $contentData['image_position'];
                                    }
                                    if (isset($contentData['bg_color'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['bg_color'] = $contentData['bg_color'];
                                    }
                                    if (isset($contentData['points'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['points'] = $contentData['points'];
                                    }
                                }
                            }

                            // Handle gallery data
                            if (isset($tabData['gallery'])) {
                                if (isset($tabData['gallery']['enable'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['enable'] = $tabData['gallery']['enable'];
                                }
                                if (isset($tabData['gallery']['heading'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['heading'] = $tabData['gallery']['heading'];
                                }
                                if (isset($tabData['gallery']['items'])) {
                                    foreach ($tabData['gallery']['items'] as $galleryIndex => $galleryData) {
                                        if (isset($galleryData['title'])) {
                                            $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['title'] = $galleryData['title'];
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                // Handle file uploads for safety and security page
                if ($request->template_slug == 'safety-and-security') {
                    // Safety and Security Banner Image
                    if ($request->hasFile('safety_security_banner.image')) {
                        $section['safety_security_banner']['image'] = $this->uploadImage($request->file('safety_security_banner.image'), 'pages');
                    }

                    // Store text data for safety_security_banner
                    if ($request->has('safety_security_banner.title')) {
                        $section['safety_security_banner']['title'] = $request->input('safety_security_banner.title');
                    }

                    // Handle safety and security content section
                    if ($request->has('safety_and_security')) {
                        // Handle video overlay image
                        if ($request->hasFile('safety_and_security.video_overlay')) {
                            $section['safety_and_security']['video_overlay'] = $this->uploadImage($request->file('safety_and_security.video_overlay'), 'pages');
                        }

                        // Handle text data
                        if ($request->has('safety_and_security.heading')) {
                            $section['safety_and_security']['heading'] = $request->input('safety_and_security.heading');
                        }
                        if ($request->has('safety_and_security.description')) {
                            $section['safety_and_security']['description'] = $request->input('safety_and_security.description');
                        }
                        if ($request->has('safety_and_security.video_url')) {
                            $section['safety_and_security']['video_url'] = $request->input('safety_and_security.video_url');
                        }
                        if ($request->has('safety_and_security.gallery_heading')) {
                            $section['safety_and_security']['gallery_heading'] = $request->input('safety_and_security.gallery_heading');
                        }

                        // Handle gallery images
                        if ($request->has('safety_and_security.gallery')) {
                            $section['safety_and_security']['gallery'] = [];

                            // Handle gallery file uploads (respect removals)
                            foreach ($request->file('safety_and_security.gallery', []) as $galleryIndex => $galleryFiles) {
                                $remove = $request->input("safety_and_security.gallery.$galleryIndex.remove");
                                if ((string)$remove === '1') { continue; }
                                if (isset($galleryFiles['image']) && $galleryFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['safety_and_security']['gallery'][$galleryIndex]['image'] =
                                        $this->uploadImage($galleryFiles['image'], 'pages');
                                }
                            }

                            // Handle gallery text data
                            foreach ($request->input('safety_and_security.gallery', []) as $galleryIndex => $galleryData) {
                                if (isset($galleryData['remove']) && (string)$galleryData['remove'] === '1') { unset($section['safety_and_security']['gallery'][$galleryIndex]); continue; }
                                if (isset($galleryData['title'])) {
                                    $section['safety_and_security']['gallery'][$galleryIndex]['title'] = $galleryData['title'];
                                }
                            }
                            if (isset($section['safety_and_security']['gallery'])) {
                                $section['safety_and_security']['gallery'] = array_values($section['safety_and_security']['gallery']);
                            }
                        }
                    }
                }

                // Handle file uploads for program-for-panchkosh page
                if ($request->template_slug == 'programs-for-panchkosh') {

                    \Log::info("Processing panchkosh template. Section before processing: " . json_encode($section['panchakosh_banner'] ?? 'null'));

                    // Panchakosh Banner Image
                    if ($request->hasFile('panchakosh_banner.image')) {
                        $uploadedImage = $this->uploadImage($request->file('panchakosh_banner.image'), 'pages');
                        $section['panchakosh_banner']['image'] = $uploadedImage;
                        \Log::info("Panchkosh banner image uploaded: $uploadedImage");
                    } else {
                        \Log::info("No panchakosh_banner.image file found in request");
                    }

                    \Log::info("Section after processing: " . json_encode($section['panchakosh_banner'] ?? 'null'));

                    // Store text data for panchakosh_banner
                    if ($request->has('panchakosh_banner.title')) {
                        $section['panchakosh_banner']['title'] = $request->input('panchakosh_banner.title');
                    }

                    // Store text data for panchkosh_table
                    if ($request->has('panchkosh_table.heading')) {
                        $section['panchkosh_table']['heading'] = $request->input('panchkosh_table.heading');
                    }
                    if ($request->has('panchkosh_table.description')) {
                        $section['panchkosh_table']['description'] = $request->input('panchkosh_table.description');
                    }
                    if ($request->has('panchkosh_table.rows')) {
                        $section['panchkosh_table']['rows'] = $request->input('panchkosh_table.rows', []);
                    }

                    // Store text data for panchkosh_content_box
                    if ($request->has('panchkosh_content_box.heading')) {
                        $section['panchkosh_content_box']['heading'] = $request->input('panchkosh_content_box.heading');
                    }
                    if ($request->has('panchkosh_content_box.description')) {
                        $section['panchkosh_content_box']['description'] = $request->input('panchkosh_content_box.description');
                    }

                    // Panchkosh Content Box New Images (5 sections)
                    if ($request->has('panchkosh_content_box_new')) {
                        foreach ($request->file('panchkosh_content_box_new', []) as $index => $contentFiles) {
                            if (isset($contentFiles['image']) && $contentFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['panchkosh_content_box_new'][$index]['image'] = $this->uploadImage($contentFiles['image'], 'pages');
                            }
                        }

                        // Also store the text data for content box new
                        foreach ($request->input('panchkosh_content_box_new', []) as $index => $contentData) {
                            if (isset($contentData['title'])) {
                                $section['panchkosh_content_box_new'][$index]['title'] = $contentData['title'];
                            }
                            if (isset($contentData['description'])) {
                                $section['panchkosh_content_box_new'][$index]['description'] = $contentData['description'];
                            }
                            if (isset($contentData['points_title'])) {
                                $section['panchkosh_content_box_new'][$index]['points_title'] = $contentData['points_title'];
                            }
                            if (isset($contentData['points'])) {
                                $section['panchkosh_content_box_new'][$index]['points'] = $contentData['points'];
                            }
                        }
                    }
                }

                // Handle file uploads for school infrastructure page
                if ($request->template_slug == 'school-infrastructure') {
                    // School Infrastructure Banner Image
                    if ($request->hasFile('school_infrastructure_banner.image')) {
                        $section['school_infrastructure_banner']['image'] = $this->uploadImage($request->file('school_infrastructure_banner.image'), 'pages');
                    }

                    // Store text data for school_infrastructure_banner
                    if ($request->has('school_infrastructure_banner.title')) {
                        $section['school_infrastructure_banner']['title'] = $request->input('school_infrastructure_banner.title');
                    }

                    // Handle gallery showcase section
                    if ($request->has('gallery_showcase.tabs')) {
                        $section['gallery_showcase']['tabs'] = [];

                        // Handle file uploads for gallery showcase tabs
                        foreach ($request->file('gallery_showcase.tabs', []) as $tabIndex => $tabFiles) {
                            // Skip removed tab
                            $tabRemoveFlag = $request->input("gallery_showcase.tabs.$tabIndex.remove");
                            if ((string)$tabRemoveFlag === '1') {
                                continue;
                            }

                            // Handle gallery images
                            if (isset($tabFiles['galleries'])) {
                                foreach ($tabFiles['galleries'] as $galleryIndex => $galleryFiles) {
                                    // Skip removed gallery
                                    $galRemoveFlag = $request->input("gallery_showcase.tabs.$tabIndex.galleries.$galleryIndex.remove");
                                    if ((string)$galRemoveFlag === '1') {
                                        continue;
                                    }
                                    if (isset($galleryFiles['images'])) {
                                        foreach ($galleryFiles['images'] as $imageIndex => $imageFile) {
                                            // Skip removed image (when no file uploaded but flagged removed at create)
                                            $imgRemoveFlag = $request->input("gallery_showcase.tabs.$tabIndex.galleries.$galleryIndex.images.$imageIndex.remove");
                                            if ((string)$imgRemoveFlag === '1') {
                                                continue;
                                            }
                                            if ($imageFile instanceof \Illuminate\Http\UploadedFile) {
                                                $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] =
                                                    $this->uploadImage($imageFile, 'pages');
                                            }
                                        }
                                    }
                                }
                            }
                        }

                        // Handle text data for gallery showcase tabs
                        foreach ($request->input('gallery_showcase.tabs', []) as $tabIndex => $tabData) {
                            // Skip removed tab in text as well
                            if ((string)($tabData['remove'] ?? '0') === '1') {
                                continue;
                            }
                            if (isset($tabData['name'])) {
                                $section['gallery_showcase']['tabs'][$tabIndex]['name'] = $tabData['name'];
                            }
                            if (isset($tabData['description'])) {
                                $section['gallery_showcase']['tabs'][$tabIndex]['description'] = $tabData['description'];
                            }

                            // Handle gallery data
                            if (isset($tabData['galleries'])) {
                                foreach ($tabData['galleries'] as $galleryIndex => $galleryData) {
                                    // Skip removed gallery
                                    if ((string)($galleryData['remove'] ?? '0') === '1') {
                                        continue;
                                    }
                                    if (isset($galleryData['name'])) {
                                        $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['name'] = $galleryData['name'];
                                    }
                                }
                            }
                        }

                        // Re-index tabs and galleries to ensure consistency
                        if (isset($section['gallery_showcase']['tabs'])) {
                            $newTabs = [];
                            foreach ($section['gallery_showcase']['tabs'] as $t => $tab) {
                                if (!is_array($tab)) { continue; }
                                // Clean galleries
                                if (isset($tab['galleries']) && is_array($tab['galleries'])) {
                                    $newGals = [];
                                    foreach ($tab['galleries'] as $g => $gal) {
                                        if (!is_array($gal)) { continue; }
                                        // Clean images
                                        if (isset($gal['images']) && is_array($gal['images'])) {
                                            $gal['images'] = array_values(array_filter($gal['images'] ?? [], function ($img) { return !empty($img); }));
                                        }
                                        $newGals[] = $gal;
                                    }
                                    $tab['galleries'] = $newGals;
                                }
                                $newTabs[] = $tab;
                            }
                            $section['gallery_showcase']['tabs'] = $newTabs;
                        }
                    }
                }

                // Handle file uploads for daycare program page
                if ($request->template_slug == 'daycare-program') {
                    // Daycare Banner Image
                    if ($request->hasFile('daycare_lagacy_banner.image')) {
                        $section['daycare_lagacy_banner']['image'] = $this->uploadImage($request->file('daycare_lagacy_banner.image'), 'pages');
                    }

                    // Store text data for daycare_lagacy_banner
                    if ($request->has('daycare_lagacy_banner.title')) {
                        $section['daycare_lagacy_banner']['title'] = $request->input('daycare_lagacy_banner.title');
                    }

                    // Store text data for daycare_content_box
                    if ($request->has('daycare_content_box.heading')) {
                        $section['daycare_content_box']['heading'] = $request->input('daycare_content_box.heading');
                    }
                    if ($request->has('daycare_content_box.description')) {
                        $section['daycare_content_box']['description'] = $request->input('daycare_content_box.description');
                    }

                    // Daycare Content Box 2 - Section One
                    if ($request->hasFile('daycare_content_box_2_one.image')) {
                        $section['daycare_content_box_2_one']['image'] = $this->uploadImage($request->file('daycare_content_box_2_one.image'), 'pages');
                    }

                    if ($request->has('daycare_content_box_2_one.title')) {
                        $section['daycare_content_box_2_one']['title'] = $request->input('daycare_content_box_2_one.title');
                    }
                    if ($request->has('daycare_content_box_2_one.description')) {
                        $section['daycare_content_box_2_one']['description'] = $request->input('daycare_content_box_2_one.description');
                    }
                    if ($request->has('daycare_content_box_2_one.points')) {
                        $section['daycare_content_box_2_one']['points'] = $request->input('daycare_content_box_2_one.points', []);
                    }

                    // Daycare Content Box - Section One
                    if ($request->has('daycare_content_box_one.heading')) {
                        $section['daycare_content_box_one']['heading'] = $request->input('daycare_content_box_one.heading');
                    }
                    if ($request->has('daycare_content_box_one.description')) {
                        $section['daycare_content_box_one']['description'] = $request->input('daycare_content_box_one.description');
                    }

                    // Daycare Content Box 2 - Section Two
                    if ($request->hasFile('daycare_content_box_2_two.image')) {
                        $section['daycare_content_box_2_two']['image'] = $this->uploadImage($request->file('daycare_content_box_2_two.image'), 'pages');
                    }

                    if ($request->has('daycare_content_box_2_two.title')) {
                        $section['daycare_content_box_2_two']['title'] = $request->input('daycare_content_box_2_two.title');
                    }
                    if ($request->has('daycare_content_box_2_two.description')) {
                        $section['daycare_content_box_2_two']['description'] = $request->input('daycare_content_box_2_two.description');
                    }
                    if ($request->has('daycare_content_box_2_two.points')) {
                        $section['daycare_content_box_2_two']['points'] = $request->input('daycare_content_box_2_two.points', []);
                    }

                    // Daycare Content Box 2 - Section Three
                    if ($request->hasFile('daycare_content_box_2_three.image')) {
                        $section['daycare_content_box_2_three']['image'] = $this->uploadImage($request->file('daycare_content_box_2_three.image'), 'pages');
                    }

                    if ($request->has('daycare_content_box_2_three.title')) {
                        $section['daycare_content_box_2_three']['title'] = $request->input('daycare_content_box_2_three.title');
                    }
                    if ($request->has('daycare_content_box_2_three.description')) {
                        $section['daycare_content_box_2_three']['description'] = $request->input('daycare_content_box_2_three.description');
                    }
                    if ($request->has('daycare_content_box_2_three.points')) {
                        $section['daycare_content_box_2_three']['points'] = $request->input('daycare_content_box_2_three.points', []);
                    }
                }

                // Handle file uploads for scholarship financial page
                if ($request->template_slug == 'scholarship-financial') {
                    // Scholarship Financial Banner Image
                    if ($request->hasFile('scholarship_financial_banner.image')) {
                        $section['scholarship_financial_banner']['image'] = $this->uploadImage($request->file('scholarship_financial_banner.image'), 'pages');
                    }

                    // Store text data for scholarship_financial_banner
                    if ($request->has('scholarship_financial_banner.title')) {
                        $section['scholarship_financial_banner']['title'] = $request->input('scholarship_financial_banner.title');
                    }

                    // Scholarship Entry Section
                    if ($request->hasFile('scholarship_entry_section.image')) {
                        $section['scholarship_entry_section']['image'] = $this->uploadImage($request->file('scholarship_entry_section.image'), 'pages');
                    }

                    if ($request->has('scholarship_entry_section.heading')) {
                        $section['scholarship_entry_section']['heading'] = $request->input('scholarship_entry_section.heading');
                    }
                    if ($request->has('scholarship_entry_section.description')) {
                        $section['scholarship_entry_section']['description'] = $request->input('scholarship_entry_section.description');
                    }
                    if ($request->has('scholarship_entry_section.points')) {
                        $points = $request->input('scholarship_entry_section.points', []);
                        $pointsRemove = $request->input('scholarship_entry_section.points_remove', []);
                        $filtered = [];
                        foreach ($points as $idx => $val) {
                            if (isset($pointsRemove[$idx]) && (string)$pointsRemove[$idx] === '1') { continue; }
                            if ($val !== null && $val !== '') { $filtered[] = $val; }
                        }
                        $section['scholarship_entry_section']['points'] = array_values($filtered);
                    }

                    // Eligibility Criteria Section
                    if ($request->hasFile('eligibility_criteria.image')) {
                        $section['eligibility_criteria']['image'] = $this->uploadImage($request->file('eligibility_criteria.image'), 'pages');
                    }

                    if ($request->has('eligibility_criteria.heading')) {
                        $section['eligibility_criteria']['heading'] = $request->input('eligibility_criteria.heading');
                    }
                    if ($request->has('eligibility_criteria.description')) {
                        $section['eligibility_criteria']['description'] = $request->input('eligibility_criteria.description');
                    }

                    // Handle eligibility criteria items with icons
                    if ($request->has('eligibility_criteria.criteria')) {
                        $section['eligibility_criteria']['criteria'] = [];
                        foreach ($request->input('eligibility_criteria.criteria', []) as $index => $criteriaData) {
                            $section['eligibility_criteria']['criteria'][$index] = $criteriaData;
                        }
                    }

                    // Handle eligibility criteria icons
                    if ($request->hasFile('eligibility_criteria.criteria')) {
                        foreach ($request->file('eligibility_criteria.criteria', []) as $index => $criteriaFiles) {
                            if (isset($criteriaFiles['icon']) && $criteriaFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['eligibility_criteria']['criteria'][$index]['icon'] = $this->uploadImage($criteriaFiles['icon'], 'pages');
                            }
                        }
                    }

                    // New structure: sections with points, notes, important note
                    if ($request->has('eligibility_criteria.sections')) {
                        $sectionsInput = $request->input('eligibility_criteria.sections', []);
                        $builtSections = [];
                        foreach ($sectionsInput as $sIndex => $sec) {
                            if ((string)($sec['remove'] ?? '0') === '1') { continue; }
                            $built = [];
                            if (isset($sec['title'])) { $built['title'] = $sec['title']; }
                            $points = $sec['points'] ?? [];
                            $removeMap = $sec['points_remove'] ?? [];
                            $filteredPoints = [];
                            foreach ($points as $pIdx => $pVal) {
                                if (isset($removeMap[$pIdx]) && (string)$removeMap[$pIdx] === '1') { continue; }
                                if ($pVal !== null && $pVal !== '') { $filteredPoints[] = $pVal; }
                            }
                            if (!empty($filteredPoints)) { $built['points'] = array_values($filteredPoints); }
                            $builtSections[] = $built;
                        }
                        $section['eligibility_criteria']['sections'] = $builtSections;
                    }
                    if ($request->has('eligibility_criteria.notes')) {
                        $notes = $request->input('eligibility_criteria.notes', []);
                        $notesRemove = $request->input('eligibility_criteria.notes_remove', []);
                        $filteredNotes = [];
                        foreach ($notes as $nIdx => $nVal) {
                            if (isset($notesRemove[$nIdx]) && (string)$notesRemove[$nIdx] === '1') { continue; }
                            if ($nVal !== null && $nVal !== '') { $filteredNotes[] = $nVal; }
                        }
                        $section['eligibility_criteria']['notes'] = array_values($filteredNotes);
                    }
                    if ($request->has('eligibility_criteria.important_note')) {
                        $section['eligibility_criteria']['important_note'] = $request->input('eligibility_criteria.important_note');
                    }
                }

            // Handle facilitator enablement page
            if ($request->template_slug == 'facilitators-enablement') {
                // Initialize sections with request data first
                $section['facilitator_enablement_banner'] = $request->facilitator_enablement_banner ?? [];
                $section['facilitator_enablement_facilitator_content'] = $request->facilitator_enablement_facilitator_content ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('facilitator_enablement_banner.image')) {
                    $section['facilitator_enablement_banner']['image'] = $this->uploadImage($request->file('facilitator_enablement_banner.image'), 'pages');
                }

                if ($request->hasFile('facilitator_enablement_facilitator_content.first.image')) {
                    $section['facilitator_enablement_facilitator_content']['first']['image'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.first.image'), 'pages');
                }

                if ($request->hasFile('facilitator_enablement_facilitator_content.second.image')) {
                    $section['facilitator_enablement_facilitator_content']['second']['image'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.second.image'), 'pages');
                }

                if ($request->hasFile('facilitator_enablement_facilitator_content.third.image_one')) {
                    $section['facilitator_enablement_facilitator_content']['third']['image_one'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.third.image_one'), 'pages');
                }

                if ($request->hasFile('facilitator_enablement_facilitator_content.third.image_two')) {
                    $section['facilitator_enablement_facilitator_content']['third']['image_two'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.third.image_two'), 'pages');
                }
            }

            // Handle admission procedure page
            if ($request->template_slug == 'admission-procedure') {
                // Initialize sections with request data first
                $section['admission_procedure_banner'] = $request->admission_procedure_banner ?? [];
                $section['admission_procedure_content_box_2'] = $request->admission_procedure_content_box_2 ?? [];
                $section['admission_procedure_point_box_one'] = $request->admission_procedure_point_box_one ?? [];
                $section['admission_procedure_point_box_two'] = $request->admission_procedure_point_box_two ?? [];
                $section['admission_procedure_point_box_three'] = $request->admission_procedure_point_box_three ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('admission_procedure_banner.image')) {
                    $section['admission_procedure_banner']['image'] = $this->uploadImage($request->file('admission_procedure_banner.image'), 'pages');
                }

                if ($request->hasFile('admission_procedure_content_box_2.image')) {
                    $section['admission_procedure_content_box_2']['image'] = $this->uploadImage($request->file('admission_procedure_content_box_2.image'), 'pages');
                }
            }

            // Handle programs for careers page
            if ($request->template_slug == 'programs-for-careers') {
                // Initialize sections with request data first
                $section['programs_career_banner'] = $request->programs_career_banner ?? [];
                $section['programs_career_content_box_4'] = $request->programs_career_content_box_4 ?? [];
                $section['programs_career_point_box'] = $request->programs_career_point_box ?? [];
                $section['programs_career_candidates_apply'] = $request->programs_career_candidates_apply ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('programs_career_banner.image')) {
                    $section['programs_career_banner']['image'] = $this->uploadImage($request->file('programs_career_banner.image'), 'pages');
                }

                if ($request->hasFile('programs_career_content_box_4.image')) {
                    $section['programs_career_content_box_4']['image'] = $this->uploadImage($request->file('programs_career_content_box_4.image'), 'pages');
                }
            }

            // Handle professional development programs page
            if ($request->template_slug == 'professional-development-programs') {
                // Initialize sections with request data first
                $section['professional_development_banner'] = $request->professional_development_banner ?? [];
                $section['professional_development_image_content'] = $request->professional_development_image_content ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('professional_development_banner.image')) {
                    $section['professional_development_banner']['image'] = $this->uploadImage($request->file('professional_development_banner.image'), 'pages');
                }

                if ($request->hasFile('professional_development_image_content.image')) {
                    $section['professional_development_image_content']['image'] = $this->uploadImage($request->file('professional_development_image_content.image'), 'pages');
                }
            }

            // Handle alums and beyond page
            if ($request->template_slug == 'alums_and_beyond') {
                // Initialize sections with request data first
                $section['alums_beyond_banner'] = $request->alums_beyond_banner ?? [];
                $section['alums_beyond_alums_and_beyond'] = $request->alums_beyond_alums_and_beyond ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('alums_beyond_banner.image')) {
                    $section['alums_beyond_banner']['image'] = $this->uploadImage($request->file('alums_beyond_banner.image'), 'pages');
                }

                if ($request->hasFile('alums_beyond_alums_and_beyond.main_image')) {
                    $section['alums_beyond_alums_and_beyond']['main_image'] = $this->uploadImage($request->file('alums_beyond_alums_and_beyond.main_image'), 'pages');
                }

                // Handle alumni (1-based indexes). Respect remove flags and reindex.
                if ($request->has('alums_beyond_alums_and_beyond.alumnis')) {
                    $alumnis = $request->alums_beyond_alums_and_beyond['alumnis'] ?? [];
                    $section['alums_beyond_alums_and_beyond']['alumnis'] = [];

                    foreach ($alumnis as $index => $alumni) {
                        if (isset($alumni['remove']) && (string)$alumni['remove'] === '1') {
                            continue;
                        }
                        // Initialize with provided text, preserve existing image when needed
                        $entry = [
                            'text' => $alumni['text'] ?? null,
                        ];
                        if ($request->hasFile("alums_beyond_alums_and_beyond.alumnis.{$index}.image")) {
                            $entry['image'] = $this->uploadImage($request->file("alums_beyond_alums_and_beyond.alumnis.{$index}.image"), 'pages');
                        } else {
                            $entry['image'] = $alumni['existing_image'] ?? null;
                        }
                        $section['alums_beyond_alums_and_beyond']['alumnis'][] = $entry;
                    }
                }
            }

            // Handle withdrawal and transfer certificate page
            if ($request->template_slug == 'withdrawal-and-transfer-certificate') {
                // Initialize sections with request data first
                $section['withdrawl_transfer_banner'] = $request->withdrawl_transfer_banner ?? [];
                $section['withdrawl_transfer_rules'] = $request->withdrawl_transfer_rules ?? [];
                $section['transfer_certificate'] = $request->transfer_certificate ?? [];

                // Handle file uploads by overwriting image fields
                if ($request->hasFile('withdrawl_transfer_banner.image')) {
                    $section['withdrawl_transfer_banner']['image'] = $this->uploadImage($request->file('withdrawl_transfer_banner.image'), 'pages');
                } else {
                    // If no new file upload, use the existing image path from the hidden field
                    $section['withdrawl_transfer_banner']['image'] = $request->withdrawl_transfer_banner['existing_image'] ?? null;
                }
            }

            // Handle home page
            if ($request->template_slug == 'home') {
                // Initialize sections with request data first
                $section['banner'] = $request->banner ?? [];
                $section['welcome'] = $request->welcome ?? [];
                $section['education_facilities'] = $request->education_facilities ?? [];
                $section['why_sapphire'] = $request->why_sapphire ?? [];
                $section['curriculum'] = $request->curriculum ?? [];
                $section['gallery'] = $request->gallery ?? [];
                $section['community'] = $request->community ?? [];
                $section['collaboration'] = $request->collaboration ?? [];
                $section['testimonial'] = $request->testimonial ?? [];
                $section['voice'] = $request->voice ?? [];

                // Handle file uploads for banner section
                if ($request->hasFile('banner.image')) {
                    $section['banner']['image'] = $this->uploadImage($request->file('banner.image'), 'pages');
                } else {
                    $section['banner']['image'] = $request->banner['existing_image'] ?? null;
                }
                if ($request->hasFile('banner.sm_image')) {
                    $section['banner']['sm_image'] = $this->uploadImage($request->file('banner.sm_image'), 'pages');
                } else {
                    $section['banner']['sm_image'] = $request->banner['existing_sm_image'] ?? null;
                }

                // Handle file uploads for welcome section
                if ($request->hasFile('welcome.image')) {
                    $section['welcome']['image'] = $this->uploadImage($request->file('welcome.image'), 'pages');
                } else {
                    $section['welcome']['image'] = $request->welcome['existing_image'] ?? null;
                }
                if ($request->hasFile('welcome.sm_image')) {
                    $section['welcome']['sm_image'] = $this->uploadImage($request->file('welcome.sm_image'), 'pages');
                } else {
                    $section['welcome']['sm_image'] = $request->welcome['existing_sm_image'] ?? null;
                }

                // Handle file uploads for education facilities section
                if ($request->has('education_facilities.facilities')) {
                    $facilities = $request->education_facilities['facilities'] ?? [];
                    foreach ($facilities as $index => $facility) {
                        if ($request->hasFile("education_facilities.facilities.{$index}.icon")) {
                            $section['education_facilities']['facilities'][$index]['icon'] = $this->uploadImage($request->file("education_facilities.facilities.{$index}.icon"), 'pages');
                        } else {
                            $section['education_facilities']['facilities'][$index]['icon'] = $facility['existing_icon'] ?? null;
                        }
                    }
                }

                // Handle file uploads for why sapphire section
                if ($request->has('why_sapphire.features')) {
                    $features = $request->why_sapphire['features'] ?? [];
                    foreach ($features as $index => $feature) {
                        if ($request->hasFile("why_sapphire.features.{$index}.image")) {
                            $section['why_sapphire']['features'][$index]['image'] = $this->uploadImage($request->file("why_sapphire.features.{$index}.image"), 'pages');
                        } else {
                            $section['why_sapphire']['features'][$index]['image'] = $feature['existing_image'] ?? null;
                        }
                    }
                }

                // Handle file uploads for curriculum section
                if ($request->has('curriculum.levels')) {
                    $levels = $request->curriculum['levels'] ?? [];
                    foreach ($levels as $index => $level) {
                        if ($request->hasFile("curriculum.levels.{$index}.image")) {
                            $section['curriculum']['levels'][$index]['image'] = $this->uploadImage($request->file("curriculum.levels.{$index}.image"), 'pages');
                        } else {
                            $section['curriculum']['levels'][$index]['image'] = $level['existing_image'] ?? null;
                        }
                    }
                }

                // Handle file uploads for gallery section
                if ($request->has('gallery.images')) {
                    $images = $request->gallery['images'] ?? [];
                    foreach ($images as $index => $image) {
                        if ($request->hasFile("gallery.images.{$index}")) {
                            $section['gallery']['images'][$index] = $this->uploadImage($request->file("gallery.images.{$index}"), 'pages');
                        } else {
                            $section['gallery']['images'][$index] = $image['existing_image'] ?? null;
                        }
                    }
                }

                // Handle file uploads for community section
                if ($request->hasFile('community.images')) {
                    $section['community']['images'] = $this->uploadImage($request->file('community.images'), 'pages');
                } else {
                    $section['community']['images'] = $request->community['existing_images'] ?? null;
                }

                // Handle file uploads for collaboration section
                if ($request->has('collaborations.logos')) {
                    $logos = $request->collaborations['logos'] ?? [];
                    foreach ($logos as $index => $logo) {
                        if ($request->hasFile("collaborations.logos.{$index}")) {
                            $section['collaborations']['logos'][$index] = $this->uploadImage($request->file("collaborations.logos.{$index}"), 'pages');
                        } else {
                            $section['collaborations']['logos'][$index] = $logo['existing_logo'] ?? null;
                        }
                    }
                }

                // Handle file uploads for testimonial section
                if ($request->has('testimonials.items')) {
                    $items = $request->testimonials['items'] ?? [];
                    foreach ($items as $index => $item) {
                        if ($request->hasFile("testimonials.items.{$index}.thumbnail")) {
                            $section['testimonials']['items'][$index]['thumbnail'] = $this->uploadImage($request->file("testimonials.items.{$index}.thumbnail"), 'pages');
                        } else {
                            $section['testimonials']['items'][$index]['thumbnail'] = $item['existing_thumbnail'] ?? null;
                        }

                        if ($request->hasFile("testimonials.items.{$index}.video_file")) {
                            $section['testimonials']['items'][$index]['video_file'] = $this->uploadImage($request->file("testimonials.items.{$index}.video_file"), 'pages');
                        } else {
                            $section['testimonials']['items'][$index]['video_file'] = $item['existing_video_file'] ?? null;
                        }
                    }
                }

                // Handle file uploads for voice section
                if ($request->has('voices.items')) {
                    $items = $request->voices['items'] ?? [];
                    foreach ($items as $index => $item) {
                        if ($request->hasFile("voices.items.{$index}.image")) {
                            $section['voices']['items'][$index]['image'] = $this->uploadImage($request->file("voices.items.{$index}.image"), 'pages');
                        } else {
                            $section['voices']['items'][$index]['image'] = $item['existing_image'] ?? null;
                        }

                        if ($request->hasFile("voices.items.{$index}.video_file")) {
                            $section['voices']['items'][$index]['video_file'] = $this->uploadImage($request->file("voices.items.{$index}.video_file"), 'pages');
                        } else {
                            $section['voices']['items'][$index]['video_file'] = $item['existing_video_file'] ?? null;
                        }
                    }
                }
            }


                // Save Page
                $page = Page::create([
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'templete_id' => $request->template_id,
                    'content' => $section,
                    'status' => 'Active',
                    'school_slug' => $request->school_slug,
                ]);

                if ($page) {
                    return redirect()->route('admin.page.index')->with('success', 'Page created successfully!');
                } else {
                    return redirect()->route('admin.page.create')->with('error', 'Something went wrong!');
                }
        }


        private function uploadImage($file, $folder)
        {
            $extension = $file->getClientOriginalExtension();
            $filename = time() . rand(1000, 9999) . '.' . $extension;

            // Store in storage/app/public/{folder}
            $path = $file->storeAs("public/{$folder}", $filename);

            // Return the public path relative to public/storage
            return $folder . '/' . $filename;
        }

        private function uploadVideo($file, $folder)
        {
            $extension = $file->getClientOriginalExtension();
            $filename = time() . rand(1000, 9999) . '.' . $extension;

            // Store in storage/app/public/{folder}/videos
            $path = $file->storeAs("public/{$folder}/videos", $filename);

            // Return the public path relative to public/storage
            return $folder . '/videos/' . $filename;
        }


        public function page_edit(Page $page)
        {
            // dd($page->content['banner']['title']);
            // dd($page->templete_id);
            return view('admin.page.edit', [
                'page' => $page,
                'templates' => Template::all(),
                'schools' => \App\Models\School::all(),
                'inputs' => $page->template,
                'template_slug' => $page->template->slug
            ]);
        }

        public function page_update(Request $request, Page $page)
        {
            // Auto-register template if missing (for custom slugs like ananad-vihar-home)
            if ($request->template_slug === 'ananad-vihar-home' || $request->template_slug === 'anand-vihar-home') {
                $tpl = Template::where('slug', $request->template_slug)->first();
                if (!$tpl) {
                    Template::create([
                        'name' => 'Anand Vihar Home',
                        'slug' => $request->template_slug,
                        'view_file' => 'ananad_vihar_home',
                        'frontend_view_file' => 'frontend.ananad_vihar_home',
                    ]);
                } else {
                    if (empty($tpl->frontend_view_file)) {
                        $tpl->update(['frontend_view_file' => 'frontend.ananad_vihar_home']);
                    }
                    if ($tpl->view_file !== 'ananad_vihar_home') {
                        $tpl->update(['view_file' => 'ananad_vihar_home']);
                    }
                }
            }

            $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'template_slug' => 'required|exists:templates,slug'
            ]);

            // Convert template_slug to template_id
            $template = Template::where('slug', $request->template_slug)->first();
            $request->merge(['template_id' => $template->id]);

            // Additional validation for legacy page (template_id == 5)
            if ($request->template_slug == 'our-legacy') {
                $request->validate([
                    // Legacy Banner Section
                    'lagacy_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_banner.title' => 'nullable|string',

                    // Legacy Content Sections (1-4)
                    'lagacy_image_content_1.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_1.title' => 'nullable|string',
                    'lagacy_image_content_1.description' => 'nullable|string',

                    'lagacy_image_content_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_2.title' => 'nullable|string',
                    'lagacy_image_content_2.description' => 'nullable|string',

                    'lagacy_image_content_3.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_3.title' => 'nullable|string',
                    'lagacy_image_content_3.description' => 'nullable|string',

                    'lagacy_image_content_4.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_4.title' => 'nullable|string',
                    'lagacy_image_content_4.description' => 'nullable|string',

                    // Dynamic labels validation
                    'lagacy_image_content_1.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_1.labels.*.title' => 'nullable|string',
                    'lagacy_image_content_1.labels.*.desc' => 'nullable|string',

                    'lagacy_image_content_2.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_2.labels.*.title' => 'nullable|string',
                    'lagacy_image_content_2.labels.*.desc' => 'nullable|string',

                    'lagacy_image_content_3.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_3.labels.*.title' => 'nullable|string',
                    'lagacy_image_content_3.labels.*.desc' => 'nullable|string',

                    'lagacy_image_content_4.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_image_content_4.labels.*.title' => 'nullable|string',
                    'lagacy_image_content_4.labels.*.desc' => 'nullable|string',

                    // Legacy Why Logo Section
                    'lagacy_why_logo.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'lagacy_why_logo.title' => 'nullable|string',
                    'lagacy_why_logo.description' => 'nullable|string',

                    // Dynamic Why Logo fields
                    'lagacy_why_logo.why_logo.*.title' => 'nullable|string',
                    'lagacy_why_logo.why_logo.*.description' => 'nullable|string',
                    'lagacy_why_logo.represents.*' => 'nullable|string',

                    // Legacy Image Section
                    'lagacy_image.heading' => 'nullable|string',
                    'lagacy_image.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                    // Legacy Video Section
                    'lagacy_video.heading' => 'nullable|string',
                    'lagacy_video.video' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv',
                    'lagacy_video.video_overlay' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                    'lagacy_video.video.mimes' => 'The video must be a file of type: mp4, avi, mov, wmv, flv.',
                    'lagacy_video.video.max' => 'The video may not be greater than 10MB.',
                ]);
            } elseif ($request->template_slug == 'facilitators-enablement') {
                $request->validate([
                    // Facilitator Enablement Banner Section
                    'facilitator_enablement_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'facilitator_enablement_banner.title' => 'nullable|string',

                    // Facilitator Content Section - First
                    'facilitator_enablement_facilitator_content.first.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'facilitator_enablement_facilitator_content.first.heading' => 'nullable|string',
                    'facilitator_enablement_facilitator_content.first.description' => 'nullable|string',

                    // Facilitator Content Section - Second
                    'facilitator_enablement_facilitator_content.second.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'facilitator_enablement_facilitator_content.second.title' => 'nullable|string',
                    'facilitator_enablement_facilitator_content.second.description' => 'nullable|string',
                    'facilitator_enablement_facilitator_content.second.subtitle' => 'nullable|string',
                    'facilitator_enablement_facilitator_content.second.text_area' => 'nullable|string',

                    // Facilitator Content Section - Third
                    'facilitator_enablement_facilitator_content.third.image_one' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'facilitator_enablement_facilitator_content.third.image_two' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'facilitator_enablement_facilitator_content.third.content' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            } elseif ($request->template_slug == 'admission-procedure') {
                $request->validate([
                    // Admission Procedure Banner Section
                    'admission_procedure_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'admission_procedure_banner.title' => 'nullable|string',

                    // Admission Procedure Content Box 2
                    'admission_procedure_content_box_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'admission_procedure_content_box_2.title' => 'nullable|string',
                    'admission_procedure_content_box_2.description' => 'nullable|string',

                    // Admission Procedure Point Box One
                    'admission_procedure_point_box_one.title' => 'nullable|string',
                    'admission_procedure_point_box_one.points.*' => 'nullable|string',

                    // Admission Procedure Point Box Two
                    'admission_procedure_point_box_two.title' => 'nullable|string',
                    'admission_procedure_point_box_two.points.*' => 'nullable|string',

                    // Admission Procedure Point Box Three
                    'admission_procedure_point_box_three.title' => 'nullable|string',
                    'admission_procedure_point_box_three.points.*' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            } elseif ($request->template_slug == 'programs-for-careers') {
                $request->validate([
                    // Programs for Careers Banner Section
                    'programs_career_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'programs_career_banner.title' => 'nullable|string',

                    // Programs for Careers Content Box 4
                    'programs_career_content_box_4.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'programs_career_content_box_4.title' => 'nullable|string',
                    'programs_career_content_box_4.description' => 'nullable|string',
                    'programs_career_content_box_4.sub_title' => 'nullable|string',

                    // Programs for Careers Point Box
                    'programs_career_point_box.title' => 'nullable|string',
                    'programs_career_point_box.points.*' => 'nullable|string',

                    // Programs for Careers Candidates Apply
                    'programs_career_candidates_apply.title' => 'nullable|string',
                    'programs_career_candidates_apply.button_link' => 'nullable|url',
                    'programs_career_candidates_apply.content' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            } elseif ($request->template_slug == 'professional-development-programs') {
                $request->validate([
                    // Professional Development Programs Banner Section
                    'professional_development_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'professional_development_banner.title' => 'nullable|string',

                    // Professional Development Programs Image Content
                    'professional_development_image_content.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'professional_development_image_content.title' => 'nullable|string',
                    'professional_development_image_content.description' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            } elseif ($request->template_slug == 'alums_and_beyond') {
                $request->validate([
                    // Alums and Beyond Banner Section
                    'alums_beyond_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'alums_beyond_banner.title' => 'nullable|string',

                    // Alums and Beyond Content
                    'alums_beyond_alums_and_beyond.title' => 'nullable|string',
                    'alums_beyond_alums_and_beyond.description' => 'nullable|string',
                    'alums_beyond_alums_and_beyond.main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'alums_beyond_alums_and_beyond.subtitle' => 'nullable|string',
                    'alums_beyond_alums_and_beyond.alumnis.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'alums_beyond_alums_and_beyond.alumnis.*.text' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            } elseif ($request->template_slug == 'withdrawal-and-transfer-certificate') {
                $request->validate([
                    // Withdrawal Transfer Banner Section
                    'withdrawl_transfer_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'withdrawl_transfer_banner.title' => 'nullable|string',

                    // Withdrawal Rules Section
                    'withdrawl_transfer_rules.heading' => 'nullable|string',
                    'withdrawl_transfer_rules.sections.*.title' => 'nullable|string',
                    'withdrawl_transfer_rules.sections.*.points.*' => 'nullable|string',

                    // Transfer Certificate Section
                    'transfer_certificate.heading' => 'nullable|string',
                    'transfer_certificate.certificates.*.title' => 'nullable|string',
                    'transfer_certificate.certificates.*.url' => 'nullable|url',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                    '*.url' => 'The :attribute must be a valid URL.',
                ]);
            } elseif ($request->template_slug == 'home') {
                // Custom validation for gallery images to handle mixed file/hidden inputs
                $validator = \Validator::make($request->all(), [
                    // Banner Section
                    'banner.title' => 'nullable|string',
                    'banner.subtitle' => 'nullable|string',
                    'banner.linktext' => 'nullable|string',
                    'banner.link' => 'nullable|url',
                    'banner.image' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm,jpeg,png,jpg,gif,svg',
                    'banner.sm_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                    // Welcome Section
                    'welcome.heading' => 'nullable|string',
                    'welcome.content' => 'nullable|string',
                    'welcome.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'welcome.sm_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'welcome.label.*.label' => 'nullable|string',
                    'welcome.label.*.details' => 'nullable|string',

                    // Education & Facilities Section
                    'education_facilities.title' => 'nullable|string',
                    'education_facilities.description' => 'nullable|string',
                    'education_facilities.facilities.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'education_facilities.facilities.*.label' => 'nullable|string',
                    'education_facilities.stats.*.number' => 'nullable|string',
                    'education_facilities.stats.*.description' => 'nullable|string',

                    // Why Sapphire Section
                    'why_sapphire.heading' => 'nullable|string',
                    'why_sapphire.features.*.number' => 'nullable|string',
                    'why_sapphire.features.*.title' => 'nullable|string',
                    'why_sapphire.features.*.description' => 'nullable|string',
                    'why_sapphire.features.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                    // Curriculum Section
                    'curriculum.title' => 'nullable|string',
                    'curriculum.description' => 'nullable|string',
                    'curriculum.cta_text' => 'nullable|string',
                    'curriculum.levels.*.tab_label' => 'nullable|string',
                    'curriculum.levels.*.tab_sub' => 'nullable|string',
                    'curriculum.levels.*.card_heading' => 'nullable|string',
                    'curriculum.levels.*.age_range' => 'nullable|string',
                    'curriculum.levels.*.description' => 'nullable|string',
                    'curriculum.levels.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum.levels.*.button' => 'nullable|string',

                    // Gallery Section
                    'gallery.title' => 'nullable|string',
                    'gallery.subtitle' => 'nullable|string',
                    'gallery.images.*' => 'nullable',

                    // Community Section
                    'community.title' => 'nullable|string',
                    'community.subtitle' => 'nullable|string',
                    'community.link_text' => 'nullable|string',
                    'community.link' => 'nullable|string',
                    'community.images' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg',

                    // Collaboration Section
                    'collaborations.logos.*' => 'nullable',

                    // Testimonial Section
                    'testimonials.title' => 'nullable|string',
                    'testimonials.items.*.name' => 'nullable|string',
                    'testimonials.items.*.relation' => 'nullable|string',
                    'testimonials.items.*.thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'testimonials.items.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm',

                    // Voice Section
                    'voices.title' => 'nullable|string',
                    'voices.description' => 'nullable|string',
                    'voices.cta_text' => 'nullable|string',
                    'voices.items.*.name' => 'nullable|string',
                    'voices.items.*.designation' => 'nullable|string',
                    'voices.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'voices.items.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                    '*.url' => 'The :attribute must be a valid URL.',
                ]);

                // Add custom validation for gallery images
                $validator->after(function ($validator) use ($request) {
                    if ($request->has('gallery.images')) {
                        $images = $request->gallery['images'] ?? [];
                        foreach ($images as $index => $image) {
                            if ($request->hasFile("gallery.images.{$index}")) {
                                $file = $request->file("gallery.images.{$index}");
                                if (!in_array($file->getClientMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'])) {
                                    $validator->errors()->add("gallery.images.{$index}", "The gallery.images.{$index} must be a file of type: jpeg, png, jpg, gif, svg.");
                                }
                            }
                        }
                    }
                });

                // Add custom validation for collaboration logos
                $validator->after(function ($validator) use ($request) {
                    if ($request->has('collaborations.logos')) {
                        $logos = $request->collaborations['logos'] ?? [];
                        foreach ($logos as $index => $logo) {
                            if ($request->hasFile("collaborations.logos.{$index}")) {
                                $file = $request->file("collaborations.logos.{$index}");
                                if (!in_array($file->getClientMimeType(), ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml'])) {
                                    $validator->errors()->add("collaborations.logos.{$index}", "The collaborations.logos.{$index} must be a file of type: jpeg, png, jpg, gif, svg.");
                                }
                            }
                        }
                    }
                });

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
            }



            // Additional validation for parent-as-partners page
            if ($request->template_slug == 'parent-as-partners') {
                $request->validate([
                    // Parent Partners Banner Section
                    'parent_partners_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'parent_partners_banner.title' => 'nullable|string',

                    // Parent Partners Content Box 3 Section
                'parent_partners_content_box_3.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                'parent_partners_content_box_3.title' => 'nullable|string',
                'parent_partners_content_box_3.subtitle' => 'nullable|string',
                'parent_partners_content_box_3.description' => 'nullable|string',
                'parent_partners_content_box_3.points.*' => 'nullable|string',

                    // Parent Partners Content Grid Section
                'parent_partners_content_grid.title' => 'nullable|string',
                    'parent_partners_content_grid.description' => 'nullable|string',
                    'parent_partners_content_grid.items.*.title' => 'nullable|string',
                    'parent_partners_content_grid.items.*.description' => 'nullable|string',
                    'parent_partners_content_grid.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                    // Parent Partners Image Content Grid Section
                'parent_partners_image_content_grid.title' => 'nullable|string',
                    'parent_partners_image_content_grid.description' => 'nullable|string',
                    'parent_partners_image_content_grid.items.*.title' => 'nullable|string',
                    'parent_partners_image_content_grid.items.*.description' => 'nullable|string',
                    'parent_partners_image_content_grid.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

                    // Parent Partners Points Box Section
                'parent_partners_point_box.title' => 'nullable|string',
                'parent_partners_point_box.description' => 'nullable|string',
                    'parent_partners_point_box.points.*' => 'nullable|string',

                    // Parent Partners Collaboration Section
                    'parent_partners_collaboration.heading' => 'nullable|string',
                    'parent_partners_collaboration.description' => 'nullable|string',
                    'parent_partners_collaboration.items.*.title' => 'nullable|string',
                    'parent_partners_collaboration.items.*.description' => 'nullable|string',
                    'parent_partners_collaboration.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for withdrawal_transfer page
            if ($request->template_slug == 'withdrawal_transfer') {
                $request->validate([
                    // Withdrawal Transfer Banner Section
                    'withdrawl_transfer_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'withdrawl_transfer_banner.title' => 'nullable|string',

                    // Withdrawal Transfer Rules Section
                    'withdrawl_transfer_rules.heading' => 'nullable|string',
                    'withdrawl_transfer_rules.sections.*.title' => 'nullable|string',
                    'withdrawl_transfer_rules.sections.*.points.*' => 'nullable|string',

                    // Transfer Certificate Section
                    'transfer_certificate.heading' => 'nullable|string',
                    'transfer_certificate.certificates.*.title' => 'nullable|string',
                    'transfer_certificate.certificates.*.url' => 'nullable|url',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                    '*.url' => 'The :attribute must be a valid URL.',
                ]);
            } elseif ($request->template_slug == 'incredible-stories') {
                $request->validate([
                    // Stories Banner Section
                    'stories_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'stories_banner.main_title' => 'nullable|string',
                    'stories_banner.sub_title' => 'nullable|string',
                    'stories_banner.short_details' => 'nullable|string',
                    'stories_banner.button_text' => 'nullable|string',
                    'stories_banner.button_link' => 'nullable|string',
                    'stories_banner.blocks.*.video_link' => 'nullable|string',


                    // Stories Content Box
                    'stories_content_box_2.title' => 'nullable|string',
                    'stories_content_box_2.description' => 'nullable|string',
                    'stories_content_box_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'stories_content_box_2.points.*' => 'nullable|string',


                    // Role Models Section
                    'stories_role_model.heading_tagline' => 'nullable|string',
                    'stories_role_model.description_tagline' => 'nullable|string',
                    'stories_role_model.stories_tagline.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'stories_role_model.stories_tagline.*.video_url' => 'nullable|string',
                    'stories_role_model.stories_tagline.*.title' => 'nullable|string',
                    'stories_role_model.stories_tagline.*.tagline' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for leader-message page
            if ($request->template_slug == 'leader-message') {
                $request->validate([
                    // Leader Message Banner Section
                    'leader_msg_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'leader_msg_banner.title' => 'nullable|string',

                    // Leader Message Section
                    'leader_message_from_leader.tabs.*.name' => 'nullable|string',
                    'leader_message_from_leader.tabs.*.title' => 'nullable|string',
                    'leader_message_from_leader.tabs.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'leader_message_from_leader.tabs.*.leader_name' => 'nullable|string',
                    'leader_message_from_leader.tabs.*.leader_position' => 'nullable|string',
                    'leader_message_from_leader.tabs.*.description' => 'nullable|string',
                    'leader_message_from_leader.tabs.*.description_2' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for awards accolades page
            if ($request->template_slug == 'awards-accolades') {
                $request->validate([
                    // Awards Accolades Banner Section
                    'award_accolades_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'award_accolades_banner.title' => 'nullable|string',

                    // Awards and Accolades Content Section
                    'awards_and_accolades_content.sections.*.title' => 'nullable|string',
                    'awards_and_accolades_content.sections.*.description' => 'nullable|string',
                    'awards_and_accolades_content.sections.*.images.*.file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for learning stages page
            if ($request->template_slug == 'learning-stages') {
                $request->validate([
                    // Learning Stages Banner Section
                    'learning_stages_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'learning_stages_banner.title' => 'nullable|string',

                    // Curriculum Section
                    'curriculum.tabs.*.title' => 'nullable|string',
                    'curriculum.tabs.*.subtitle' => 'nullable|string',
                    'curriculum.tabs.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum.tabs.*.contents.*.heading' => 'nullable|string',
                    'curriculum.tabs.*.contents.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum.tabs.*.contents.*.subcontents.*.heading' => 'nullable|string',
                    'curriculum.tabs.*.contents.*.subcontents.*.text' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for curriculum pedagogy page
            if ($request->template_slug == 'curriculum-pedagogy') {
                $request->validate([
                    // Curriculum Pedagogy Banner Section
                    'curriculum_pedagogy_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_banner.title' => 'nullable|string',

                    // Content Sections (1, 2, 3)
                    'curriculum_pedagogy_content_1.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_1.title' => 'nullable|string',
                    'curriculum_pedagogy_content_1.description' => 'nullable|string',
                    'curriculum_pedagogy_content_1.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_1.labels.*.title' => 'nullable|string',
                    'curriculum_pedagogy_content_1.labels.*.desc' => 'nullable|string',

                    'curriculum_pedagogy_content_2.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_2.title' => 'nullable|string',
                    'curriculum_pedagogy_content_2.description' => 'nullable|string',
                    'curriculum_pedagogy_content_2.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_2.labels.*.title' => 'nullable|string',
                    'curriculum_pedagogy_content_2.labels.*.desc' => 'nullable|string',

                    'curriculum_pedagogy_content_3.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_3.title' => 'nullable|string',
                    'curriculum_pedagogy_content_3.description' => 'nullable|string',
                    'curriculum_pedagogy_content_3.labels.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'curriculum_pedagogy_content_3.labels.*.title' => 'nullable|string',
                    'curriculum_pedagogy_content_3.labels.*.desc' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for programs for learner page
            if ($request->template_slug == 'programs-for-learner') {
                $request->validate([
                    // Programs for Learner Banner Section
                    'learner_program_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'learner_program_banner.title' => 'nullable|string',

                    // Curriculum Tab Section
                    'learner_program_curriculum_tab.tabs.*.name' => 'nullable|string',
                    'learner_program_curriculum_tab.tabs.*.contents.*.heading' => 'nullable|string',
                    'learner_program_curriculum_tab.tabs.*.contents.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'learner_program_curriculum_tab.tabs.*.contents.*.description' => 'nullable|string',
                    'learner_program_curriculum_tab.tabs.*.contents.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'learner_program_curriculum_tab.tabs.*.contents.*.image_position' => 'nullable|string|in:left,right',
                    'learner_program_curriculum_tab.tabs.*.contents.*.bg_color' => 'nullable|string|in:yes,no',
                    'learner_program_curriculum_tab.tabs.*.contents.*.points.*' => 'nullable|string',
                    'learner_program_curriculum_tab.tabs.*.gallery.enable' => 'nullable|string|in:yes,no',
                    'learner_program_curriculum_tab.tabs.*.gallery.heading' => 'nullable|string',
                    'learner_program_curriculum_tab.tabs.*.gallery.items.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'learner_program_curriculum_tab.tabs.*.gallery.items.*.title' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for safety and security page
            if ($request->template_slug == 'safety-and-security') {
                $request->validate([
                    // Safety and Security Banner Section
                    'safety_security_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'safety_security_banner.title' => 'nullable|string',

                    // Safety and Security Content Section
                    'safety_and_security.heading' => 'nullable|string',
                    'safety_and_security.description' => 'nullable|string',
                    'safety_and_security.video_url' => 'nullable|url',
                    'safety_and_security.video_overlay' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'safety_and_security.gallery_heading' => 'nullable|string',
                    'safety_and_security.gallery.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'safety_and_security.gallery.*.title' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }



            // Additional validation for school infrastructure page
            if ($request->template_slug == 'school-infrastructure') {
                $request->validate([
                    // School Infrastructure Banner Section
                    'school_infrastructure_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'school_infrastructure_banner.title' => 'nullable|string',

                    // Gallery Showcase Section
                    'gallery_showcase.tabs.*.name' => 'nullable|string',
                    'gallery_showcase.tabs.*.description' => 'nullable|string',
                    'gallery_showcase.tabs.*.galleries.*.name' => 'nullable|string',
                    // Images can be either an UploadedFile (new image) or an array with { remove: 1 }
                    'gallery_showcase.tabs.*.galleries.*.images.*' => 'nullable',
                    'gallery_showcase.tabs.*.galleries.*.images.*.remove' => 'nullable|in:1',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for daycare program page
            if ($request->template_slug == 'daycare-program') {
                $request->validate([
                    // Daycare Banner Section
                    'daycare_lagacy_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'daycare_lagacy_banner.title' => 'nullable|string',

                    // Daycare Content Box Sections
                    'daycare_content_box.heading' => 'nullable|string',
                    'daycare_content_box.description' => 'nullable|string',

                    // Daycare Content Box 2 - Section One
                    'daycare_content_box_2_one.title' => 'nullable|string',
                    'daycare_content_box_2_one.description' => 'nullable|string',
                    'daycare_content_box_2_one.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'daycare_content_box_2_one.points.*' => 'nullable|string',

                    // Daycare Content Box - Section One
                    'daycare_content_box_one.heading' => 'nullable|string',
                    'daycare_content_box_one.description' => 'nullable|string',

                    // Daycare Content Box 2 - Section Two
                    'daycare_content_box_2_two.title' => 'nullable|string',
                    'daycare_content_box_2_two.description' => 'nullable|string',
                    'daycare_content_box_2_two.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'daycare_content_box_2_two.points.*' => 'nullable|string',

                    // Daycare Content Box 2 - Section Three
                    'daycare_content_box_2_three.title' => 'nullable|string',
                    'daycare_content_box_2_three.description' => 'nullable|string',
                    'daycare_content_box_2_three.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'daycare_content_box_2_three.points.*' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }

            // Additional validation for scholarship financial page
            if ($request->template_slug == 'scholarship-financial') {
                $request->validate([
                    // Scholarship Financial Banner Section
                    'scholarship_financial_banner.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'scholarship_financial_banner.title' => 'nullable|string',

                    // Scholarship Entry Section
                    'scholarship_entry_section.heading' => 'nullable|string',
                    'scholarship_entry_section.description' => 'nullable|string',
                    'scholarship_entry_section.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    'scholarship_entry_section.points.*' => 'nullable|string',

                    // Eligibility Criteria Section (support both old criteria+icon and new sections/points/notes structures)
                    'eligibility_criteria.heading' => 'nullable|string',
                    'eligibility_criteria.description' => 'nullable|string',
                    'eligibility_criteria.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    // old structure
                    'eligibility_criteria.criteria.*.title' => 'nullable|string',
                    'eligibility_criteria.criteria.*.description' => 'nullable|string',
                    'eligibility_criteria.criteria.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                    // new structure
                    'eligibility_criteria.sections.*.title' => 'nullable|string',
                    'eligibility_criteria.sections.*.points.*' => 'nullable|string',
                    'eligibility_criteria.notes.*' => 'nullable|string',
                    'eligibility_criteria.important_note' => 'nullable|string',
                ], [
                    '*.image' => 'The :attribute must be a valid image file.',
                    '*.mimes' => 'The :attribute must be a file of type: jpeg, png, jpg, gif, svg.',
                    '*.max' => 'The :attribute may not be greater than 2MB.',
                ]);
            }



            $section = [];

            // Handle different template types
            if ($request->template_slug == 'home') {
                // Home page sections
                $section['banner'] = $request->banner ?? [];
                $section['welcome'] = $request->welcome ?? [];
                $section['education_facilities'] = $request->education_facilities ?? [];
                $section['why_sapphire'] = $request->why_sapphire ?? [];
                $section['curriculum'] = $request->curriculum ?? [];
                $section['gallery'] = $request->gallery ?? [];
                $section['community'] = $request->community ?? [];
                $section['collaborations'] = $request->collaborations ?? [];
                $section['testimonials'] = $request->testimonials ?? [];
                $section['voices'] = $request->voices ?? [];
            } elseif ($request->template_slug == 'our-legacy') {
                // Legacy page sections
                $section['lagacy_banner'] = $request->lagacy_banner ?? [];
                $section['lagacy_image_content_1'] = $request->lagacy_image_content_1 ?? [];
                $section['lagacy_image_content_2'] = $request->lagacy_image_content_2 ?? [];
                $section['lagacy_image_content_3'] = $request->lagacy_image_content_3 ?? [];
                $section['lagacy_image_content_4'] = $request->lagacy_image_content_4 ?? [];
                $section['lagacy_why_logo'] = $request->lagacy_why_logo ?? [];
                $section['lagacy_image'] = $request->lagacy_image ?? [];
                $section['lagacy_video'] = $request->lagacy_video ?? [];
            } elseif ($request->template_slug == 'our-core-values') {
                // Core Values page sections
                $section['corevalue_banner'] = $request->corevalue_banner ?? [];
                $section['corevalue_image_content'] = $request->corevalue_image_content ?? [];
                $section['corevalue_what_stand_for'] = $request->corevalue_what_stand_for ?? [];
            } elseif ($request->template_slug == 'why-sapphire') {
                // Why Sapphire page sections
                $section['why_sapphire_banner'] = $request->why_sapphire_banner ?? [];
                $section['why_sapphire_school'] = $request->why_sapphire_school ?? [];
                $section['our_differentiator'] = $request->our_differentiator ?? [];
                $section['why_sapphire_student_led_conference'] = $request->why_sapphire_student_led_conference ?? [];
                $section['why_sapphire_big_content_image'] = $request->why_sapphire_big_content_image ?? [];
            } elseif ($request->template_slug == 'parent-as-partners') {
                // Parent as Partners page sections
                $section['parent_partners_banner'] = $request->parent_partners_banner ?? [];
                $section['parent_partners_content_box_3'] = $request->parent_partners_content_box_3 ?? [];
                $section['parent_partners_content_grid'] = $request->parent_partners_content_grid ?? [];
                $section['parent_partners_image_content_grid'] = $request->parent_partners_image_content_grid ?? [];
                $section['parent_partners_point_box'] = $request->parent_partners_point_box ?? [];
                $section['parent_partners_collaboration'] = $request->parent_partners_collaboration ?? [];
            } elseif ($request->template_slug == 'withdrawal_transfer') {
                // Withdrawal Transfer page sections
                $section['withdrawl_transfer_banner'] = $request->withdrawl_transfer_banner ?? [];
                $section['withdrawl_transfer_rules'] = $request->withdrawl_transfer_rules ?? [];
                $section['transfer_certificate'] = $request->transfer_certificate ?? [];
            } elseif ($request->template_slug == 'incredible-stories') {
                // Incredible Stories page sections
                // First, preserve existing data
                if (isset($page->content['stories_banner'])) {
                    $section['stories_banner'] = $page->content['stories_banner'];
                }
                if (isset($page->content['stories_content_box_2'])) {
                    $section['stories_content_box_2'] = $page->content['stories_content_box_2'];
                }
                if (isset($page->content['stories_role_model'])) {
                    $section['stories_role_model'] = $page->content['stories_role_model'];
                }

                // Then update with new form data
                if ($request->stories_banner) {
                    $section['stories_banner'] = array_merge($section['stories_banner'] ?? [], $request->stories_banner);
                }
                if ($request->stories_content_box_2) {
                    $section['stories_content_box_2'] = array_merge($section['stories_content_box_2'] ?? [], $request->stories_content_box_2);
                    // Normalize points: drop blanks and reindex
                    if (isset($section['stories_content_box_2']['points']) && is_array($section['stories_content_box_2']['points'])) {
                        $section['stories_content_box_2']['points'] = array_values(array_filter(
                            $section['stories_content_box_2']['points'],
                            function ($p) { return !(is_null($p) || trim($p) === ''); }
                        ));
                    }
                }
                if ($request->stories_role_model) {
                    $section['stories_role_model'] = array_merge($section['stories_role_model'] ?? [], $request->stories_role_model);
                }
            } elseif ($request->template_slug == 'leader-message') {
                // Our Leaders page sections
                $section['leader_msg_banner'] = $request->leader_msg_banner ?? [];
                $section['leader_message_from_leader'] = $request->leader_message_from_leader ?? [];
            } elseif ($request->template_slug == 'awards-accolades') {
                // Awards Accolades page sections
                $section['award_accolades_banner'] = $request->award_accolades_banner ?? [];
                $section['awards_and_accolades_content'] = $request->awards_and_accolades_content ?? [];
            } elseif ($request->template_slug == 'learning-stages') {
                // Learning Stages page sections
                $section['learning_stages_banner'] = $request->learning_stages_banner ?? [];
                $section['curriculum'] = $request->curriculum ?? [];
            } elseif ($request->template_slug == 'curriculum-pedagogy') {
                // Curriculum Pedagogy page sections
                $section['curriculum_pedagogy_banner'] = $request->curriculum_pedagogy_banner ?? [];
                $section['curriculum_pedagogy_content_1'] = $request->curriculum_pedagogy_content_1 ?? [];
                $section['curriculum_pedagogy_content_2'] = $request->curriculum_pedagogy_content_2 ?? [];
                $section['curriculum_pedagogy_content_3'] = $request->curriculum_pedagogy_content_3 ?? [];
            } elseif ($request->template_slug == 'programs-for-learner') {
                // Programs for Learner page sections
                $section['learner_program_banner'] = $request->learner_program_banner ?? [];
                $section['learner_program_curriculum_tab'] = $request->learner_program_curriculum_tab ?? [];
            } elseif ($request->template_slug == 'safety-and-security') {
                // Safety and Security page sections
                $section['safety_security_banner'] = $request->safety_security_banner ?? [];
                $section['safety_and_security'] = $request->safety_and_security ?? [];
            } elseif ($request->template_slug == 'school-infrastructure') {
                // School Infrastructure page sections
                $section['school_infrastructure_banner'] = $request->school_infrastructure_banner ?? [];
                $section['gallery_showcase'] = $request->gallery_showcase ?? [];
            } elseif ($request->template_slug == 'daycare-program') {
                // Daycare Program page sections
                $section['daycare_lagacy_banner'] = $request->daycare_lagacy_banner ?? [];
                $section['daycare_content_box'] = $request->daycare_content_box ?? [];
                $section['daycare_content_box_2_one'] = $request->daycare_content_box_2_one ?? [];
                $section['daycare_content_box_one'] = $request->daycare_content_box_one ?? [];
                $section['daycare_content_box_2_two'] = $request->daycare_content_box_2_two ?? [];
                $section['daycare_content_box_2_three'] = $request->daycare_content_box_2_three ?? [];
        } elseif ($request->template_slug == 'scholarship-financial') {
            // Scholarship Financial page sections
            $section['scholarship_financial_banner'] = $request->scholarship_financial_banner ?? [];
            $section['scholarship_entry_section'] = $request->scholarship_entry_section ?? [];
            $section['eligibility_criteria'] = $request->eligibility_criteria ?? [];
        } elseif ($request->template_slug == 'faq') {
            // FAQ page sections (non-destructive)
            $section['faq_section'] = $request->faq_section ?? [];
        } else {
            // Default: get all form data except these fields
            $section = $request->except(['_token', '_method', 'title', 'slug', 'template_id']);
        }

            // Handle file uploads for legacy page (template_id == 5)
            if ($request->template_slug == 'our-legacy') {
                // Legacy Banner Image
                if ($request->hasFile('lagacy_banner.image')) {
                    $section['lagacy_banner']['image'] = $this->uploadImage($request->file('lagacy_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['lagacy_banner']['image'] = $page->content['lagacy_banner']['image'] ?? null;
                }

                // Legacy Content Sections Images (1-4)
                for ($i = 1; $i <= 4; $i++) {
                    $fieldName = "lagacy_image_content_{$i}";
                    if ($request->hasFile("{$fieldName}.image")) {
                        $section[$fieldName]['image'] = $this->uploadImage($request->file("{$fieldName}.image"), 'pages');
                    } else {
                        // Keep existing image if no new upload
                        $section[$fieldName]['image'] = $page->content[$fieldName]['image'] ?? null;
                    }

                    // Handle dynamic labels for each content section
                    if ($request->has("{$fieldName}.labels")) {
                        foreach ($request->file("{$fieldName}.labels", []) as $labelIndex => $labelFiles) {
                            if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                $section[$fieldName]['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
                            } else {
                                // Keep existing icon if no new upload
                                $section[$fieldName]['labels'][$labelIndex]['icon'] = $page->content[$fieldName]['labels'][$labelIndex]['icon'] ?? null;
                            }
                        }
                    }
                }

                // Legacy Why Logo
                if ($request->hasFile('lagacy_why_logo.logo')) {
                    $section['lagacy_why_logo']['logo'] = $this->uploadImage($request->file('lagacy_why_logo.logo'), 'pages');
                } else {
                    $section['lagacy_why_logo']['logo'] = $page->content['lagacy_why_logo']['logo'] ?? null;
                }

                // Legacy Image Section
                if ($request->hasFile('lagacy_image.image')) {
                    $section['lagacy_image']['image'] = $this->uploadImage($request->file('lagacy_image.image'), 'pages');
                } else {
                    $section['lagacy_image']['image'] = $page->content['lagacy_image']['image'] ?? null;
                }

                // Legacy Video Section
                if ($request->hasFile('lagacy_video.video')) {
                    $section['lagacy_video']['video'] = $this->uploadVideo($request->file('lagacy_video.video'), 'pages');
                } else {
                    $section['lagacy_video']['video'] = $page->content['lagacy_video']['video'] ?? null;
                }
                if ($request->hasFile('lagacy_video.video_overlay')) {
                    $section['lagacy_video']['video_overlay'] = $this->uploadImage($request->file('lagacy_video.video_overlay'), 'pages');
                } else {
                    $section['lagacy_video']['video_overlay'] = $page->content['lagacy_video']['video_overlay'] ?? null;
                }
            }

            // Handle file uploads for core values page (template_id == 6)
            if ($request->template_slug == 'our-core-values') {
                // Core Values Banner Image
                if ($request->hasFile('corevalue_banner.image')) {
                    $section['corevalue_banner']['image'] = $this->uploadImage($request->file('corevalue_banner.image'), 'pages');
                } else {
                    $section['corevalue_banner']['image'] = $page->content['corevalue_banner']['image'] ?? null;
                }

                // Core Values Image Content
                if ($request->hasFile('corevalue_image_content.image')) {
                    $section['corevalue_image_content']['image'] = $this->uploadImage($request->file('corevalue_image_content.image'), 'pages');
                } else {
                    $section['corevalue_image_content']['image'] = $page->content['corevalue_image_content']['image'] ?? null;
                }

                // Handle dynamic labels for core value image content
                // First, preserve existing data
                if (isset($page->content['corevalue_image_content']['labels'])) {
                    $section['corevalue_image_content']['labels'] = $page->content['corevalue_image_content']['labels'];
                }

                // Then update with new data if provided
                if ($request->has('corevalue_image_content.labels')) {
                    foreach ($request->file('corevalue_image_content.labels', []) as $labelIndex => $labelFiles) {
                        $removeFlag = $request->input("corevalue_image_content.labels.$labelIndex.remove");
                        if ((string)$removeFlag === '1') { unset($section['corevalue_image_content']['labels'][$labelIndex]); continue; }
                        if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['corevalue_image_content']['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
                        }
                    }

                    // Also store the text data for labels
                    foreach ($request->input('corevalue_image_content.labels', []) as $labelIndex => $labelData) {
                        if (isset($labelData['remove']) && (string)$labelData['remove'] === '1') { unset($section['corevalue_image_content']['labels'][$labelIndex]); continue; }
                        if (isset($labelData['title'])) {
                            $section['corevalue_image_content']['labels'][$labelIndex]['title'] = $labelData['title'];
                        }
                        if (isset($labelData['desc'])) {
                            $section['corevalue_image_content']['labels'][$labelIndex]['desc'] = $labelData['desc'];
                        }
                    }
                    if (isset($section['corevalue_image_content']['labels'])) {
                        $section['corevalue_image_content']['labels'] = array_values($section['corevalue_image_content']['labels']);
                    }
                }

                // Core Values What We Stand For
                if ($request->hasFile('corevalue_what_stand_for.image')) {
                    $section['corevalue_what_stand_for']['image'] = $this->uploadImage($request->file('corevalue_what_stand_for.image'), 'pages');
                } else {
                    $section['corevalue_what_stand_for']['image'] = $page->content['corevalue_what_stand_for']['image'] ?? null;
                }

                // Handle dynamic core values
                // First, preserve existing data
                if (isset($page->content['corevalue_what_stand_for']['values'])) {
                    $section['corevalue_what_stand_for']['values'] = $page->content['corevalue_what_stand_for']['values'];
                }

                // Then update with new data if provided
                if ($request->has('corevalue_what_stand_for.values')) {
                    foreach ($request->file('corevalue_what_stand_for.values', []) as $valueIndex => $valueFiles) {
                        $removeFlag = $request->input("corevalue_what_stand_for.values.$valueIndex.remove");
                        if ((string)$removeFlag === '1') { unset($section['corevalue_what_stand_for']['values'][$valueIndex]); continue; }
                        if (isset($valueFiles['icon']) && $valueFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['corevalue_what_stand_for']['values'][$valueIndex]['icon'] = $this->uploadImage($valueFiles['icon'], 'pages');
                        }
                    }

                    // Also store the text data for core values
                    foreach ($request->input('corevalue_what_stand_for.values', []) as $valueIndex => $valueData) {
                        if (isset($valueData['remove']) && (string)$valueData['remove'] === '1') { unset($section['corevalue_what_stand_for']['values'][$valueIndex]); continue; }
                        if (isset($valueData['title'])) {
                            $section['corevalue_what_stand_for']['values'][$valueIndex]['title'] = $valueData['title'];
                        }
                    }
                    if (isset($section['corevalue_what_stand_for']['values'])) {
                        $section['corevalue_what_stand_for']['values'] = array_values($section['corevalue_what_stand_for']['values']);
                    }
                }
            }

                // Handle file uploads for why sapphire page (template_id == 7)
            if ($request->template_slug == 'why-sapphire') {
                // Why Sapphire Banner Image
                if ($request->hasFile('why_sapphire_banner.image')) {
                    $section['why_sapphire_banner']['image'] = $this->uploadImage($request->file('why_sapphire_banner.image'), 'pages');
                } else {
                        // If explicitly removed, null it; otherwise keep existing
                        if ((string)$request->input('why_sapphire_banner.remove_image') === '1') {
                            $section['why_sapphire_banner']['image'] = null;
                        } else {
                            $section['why_sapphire_banner']['image'] = $page->content['why_sapphire_banner']['image'] ?? null;
                        }
                }

                // Why Sapphire School Items Images
                // First, preserve existing data
                if (isset($page->content['why_sapphire_school']['items'])) {
                    $section['why_sapphire_school']['items'] = $page->content['why_sapphire_school']['items'];
                }

                // Then update with new data if provided
                if ($request->has('why_sapphire_school.items')) {
                    foreach ($request->file('why_sapphire_school.items', []) as $itemIndex => $itemFiles) {
                        if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['why_sapphire_school']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                        }
                    }

                    // Also store the text data for school items
                    foreach ($request->input('why_sapphire_school.items', []) as $itemIndex => $itemData) {
                        // handle remove image flag
                        if ((string)($itemData['remove_image'] ?? '0') === '1') {
                            $section['why_sapphire_school']['items'][$itemIndex]['image'] = null;
                        } elseif (!isset($section['why_sapphire_school']['items'][$itemIndex]['image'])) {
                            // keep existing if not changed and not removed
                            $section['why_sapphire_school']['items'][$itemIndex]['image'] = $page->content['why_sapphire_school']['items'][$itemIndex]['image'] ?? null;
                        }
                        if (isset($itemData['title'])) {
                            $section['why_sapphire_school']['items'][$itemIndex]['title'] = $itemData['title'];
                        }
                        if (isset($itemData['link'])) {
                            $section['why_sapphire_school']['items'][$itemIndex]['link'] = $itemData['link'];
                        }
                    }
                }

                // Big Content Image
                if ($request->hasFile('why_sapphire_big_content_image.image')) {
                    $section['why_sapphire_big_content_image']['image'] = $this->uploadImage($request->file('why_sapphire_big_content_image.image'), 'pages');
                } else {
                    if ((string)$request->input('why_sapphire_big_content_image.remove_image') === '1') {
                        $section['why_sapphire_big_content_image']['image'] = null;
                    } else {
                        $section['why_sapphire_big_content_image']['image'] = $page->content['why_sapphire_big_content_image']['image'] ?? null;
                    }
                }

                // Our Differentiator Image
                if ($request->hasFile('our_differentiator.image')) {
                    $section['our_differentiator']['image'] = $this->uploadImage($request->file('our_differentiator.image'), 'pages');
                } else {
                    if ((string)$request->input('our_differentiator.remove_image') === '1') {
                        $section['our_differentiator']['image'] = null;
                    } else {
                        $section['our_differentiator']['image'] = $page->content['our_differentiator']['image'] ?? null;
                    }
                }

                // Handle dynamic unique points for our_differentiator
                if ($request->has('our_differentiator.unique_points')) {
                    $section['our_differentiator']['unique_points'] = $request->input('our_differentiator.unique_points', []);
                }

                // Handle dynamic blocks for student_led_conference (drop removed flags, reindex)
                if ($request->has('why_sapphire_student_led_conference.blocks')) {
                    $blocks = $request->input('why_sapphire_student_led_conference.blocks', []);
                    $blocks = array_values(array_filter($blocks, function($b){ return !isset($b['remove']) || (string)$b['remove'] !== '1'; }));
                    $section['why_sapphire_student_led_conference']['blocks'] = $blocks;
                }

                // Handle dynamic blocks for big_content_image (drop removed flags, reindex)
                if ($request->has('why_sapphire_big_content_image.blocks')) {
                    $blocks = $request->input('why_sapphire_big_content_image.blocks', []);
                    $blocks = array_values(array_filter($blocks, function($b){ return !isset($b['remove']) || (string)$b['remove'] !== '1'; }));
                    $section['why_sapphire_big_content_image']['blocks'] = $blocks;
                }

                // Store text data for why_sapphire_banner
                if ($request->has('why_sapphire_banner.title')) {
                    $section['why_sapphire_banner']['title'] = $request->input('why_sapphire_banner.title');
                }

                // Store text data for why_sapphire_school
                if ($request->has('why_sapphire_school.heading')) {
                    $section['why_sapphire_school']['heading'] = $request->input('why_sapphire_school.heading');
                }
                if ($request->has('why_sapphire_school.description')) {
                    $section['why_sapphire_school']['description'] = $request->input('why_sapphire_school.description');
                }

                // Store text data for our_differentiator
                if ($request->has('our_differentiator.heading')) {
                    $section['our_differentiator']['heading'] = $request->input('our_differentiator.heading');
                }
                if ($request->has('our_differentiator.description')) {
                    $section['our_differentiator']['description'] = $request->input('our_differentiator.description');
                }
                if ($request->has('our_differentiator.ginie_title')) {
                    $section['our_differentiator']['ginie_title'] = $request->input('our_differentiator.ginie_title');
                }
                if ($request->has('our_differentiator.intro_vision')) {
                    $section['our_differentiator']['intro_vision'] = $request->input('our_differentiator.intro_vision');
                }
                if ($request->has('our_differentiator.ginie_unique_desc')) {
                    $section['our_differentiator']['ginie_unique_desc'] = $request->input('our_differentiator.ginie_unique_desc');
                }
                if ($request->has('our_differentiator.empowering_desc')) {
                    $section['our_differentiator']['empowering_desc'] = $request->input('our_differentiator.empowering_desc');
                }

                // Store text data for student_led_conference
                if ($request->has('why_sapphire_student_led_conference.heading')) {
                    $section['why_sapphire_student_led_conference']['heading'] = $request->input('why_sapphire_student_led_conference.heading');
                }
                if ($request->has('why_sapphire_student_led_conference.description')) {
                    $section['why_sapphire_student_led_conference']['description'] = $request->input('why_sapphire_student_led_conference.description');
                }

                // Store text data for big_content_image
                if ($request->has('why_sapphire_big_content_image.heading')) {
                    $section['why_sapphire_big_content_image']['heading'] = $request->input('why_sapphire_big_content_image.heading');
                }
                if ($request->has('why_sapphire_big_content_image.description')) {
                    $section['why_sapphire_big_content_image']['description'] = $request->input('why_sapphire_big_content_image.description');
                }
                if ($request->has('why_sapphire_big_content_image.image_position')) {
                    $section['why_sapphire_big_content_image']['image_position'] = $request->input('why_sapphire_big_content_image.image_position');
                }
            }

            // Handle file uploads for parent as partners page (template_slug == 'parent-as-partners')
            if ($request->template_slug == 'parent-as-partners') {
                // Parent Partners Banner Image
                if ($request->hasFile('parent_partners_banner.image')) {
                    $section['parent_partners_banner']['image'] = $this->uploadImage($request->file('parent_partners_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['parent_partners_banner']['image'] = $page->content['parent_partners_banner']['image'] ?? null;
                }

                // Parent Partners Content Box 3 Image
                if ($request->hasFile('parent_partners_content_box_3.image')) {
                    $section['parent_partners_content_box_3']['image'] = $this->uploadImage($request->file('parent_partners_content_box_3.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['parent_partners_content_box_3']['image'] = $page->content['parent_partners_content_box_3']['image'] ?? null;
                }

                // Parent Partners Content Grid Items Images
                // First, preserve existing data
                if (isset($page->content['parent_partners_content_grid']['items'])) {
                    $section['parent_partners_content_grid']['items'] = $page->content['parent_partners_content_grid']['items'];
                }

                // Then update with new data if provided
                if ($request->has('parent_partners_content_grid.items')) {
                    foreach ($request->file('parent_partners_content_grid.items', []) as $itemIndex => $itemFiles) {
                        if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['parent_partners_content_grid']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                        } else {
                            // Keep existing image if no new upload
                            $section['parent_partners_content_grid']['items'][$itemIndex]['image'] = $page->content['parent_partners_content_grid']['items'][$itemIndex]['image'] ?? null;
                        }
                    }

                    // Also store the text data for content grid items with removals
                    foreach ($request->input('parent_partners_content_grid.items', []) as $itemIndex => $itemData) {
                        if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                            unset($section['parent_partners_content_grid']['items'][$itemIndex]);
                            continue;
                        }
                        if (isset($itemData['title'])) {
                            $section['parent_partners_content_grid']['items'][$itemIndex]['title'] = $itemData['title'];
                        }
                        if (isset($itemData['description'])) {
                            $section['parent_partners_content_grid']['items'][$itemIndex]['description'] = $itemData['description'];
                        }
                    }
                    if (isset($section['parent_partners_content_grid']['items'])) {
                        $section['parent_partners_content_grid']['items'] = array_values($section['parent_partners_content_grid']['items']);
                    }
                }

                // Parent Partners Image Content Grid Items Images
                // First, preserve existing data
                if (isset($page->content['parent_partners_image_content_grid']['items'])) {
                    $section['parent_partners_image_content_grid']['items'] = $page->content['parent_partners_image_content_grid']['items'];
                }

                // Then update with new data if provided
                if ($request->has('parent_partners_image_content_grid.items')) {
                    foreach ($request->file('parent_partners_image_content_grid.items', []) as $itemIndex => $itemFiles) {
                        if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['parent_partners_image_content_grid']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                        } else {
                            // Keep existing image if no new upload
                            $section['parent_partners_image_content_grid']['items'][$itemIndex]['image'] = $page->content['parent_partners_image_content_grid']['items'][$itemIndex]['image'] ?? null;
                        }
                    }

                    // Also store the text data for image content grid items with removals
                    foreach ($request->input('parent_partners_image_content_grid.items', []) as $itemIndex => $itemData) {
                        if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                            unset($section['parent_partners_image_content_grid']['items'][$itemIndex]);
                            continue;
                        }
                        if (isset($itemData['title'])) {
                            $section['parent_partners_image_content_grid']['items'][$itemIndex]['title'] = $itemData['title'];
                        }
                        if (isset($itemData['description'])) {
                            $section['parent_partners_image_content_grid']['items'][$itemIndex]['description'] = $itemData['description'];
                        }
                    }
                    if (isset($section['parent_partners_image_content_grid']['items'])) {
                        $section['parent_partners_image_content_grid']['items'] = array_values($section['parent_partners_image_content_grid']['items']);
                    }
                }

                // Parent Partners Collaboration Items Images
                // First, preserve existing data
                if (isset($page->content['parent_partners_collaboration']['items'])) {
                    $section['parent_partners_collaboration']['items'] = $page->content['parent_partners_collaboration']['items'];
                }

                // Then update with new data if provided
                if ($request->has('parent_partners_collaboration.items')) {
                    foreach ($request->file('parent_partners_collaboration.items', []) as $itemIndex => $itemFiles) {
                        if (isset($itemFiles['image']) && $itemFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['parent_partners_collaboration']['items'][$itemIndex]['image'] = $this->uploadImage($itemFiles['image'], 'pages');
                        } else {
                            // Keep existing image if no new upload
                            $section['parent_partners_collaboration']['items'][$itemIndex]['image'] = $page->content['parent_partners_collaboration']['items'][$itemIndex]['image'] ?? null;
                        }
                    }

                    // Also store the text data for collaboration items with removals
                    foreach ($request->input('parent_partners_collaboration.items', []) as $itemIndex => $itemData) {
                        if (isset($itemData['remove']) && (string)$itemData['remove'] === '1') {
                            unset($section['parent_partners_collaboration']['items'][$itemIndex]);
                            continue;
                        }
                        if (isset($itemData['title'])) {
                            $section['parent_partners_collaboration']['items'][$itemIndex]['title'] = $itemData['title'];
                        }
                        if (isset($itemData['description'])) {
                            $section['parent_partners_collaboration']['items'][$itemIndex]['description'] = $itemData['description'];
                        }
                    }
                    if (isset($section['parent_partners_collaboration']['items'])) {
                        $section['parent_partners_collaboration']['items'] = array_values($section['parent_partners_collaboration']['items']);
                    }
                }

                // Store text data for parent_partners_banner
                if ($request->has('parent_partners_banner.title')) {
                    $section['parent_partners_banner']['title'] = $request->input('parent_partners_banner.title');
                }

                // Store text data for parent_partners_content_box_3
                if ($request->has('parent_partners_content_box_3.title')) {
                    $section['parent_partners_content_box_3']['title'] = $request->input('parent_partners_content_box_3.title');
                }
                if ($request->has('parent_partners_content_box_3.subtitle')) {
                    $section['parent_partners_content_box_3']['subtitle'] = $request->input('parent_partners_content_box_3.subtitle');
                }
                if ($request->has('parent_partners_content_box_3.description')) {
                    $section['parent_partners_content_box_3']['description'] = $request->input('parent_partners_content_box_3.description');
                }
                if ($request->has('parent_partners_content_box_3.points')) {
                    $section['parent_partners_content_box_3']['points'] = $request->input('parent_partners_content_box_3.points', []);
                }

                // Store text data for parent_partners_content_grid
                if ($request->has('parent_partners_content_grid.title')) {
                    $section['parent_partners_content_grid']['title'] = $request->input('parent_partners_content_grid.title');
                }
                if ($request->has('parent_partners_content_grid.description')) {
                    $section['parent_partners_content_grid']['description'] = $request->input('parent_partners_content_grid.description');
                }

                // Store text data for parent_partners_image_content_grid
                if ($request->has('parent_partners_image_content_grid.title')) {
                    $section['parent_partners_image_content_grid']['title'] = $request->input('parent_partners_image_content_grid.title');
                }
                if ($request->has('parent_partners_image_content_grid.description')) {
                    $section['parent_partners_image_content_grid']['description'] = $request->input('parent_partners_image_content_grid.description');
                }

                // Store text data for parent_partners_point_box
                if ($request->has('parent_partners_point_box.title')) {
                    $section['parent_partners_point_box']['title'] = $request->input('parent_partners_point_box.title');
                }
                if ($request->has('parent_partners_point_box.description')) {
                    $section['parent_partners_point_box']['description'] = $request->input('parent_partners_point_box.description');
                }

                // Handle dynamic points for parent_partners_point_box
                if ($request->has('parent_partners_point_box.points')) {
                    $section['parent_partners_point_box']['points'] = $request->input('parent_partners_point_box.points', []);
                }

                // Store text data for parent_partners_collaboration
                if ($request->has('parent_partners_collaboration.heading')) {
                    $section['parent_partners_collaboration']['heading'] = $request->input('parent_partners_collaboration.heading');
                }
                if ($request->has('parent_partners_collaboration.description')) {
                    $section['parent_partners_collaboration']['description'] = $request->input('parent_partners_collaboration.description');
                }
            }

            // Handle file uploads for withdrawal transfer page (template_slug == 'withdrawal_transfer')
            if ($request->template_slug == 'withdrawal_transfer') {
                // Debug: Log template slug
                \Log::info('Processing withdrawal_transfer template', ['template_slug' => $request->template_slug]);

                // First, preserve existing data
                if (isset($page->content['withdrawl_transfer_banner'])) {
                    $section['withdrawl_transfer_banner'] = $page->content['withdrawl_transfer_banner'];
                }
                if (isset($page->content['withdrawl_transfer_rules'])) {
                    $section['withdrawl_transfer_rules'] = $page->content['withdrawl_transfer_rules'];
                }
                if (isset($page->content['transfer_certificate'])) {
                    $section['transfer_certificate'] = $page->content['transfer_certificate'];
                }

                // Withdrawal Transfer Banner Image
                if ($request->hasFile('withdrawl_transfer_banner.image')) {
                    \Log::info('Banner image file found, uploading...');
                    $section['withdrawl_transfer_banner']['image'] = $this->uploadImage($request->file('withdrawl_transfer_banner.image'), 'pages');
                    \Log::info('Banner image uploaded', ['path' => $section['withdrawl_transfer_banner']['image']]);
                } else {
                    \Log::info('No banner image file found in request');
                }

                // Store text data for withdrawl_transfer_banner
                if ($request->has('withdrawl_transfer_banner.title')) {
                    $section['withdrawl_transfer_banner']['title'] = $request->input('withdrawl_transfer_banner.title');
                }

                // Store text data for withdrawl_transfer_rules
                if ($request->has('withdrawl_transfer_rules.heading')) {
                    $section['withdrawl_transfer_rules']['heading'] = $request->input('withdrawl_transfer_rules.heading');
                }

                // Store text data for withdrawl_transfer_rules sections
                if ($request->has('withdrawl_transfer_rules.sections')) {
                    foreach ($request->input('withdrawl_transfer_rules.sections', []) as $sIndex => $sectionData) {
                        if (isset($sectionData['title'])) {
                            $section['withdrawl_transfer_rules']['sections'][$sIndex]['title'] = $sectionData['title'];
                        }
                        if (isset($sectionData['points'])) {
                            $section['withdrawl_transfer_rules']['sections'][$sIndex]['points'] = $sectionData['points'];
                        }
                    }
                }

                // Store text data for transfer_certificate
                if ($request->has('transfer_certificate.heading')) {
                    $section['transfer_certificate']['heading'] = $request->input('transfer_certificate.heading');
                }

                // Store text data for transfer_certificate certificates
                if ($request->has('transfer_certificate.certificates')) {
                    foreach ($request->input('transfer_certificate.certificates', []) as $cIndex => $certificateData) {
                        if (isset($certificateData['title'])) {
                            $section['transfer_certificate']['certificates'][$cIndex]['title'] = $certificateData['title'];
                        }
                        if (isset($certificateData['url'])) {
                            $section['transfer_certificate']['certificates'][$cIndex]['url'] = $certificateData['url'];
                        }
                    }
                }
            }

            // Handle file uploads for incredible stories page (template_slug == 'incredible-stories')
            if ($request->template_slug == 'incredible-stories') {
                // Stories Banner Image
                if ($request->hasFile('stories_banner.image')) {
                    $section['stories_banner']['image'] = $this->uploadImage($request->file('stories_banner.image'), 'pages');
                }

                // Stories Content Box Image
                if ($request->hasFile('stories_content_box_2.image')) {
                    $section['stories_content_box_2']['image'] = $this->uploadImage($request->file('stories_content_box_2.image'), 'pages');
                }

                // Role Models Images
                if ($request->has('stories_role_model.stories_tagline')) {
                    foreach ($request->file('stories_role_model.stories_tagline', []) as $index => $storyTagline) {
                        if (isset($storyTagline['image'])) {
                            $section['stories_role_model']['stories_tagline'][$index]['image'] = $this->uploadImage($storyTagline['image'], 'pages');
                        }
                    }
                }
            }

            // Handle file uploads for leader-message page
            if ($request->template_slug == 'leader-message') {
                // Leader Message Banner Image
                if ($request->hasFile('leader_msg_banner.image')) {
                    $section['leader_msg_banner']['image'] = $this->uploadImage($request->file('leader_msg_banner.image'), 'pages');
                } else {
                    $section['leader_msg_banner']['image'] = $page->content['leader_msg_banner']['image'] ?? null;
                }

                // Leader Message Tabs Images
                // First, preserve existing data
                if (isset($page->content['leader_message_from_leader']['tabs'])) {
                    $section['leader_message_from_leader']['tabs'] = $page->content['leader_message_from_leader']['tabs'];
                }

                // Then update with new data if provided
                if ($request->has('leader_message_from_leader.tabs')) {
                    foreach ($request->file('leader_message_from_leader.tabs', []) as $tabIndex => $tabFiles) {
                        $removeFlag = $request->input("leader_message_from_leader.tabs.$tabIndex.remove");
                        if ((string)$removeFlag === '1') { unset($section['leader_message_from_leader']['tabs'][$tabIndex]); continue; }
                        if (isset($tabFiles['image']) && $tabFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['image'] = $this->uploadImage($tabFiles['image'], 'pages');
                        }
                    }

                    // Also store the text data for tabs
                    foreach ($request->input('leader_message_from_leader.tabs', []) as $tabIndex => $tabData) {
                        if (isset($tabData['remove']) && (string)$tabData['remove'] === '1') { unset($section['leader_message_from_leader']['tabs'][$tabIndex]); continue; }
                        if (isset($tabData['name'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['name'] = $tabData['name'];
                        }
                        if (isset($tabData['title'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['title'] = $tabData['title'];
                        }
                        if (isset($tabData['leader_name'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['leader_name'] = $tabData['leader_name'];
                        }
                        if (isset($tabData['leader_position'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['leader_position'] = $tabData['leader_position'];
                        }
                        if (isset($tabData['description'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['description'] = $tabData['description'];
                        }
                        if (isset($tabData['description_2'])) {
                            $section['leader_message_from_leader']['tabs'][$tabIndex]['description_2'] = $tabData['description_2'];
                        }
                    }
                    if (isset($section['leader_message_from_leader']['tabs'])) {
                        $section['leader_message_from_leader']['tabs'] = array_values($section['leader_message_from_leader']['tabs']);
                    }
                }

                // Store text data for leader_msg_banner
                if ($request->has('leader_msg_banner.title')) {
                    $section['leader_msg_banner']['title'] = $request->input('leader_msg_banner.title');
                }
            }

            // Handle file uploads for awards accolades page
            if ($request->template_slug == 'awards-accolades') {
                // Awards Accolades Banner Image
                if ($request->hasFile('award_accolades_banner.image')) {
                    $section['award_accolades_banner']['image'] = $this->uploadImage($request->file('award_accolades_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['award_accolades_banner']['image'] = $page->content['award_accolades_banner']['image'] ?? null;
                }

                // Store text data for award_accolades_banner
                if ($request->has('award_accolades_banner.title')) {
                    $section['award_accolades_banner']['title'] = $request->input('award_accolades_banner.title');
                }

                // Handle awards and accolades sections
                // First, preserve existing data
                if (isset($page->content['awards_and_accolades_content']['sections'])) {
                    $section['awards_and_accolades_content']['sections'] = $page->content['awards_and_accolades_content']['sections'];
                }

                // Then update with new data if provided
                if ($request->has('awards_and_accolades_content.sections')) {
                    // Handle file uploads
                    foreach ($request->file('awards_and_accolades_content.sections', []) as $sectionIndex => $sectionFiles) {
                        if (isset($sectionFiles['images'])) {
                            foreach ($sectionFiles['images'] as $imageIndex => $imageFile) {
                                if (isset($imageFile['file']) && $imageFile['file'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['awards_and_accolades_content']['sections'][$sectionIndex]['images'][$imageIndex]['file'] =
                                        $this->uploadImage($imageFile['file'], 'pages');
                                }
                            }
                        }
                    }

                    // Handle text data updates
                    foreach ($request->input('awards_and_accolades_content.sections', []) as $sectionIndex => $sectionData) {
                        // Section removal
                        if (isset($sectionData['remove']) && (string)$sectionData['remove'] === '1') {
                            unset($section['awards_and_accolades_content']['sections'][$sectionIndex]);
                            continue;
                        }
                        if (isset($sectionData['title'])) {
                            $section['awards_and_accolades_content']['sections'][$sectionIndex]['title'] = $sectionData['title'];
                        }
                        if (isset($sectionData['description'])) {
                            $section['awards_and_accolades_content']['sections'][$sectionIndex]['description'] = $sectionData['description'];
                        }
                        // Handle removals
                        if (isset($sectionData['images'])) {
                            $removeWholeSection = false;
                            foreach ($sectionData['images'] as $imageIndex => $imgData) {
                                if (isset($imgData['remove']) && (string)$imgData['remove'] === '1') {
                                    // Requirement: if an image is removed, remove the entire section
                                    $removeWholeSection = true;
                                    break;
                                }
                            }
                            if ($removeWholeSection) {
                                unset($section['awards_and_accolades_content']['sections'][$sectionIndex]);
                                continue;
                            } else if (isset($section['awards_and_accolades_content']['sections'][$sectionIndex]['images'])) {
                                // Filter out any empty images and reindex
                                $section['awards_and_accolades_content']['sections'][$sectionIndex]['images'] = array_values(array_filter(
                                    $section['awards_and_accolades_content']['sections'][$sectionIndex]['images'] ?? [],
                                    function ($img) { return !empty($img) && !empty($img['file']); }
                                ));
                            }
                        }
                    }
                    if (isset($section['awards_and_accolades_content']['sections'])) {
                        // Reindex sections and also ensure each section's images are reindexed
                        $section['awards_and_accolades_content']['sections'] = array_values(array_map(function($sec){
                            if (isset($sec['images'])) {
                                $sec['images'] = array_values($sec['images']);
                            }
                            return $sec;
                        }, $section['awards_and_accolades_content']['sections']));
                    }
                }
            }

            // Handle file uploads for learning stages page
            if ($request->template_slug == 'learning-stages') {
                // Learning Stages Banner Image
                if ($request->hasFile('learning_stages_banner.image')) {
                    $section['learning_stages_banner']['image'] = $this->uploadImage($request->file('learning_stages_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['learning_stages_banner']['image'] = $page->content['learning_stages_banner']['image'] ?? null;
                }

                // Store text data for learning_stages_banner
                if ($request->has('learning_stages_banner.title')) {
                    $section['learning_stages_banner']['title'] = $request->input('learning_stages_banner.title');
                }

                // Handle curriculum tabs
                // First, preserve existing data
                if (isset($page->content['curriculum']['tabs'])) {
                    $section['curriculum']['tabs'] = $page->content['curriculum']['tabs'];
                }

                // Then update with new data if provided
                if ($request->has('curriculum.tabs')) {
                    // Handle file uploads for curriculum tabs with removal
                    foreach ($request->file('curriculum.tabs', []) as $tabIndex => $tabFiles) {
                        $removeTab = $request->input("curriculum.tabs.$tabIndex.remove");
                        if ((string)$removeTab === '1') { unset($section['curriculum']['tabs'][$tabIndex]); continue; }
                        if (isset($tabFiles['image']) && $tabFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['curriculum']['tabs'][$tabIndex]['image'] = $this->uploadImage($tabFiles['image'], 'pages');
                        } else {
                            $section['curriculum']['tabs'][$tabIndex]['image'] = $page->content['curriculum']['tabs'][$tabIndex]['image'] ?? null;
                        }

                        if (isset($tabFiles['contents'])) {
                            foreach ($tabFiles['contents'] as $contentIndex => $contentFiles) {
                                $removeContent = $request->input("curriculum.tabs.$tabIndex.contents.$contentIndex.remove");
                                if ((string)$removeContent === '1') { unset($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]); continue; }
                                if (isset($contentFiles['icon']) && $contentFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] = $this->uploadImage($contentFiles['icon'], 'pages');
                                } else {
                                    $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] = $page->content['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] ?? null;
                                }
                            }
                        }
                    }

                    // Handle text data updates for curriculum tabs with removals
                    foreach ($request->input('curriculum.tabs', []) as $tabIndex => $tabData) {
                        if (isset($tabData['remove']) && (string)$tabData['remove'] === '1') { unset($section['curriculum']['tabs'][$tabIndex]); continue; }
                        if (isset($tabData['title'])) { $section['curriculum']['tabs'][$tabIndex]['title'] = $tabData['title']; }
                        if (isset($tabData['subtitle'])) { $section['curriculum']['tabs'][$tabIndex]['subtitle'] = $tabData['subtitle']; }

                        if (isset($tabData['contents'])) {
                            foreach ($tabData['contents'] as $contentIndex => $contentData) {
                                if (isset($contentData['remove']) && (string)$contentData['remove'] === '1') { unset($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]); continue; }
                                if (isset($contentData['heading'])) { $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['heading'] = $contentData['heading']; }

                                if (isset($contentData['subcontents'])) {
                                    foreach ($contentData['subcontents'] as $subIndex => $subData) {
                                        if (isset($subData['remove']) && (string)$subData['remove'] === '1') { unset($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'][$subIndex]); continue; }
                                        if (isset($subData['heading'])) { $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'][$subIndex]['heading'] = $subData['heading']; }
                                        if (isset($subData['text'])) { $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'][$subIndex]['text'] = $subData['text']; }
                                    }
                                    if (isset($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'])) {
                                        $section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents'] = array_values($section['curriculum']['tabs'][$tabIndex]['contents'][$contentIndex]['subcontents']);
                                    }
                                }
                            }
                            if (isset($section['curriculum']['tabs'][$tabIndex]['contents'])) {
                                $section['curriculum']['tabs'][$tabIndex]['contents'] = array_values($section['curriculum']['tabs'][$tabIndex]['contents']);
                            }
                        }
                    }
                    if (isset($section['curriculum']['tabs'])) {
                        $section['curriculum']['tabs'] = array_values($section['curriculum']['tabs']);
                    }
                }
            }

            // Handle file uploads for curriculum pedagogy page
            if ($request->template_slug == 'curriculum-pedagogy') {
                // Curriculum Pedagogy Banner Image
                if ($request->hasFile('curriculum_pedagogy_banner.image')) {
                    $section['curriculum_pedagogy_banner']['image'] = $this->uploadImage($request->file('curriculum_pedagogy_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['curriculum_pedagogy_banner']['image'] = $page->content['curriculum_pedagogy_banner']['image'] ?? null;
                }

                // Store text data for curriculum_pedagogy_banner
                if ($request->has('curriculum_pedagogy_banner.title')) {
                    $section['curriculum_pedagogy_banner']['title'] = $request->input('curriculum_pedagogy_banner.title');
                }

                // Handle content sections (1, 2, 3)
                $contentSections = ['curriculum_pedagogy_content_1', 'curriculum_pedagogy_content_2', 'curriculum_pedagogy_content_3'];

                foreach ($contentSections as $contentSection) {
                    if ($request->has($contentSection)) {
                        // Handle main image
                        if ($request->hasFile($contentSection . '.image')) {
                            $section[$contentSection]['image'] = $this->uploadImage($request->file($contentSection . '.image'), 'pages');
                        } else {
                            // Keep existing image if no new upload
                            $section[$contentSection]['image'] = $page->content[$contentSection]['image'] ?? null;
                        }

                        // Handle text data
                        if ($request->has($contentSection . '.title')) {
                            $section[$contentSection]['title'] = $request->input($contentSection . '.title');
                        }
                        if ($request->has($contentSection . '.description')) {
                            $section[$contentSection]['description'] = $request->input($contentSection . '.description');
                        }

                        // Handle labels
                        // First, preserve existing labels
                        if (isset($page->content[$contentSection]['labels'])) {
                            $section[$contentSection]['labels'] = $page->content[$contentSection]['labels'];
                        }

                        // Then update with new data if provided
                        if ($request->has($contentSection . '.labels')) {
                            // Handle label file uploads with removal
                            foreach ($request->file($contentSection . '.labels', []) as $labelIndex => $labelFiles) {
                                $removeFlag = $request->input($contentSection . ".labels.$labelIndex.remove");
                                if ((string)$removeFlag === '1') { unset($section[$contentSection]['labels'][$labelIndex]); continue; }
                                if (isset($labelFiles['icon']) && $labelFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section[$contentSection]['labels'][$labelIndex]['icon'] = $this->uploadImage($labelFiles['icon'], 'pages');
                                } else {
                                    // Keep existing icon if no new upload
                                    $section[$contentSection]['labels'][$labelIndex]['icon'] = $page->content[$contentSection]['labels'][$labelIndex]['icon'] ?? null;
                                }
                            }

                            // Handle label text data updates with removal
                            foreach ($request->input($contentSection . '.labels', []) as $labelIndex => $labelData) {
                                if (isset($labelData['remove']) && (string)$labelData['remove'] === '1') { unset($section[$contentSection]['labels'][$labelIndex]); continue; }
                                if (isset($labelData['title'])) {
                                    $section[$contentSection]['labels'][$labelIndex]['title'] = $labelData['title'];
                                }
                                if (isset($labelData['desc'])) {
                                    $section[$contentSection]['labels'][$labelIndex]['desc'] = $labelData['desc'];
                                }
                            }
                            if (isset($section[$contentSection]['labels'])) {
                                $section[$contentSection]['labels'] = array_values($section[$contentSection]['labels']);
                            }
                        }
                    }
                }
            }

            // Handle file uploads for programs for learner page
            if ($request->template_slug == 'programs-for-learner') {
                // Programs for Learner Banner Image
                if ($request->hasFile('learner_program_banner.image')) {
                    $section['learner_program_banner']['image'] = $this->uploadImage($request->file('learner_program_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['learner_program_banner']['image'] = $page->content['learner_program_banner']['image'] ?? null;
                }

                // Store text data for learner_program_banner
                if ($request->has('learner_program_banner.title')) {
                    $section['learner_program_banner']['title'] = $request->input('learner_program_banner.title');
                }

                // Handle curriculum tab section
                // First, preserve existing data
                if (isset($page->content['learner_program_curriculum_tab']['tabs'])) {
                    $section['learner_program_curriculum_tab']['tabs'] = $page->content['learner_program_curriculum_tab']['tabs'];
                }

                // Then update with new data if provided
                if ($request->has('learner_program_curriculum_tab.tabs')) {
                    // Handle file uploads for curriculum tabs
                    foreach ($request->file('learner_program_curriculum_tab.tabs', []) as $tabIndex => $tabFiles) {
                        // Handle content images
                        if (isset($tabFiles['contents'])) {
                            foreach ($tabFiles['contents'] as $contentIndex => $contentFiles) {
                                if (isset($contentFiles['image']) && $contentFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image'] =
                                        $this->uploadImage($contentFiles['image'], 'pages');
                                } else {
                                    // Keep existing image if no new upload
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image'] =
                                        $page->content['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image'] ?? null;
                                }
                                if (isset($contentFiles['icon']) && $contentFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] =
                                        $this->uploadImage($contentFiles['icon'], 'pages');
                                } else {
                                    // Keep existing icon if no new upload
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] =
                                        $page->content['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['icon'] ?? null;
                                }
                            }
                        }

                        // Handle gallery images
                        if (isset($tabFiles['gallery']['items'])) {
                            foreach ($tabFiles['gallery']['items'] as $galleryIndex => $galleryFiles) {
                                if (isset($galleryFiles['image']) && $galleryFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['image'] =
                                        $this->uploadImage($galleryFiles['image'], 'pages');
                                } else {
                                    // Keep existing image if no new upload
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['image'] =
                                        $page->content['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['image'] ?? null;
                                }
                            }
                        }
                    }

                    // Handle text data updates for curriculum tabs (with removals)
                    foreach ($request->input('learner_program_curriculum_tab.tabs', []) as $tabIndex => $tabData) {
                        // Remove entire tab
                        if (isset($tabData['remove']) && (string)$tabData['remove'] === '1') {
                            unset($section['learner_program_curriculum_tab']['tabs'][$tabIndex]);
                            continue;
                        }
                        if (isset($tabData['name'])) {
                            $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['name'] = $tabData['name'];
                        }

                        // Handle content data
                        if (isset($tabData['contents'])) {
                            foreach ($tabData['contents'] as $contentIndex => $contentData) {
                                // Remove content
                                if (isset($contentData['remove']) && (string)$contentData['remove'] === '1') {
                                    unset($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]);
                                    continue;
                                }
                                if (isset($contentData['heading'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['heading'] = $contentData['heading'];
                                }
                                if (isset($contentData['description'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['description'] = $contentData['description'];
                                }
                                if (isset($contentData['image_position'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['image_position'] = $contentData['image_position'];
                                }
                                if (isset($contentData['bg_color'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['bg_color'] = $contentData['bg_color'];
                                }
                                // Points: filter out flagged removals
                                if (isset($contentData['points'])) {
                                    $points = [];
                                    foreach ($contentData['points'] as $pIndex => $pointVal) {
                                        if (is_array($pointVal) && isset($pointVal['remove']) && (string)$pointVal['remove'] === '1') {
                                            continue;
                                        }
                                        $points[] = is_array($pointVal) ? '' : $pointVal;
                                    }
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'][$contentIndex]['points'] = $points;
                                }
                            }
                            if (isset($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'])) {
                                $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents'] = array_values($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['contents']);
                            }
                        }

                        // Handle gallery data
                        if (isset($tabData['gallery'])) {
                            if (isset($tabData['gallery']['enable'])) {
                                $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['enable'] = $tabData['gallery']['enable'];
                            }
                            if (isset($tabData['gallery']['heading'])) {
                                $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['heading'] = $tabData['gallery']['heading'];
                            }
                            if (isset($tabData['gallery']['items'])) {
                                foreach ($tabData['gallery']['items'] as $galleryIndex => $galleryData) {
                                    if (isset($galleryData['remove']) && (string)$galleryData['remove'] === '1') {
                                        unset($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]);
                                        continue;
                                    }
                                    if (isset($galleryData['title'])) {
                                        $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'][$galleryIndex]['title'] = $galleryData['title'];
                                    }
                                }
                                if (isset($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'])) {
                                    $section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items'] = array_values($section['learner_program_curriculum_tab']['tabs'][$tabIndex]['gallery']['items']);
                                }
                            }
                        }
                    }
                    if (isset($section['learner_program_curriculum_tab']['tabs'])) {
                        $section['learner_program_curriculum_tab']['tabs'] = array_values($section['learner_program_curriculum_tab']['tabs']);
                    }
                }
            }

            // Handle file uploads for safety and security page
            if ($request->template_slug == 'safety-and-security') {
                // Safety and Security Banner Image
                if ($request->hasFile('safety_security_banner.image')) {
                    $section['safety_security_banner']['image'] = $this->uploadImage($request->file('safety_security_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['safety_security_banner']['image'] = $page->content['safety_security_banner']['image'] ?? null;
                }

                // Store text data for safety_security_banner
                if ($request->has('safety_security_banner.title')) {
                    $section['safety_security_banner']['title'] = $request->input('safety_security_banner.title');
                }

                // Handle safety and security content section
                if ($request->has('safety_and_security')) {
                    // Handle video overlay image
                    if ($request->hasFile('safety_and_security.video_overlay')) {
                        $section['safety_and_security']['video_overlay'] = $this->uploadImage($request->file('safety_and_security.video_overlay'), 'pages');
                    } else {
                        // Keep existing image if no new upload
                        $section['safety_and_security']['video_overlay'] = $page->content['safety_and_security']['video_overlay'] ?? null;
                    }

                    // Handle text data
                    if ($request->has('safety_and_security.heading')) {
                        $section['safety_and_security']['heading'] = $request->input('safety_and_security.heading');
                    }
                    if ($request->has('safety_and_security.description')) {
                        $section['safety_and_security']['description'] = $request->input('safety_and_security.description');
                    }
                    if ($request->has('safety_and_security.video_url')) {
                        $section['safety_and_security']['video_url'] = $request->input('safety_and_security.video_url');
                    }
                    if ($request->has('safety_and_security.gallery_heading')) {
                        $section['safety_and_security']['gallery_heading'] = $request->input('safety_and_security.gallery_heading');
                    }

                    // Handle gallery images
                    // First, preserve existing gallery data
                    if (isset($page->content['safety_and_security']['gallery'])) {
                        $section['safety_and_security']['gallery'] = $page->content['safety_and_security']['gallery'];
                    }

                    // Then update with new data if provided
                    if ($request->has('safety_and_security.gallery')) {
                        // Handle gallery file uploads (respect removals)
                        foreach ($request->file('safety_and_security.gallery', []) as $galleryIndex => $galleryFiles) {
                            $remove = $request->input("safety_and_security.gallery.$galleryIndex.remove");
                            if ((string)$remove === '1') { unset($section['safety_and_security']['gallery'][$galleryIndex]); continue; }
                            if (isset($galleryFiles['image']) && $galleryFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                                $section['safety_and_security']['gallery'][$galleryIndex]['image'] =
                                    $this->uploadImage($galleryFiles['image'], 'pages');
                            } else {
                                // Keep existing image if no new upload
                                $section['safety_and_security']['gallery'][$galleryIndex]['image'] =
                                    $page->content['safety_and_security']['gallery'][$galleryIndex]['image'] ?? null;
                            }
                        }

                        // Handle gallery text data updates
                        foreach ($request->input('safety_and_security.gallery', []) as $galleryIndex => $galleryData) {
                            if (isset($galleryData['remove']) && (string)$galleryData['remove'] === '1') { unset($section['safety_and_security']['gallery'][$galleryIndex]); continue; }
                            if (isset($galleryData['title'])) {
                                $section['safety_and_security']['gallery'][$galleryIndex]['title'] = $galleryData['title'];
                            }
                        }
                        if (isset($section['safety_and_security']['gallery'])) {
                            $section['safety_and_security']['gallery'] = array_values($section['safety_and_security']['gallery']);
                        }
                    }
                }
            }

            // Handle file uploads for program-for-panchkosh page
            if ($request->template_slug == 'programs-for-panchkosh') {
                // Panchakosh Banner Image
                if ($request->hasFile('panchakosh_banner.image')) {
                    $uploadedImage = $this->uploadImage($request->file('panchakosh_banner.image'), 'pages');
                    $section['panchakosh_banner']['image'] = $uploadedImage;
                } else {
                    // Keep existing image if no new upload
                    $section['panchakosh_banner']['image'] = $page->content['panchakosh_banner']['image'] ?? null;
                }

                // Store text data for panchakosh_banner
                if ($request->has('panchakosh_banner.title')) {
                    $section['panchakosh_banner']['title'] = $request->input('panchakosh_banner.title');
                }

                // Store text data for panchkosh_table
                if ($request->has('panchkosh_table.heading')) {
                    $section['panchkosh_table']['heading'] = $request->input('panchkosh_table.heading');
                }
                if ($request->has('panchkosh_table.description')) {
                    $section['panchkosh_table']['description'] = $request->input('panchkosh_table.description');
                }
                if ($request->has('panchkosh_table.rows')) {
                    $section['panchkosh_table']['rows'] = $request->input('panchkosh_table.rows', []);
                }

                // Store text data for panchkosh_content_box
                if ($request->has('panchkosh_content_box.heading')) {
                    $section['panchkosh_content_box']['heading'] = $request->input('panchkosh_content_box.heading');
                }
                if ($request->has('panchkosh_content_box.description')) {
                    $section['panchkosh_content_box']['description'] = $request->input('panchkosh_content_box.description');
                }

                // Panchkosh Content Box New Images (5 sections)
                // First, preserve existing data
                if (isset($page->content['panchkosh_content_box_new'])) {
                    $section['panchkosh_content_box_new'] = $page->content['panchkosh_content_box_new'];
                }

                // Then update with new data if provided
                if ($request->has('panchkosh_content_box_new')) {
                    foreach ($request->file('panchkosh_content_box_new', []) as $index => $contentFiles) {
                        if (isset($contentFiles['image']) && $contentFiles['image'] instanceof \Illuminate\Http\UploadedFile) {
                            $uploadedImage = $this->uploadImage($contentFiles['image'], 'pages');
                            $section['panchkosh_content_box_new'][$index]['image'] = $uploadedImage;
                        } else {
                            // Keep existing image if no new upload
                            $section['panchkosh_content_box_new'][$index]['image'] = $page->content['panchkosh_content_box_new'][$index]['image'] ?? null;
                        }
                    }

                    // Also store the text data for content box new
                    foreach ($request->input('panchkosh_content_box_new', []) as $index => $contentData) {
                        // Initialize the section if it doesn't exist
                        if (!isset($section['panchkosh_content_box_new'][$index])) {
                            $section['panchkosh_content_box_new'][$index] = [];
                        }

                        if (isset($contentData['title'])) {
                            $section['panchkosh_content_box_new'][$index]['title'] = $contentData['title'];
                        }
                        if (isset($contentData['description'])) {
                            $section['panchkosh_content_box_new'][$index]['description'] = $contentData['description'];
                        }
                        if (isset($contentData['points_title'])) {
                            $section['panchkosh_content_box_new'][$index]['points_title'] = $contentData['points_title'];
                        }
                        if (isset($contentData['points'])) {
                            $section['panchkosh_content_box_new'][$index]['points'] = $contentData['points'];
                        }
                        // Preserve uploaded image if it exists
                        if (isset($section['panchkosh_content_box_new'][$index]['image'])) {
                            // Image already uploaded, keep it
                        }
                    }
                }
            }

            // Handle file uploads for school infrastructure page
            if ($request->template_slug == 'school-infrastructure') {
                // School Infrastructure Banner Image
                if ($request->hasFile('school_infrastructure_banner.image')) {
                    $section['school_infrastructure_banner']['image'] = $this->uploadImage($request->file('school_infrastructure_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['school_infrastructure_banner']['image'] = $page->content['school_infrastructure_banner']['image'] ?? null;
                }

                // Store text data for school_infrastructure_banner
                if ($request->has('school_infrastructure_banner.title')) {
                    $section['school_infrastructure_banner']['title'] = $request->input('school_infrastructure_banner.title');
                }

                // Handle gallery showcase section
                // First, preserve existing data
                if (isset($page->content['gallery_showcase']['tabs'])) {
                    $section['gallery_showcase']['tabs'] = $page->content['gallery_showcase']['tabs'];
                }

                // Then update with new data if provided
                if ($request->has('gallery_showcase.tabs')) {
                    // Handle file uploads for gallery showcase tabs
                    foreach ($request->file('gallery_showcase.tabs', []) as $tabIndex => $tabFiles) {
                        // Handle gallery images
                        if (isset($tabFiles['galleries'])) {
                            foreach ($tabFiles['galleries'] as $galleryIndex => $galleryFiles) {
                                if (isset($galleryFiles['images'])) {
                                    foreach ($galleryFiles['images'] as $imageIndex => $imageFile) {
                                        // If a new upload is present, replace
                                        if ($imageFile instanceof \Illuminate\Http\UploadedFile) {
                                            $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] =
                                                $this->uploadImage($imageFile, 'pages');
                                        } else {
                                            // Check removal flag from input
                                            $removeFlag = $request->input("gallery_showcase.tabs.$tabIndex.galleries.$galleryIndex.images.$imageIndex.remove");
                                            if ((string)$removeFlag === '1') {
                                                $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] = null;
                                            } else {
                                                // Keep existing image if no new upload and not removed
                                                $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] =
                                                    $page->content['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] ?? null;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    // Additionally, process image-level remove flags that may not appear in $request->file
                    foreach ($request->input('gallery_showcase.tabs', []) as $tabIndex => $tabData) {
                        if ((string)($tabData['remove'] ?? '0') === '1') {
                            // whole tab removed; skip
                            continue;
                        }
                        if (!isset($tabData['galleries'])) { continue; }
                        foreach ($tabData['galleries'] as $galleryIndex => $galleryData) {
                            if ((string)($galleryData['remove'] ?? '0') === '1') {
                                // whole gallery removed; skip
                                continue;
                            }
                            if (!isset($galleryData['images'])) { continue; }
                            foreach ($galleryData['images'] as $imageIndex => $imageData) {
                                $removeFlag = $request->input("gallery_showcase.tabs.$tabIndex.galleries.$galleryIndex.images.$imageIndex.remove");
                                if ((string)$removeFlag === '1') {
                                    $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'][$imageIndex] = null;
                                }
                            }
                        }
                    }

                    // Handle text data updates for gallery showcase tabs
                    foreach ($request->input('gallery_showcase.tabs', []) as $tabIndex => $tabData) {
                        // If tab marked removed, drop it
                        if ((string)($tabData['remove'] ?? '0') === '1') {
                            unset($section['gallery_showcase']['tabs'][$tabIndex]);
                            continue;
                        }
                        if (isset($tabData['name'])) {
                            $section['gallery_showcase']['tabs'][$tabIndex]['name'] = $tabData['name'];
                        }
                        if (isset($tabData['description'])) {
                            $section['gallery_showcase']['tabs'][$tabIndex]['description'] = $tabData['description'];
                        }

                        // Handle gallery data
                        if (isset($tabData['galleries'])) {
                            foreach ($tabData['galleries'] as $galleryIndex => $galleryData) {
                                // If gallery marked removed, drop it
                                if ((string)($galleryData['remove'] ?? '0') === '1') {
                                    unset($section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]);
                                    continue;
                                }
                                if (isset($galleryData['name'])) {
                                    $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['name'] = $galleryData['name'];
                                }

                                // Clean images array of nulls (from removal)
                                if (isset($section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'])) {
                                    $images = $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'];
                                    $section['gallery_showcase']['tabs'][$tabIndex]['galleries'][$galleryIndex]['images'] = array_values(array_filter($images, function ($img) {
                                        return !empty($img);
                                    }));
                                }
                            }
                            // Re-index galleries
                            if (isset($section['gallery_showcase']['tabs'][$tabIndex]['galleries'])) {
                                $section['gallery_showcase']['tabs'][$tabIndex]['galleries'] = array_values($section['gallery_showcase']['tabs'][$tabIndex]['galleries']);
                            }
                        }
                    }

                    // Re-index tabs after removals
                    if (isset($section['gallery_showcase']['tabs'])) {
                        $section['gallery_showcase']['tabs'] = array_values($section['gallery_showcase']['tabs']);
                    }
                }
            }

                // Handle file uploads for daycare program page
            if ($request->template_slug == 'daycare-program') {
                // Daycare Banner Image
                if ($request->hasFile('daycare_lagacy_banner.image')) {
                    $section['daycare_lagacy_banner']['image'] = $this->uploadImage($request->file('daycare_lagacy_banner.image'), 'pages');
                    } else {
                    	// Keep existing image if no new upload
                    	$section['daycare_lagacy_banner']['image'] = $page->content['daycare_lagacy_banner']['image'] ?? null;
                }

                // Store text data for daycare_lagacy_banner
                if ($request->has('daycare_lagacy_banner.title')) {
                    $section['daycare_lagacy_banner']['title'] = $request->input('daycare_lagacy_banner.title');
                }

                // Store text data for daycare_content_box
                if ($request->has('daycare_content_box.heading')) {
                    $section['daycare_content_box']['heading'] = $request->input('daycare_content_box.heading');
                }
                if ($request->has('daycare_content_box.description')) {
                    $section['daycare_content_box']['description'] = $request->input('daycare_content_box.description');
                }

                    // Daycare Content Box 2 - Section One
                if ($request->hasFile('daycare_content_box_2_one.image')) {
                    $section['daycare_content_box_2_one']['image'] = $this->uploadImage($request->file('daycare_content_box_2_one.image'), 'pages');
                    } else {
                        // If explicitly removed, null it; otherwise keep existing
                        if ((string)$request->input('daycare_content_box_2_one.remove_image') === '1') {
                            $section['daycare_content_box_2_one']['image'] = null;
                        } else {
                        	$section['daycare_content_box_2_one']['image'] = $page->content['daycare_content_box_2_one']['image'] ?? null;
                        }
                }

                if ($request->has('daycare_content_box_2_one.title')) {
                    $section['daycare_content_box_2_one']['title'] = $request->input('daycare_content_box_2_one.title');
                }
                if ($request->has('daycare_content_box_2_one.description')) {
                    $section['daycare_content_box_2_one']['description'] = $request->input('daycare_content_box_2_one.description');
                }
                if ($request->has('daycare_content_box_2_one.points')) {
                    $section['daycare_content_box_2_one']['points'] = $request->input('daycare_content_box_2_one.points', []);
                }

                // Daycare Content Box - Section One
                if ($request->has('daycare_content_box_one.heading')) {
                    $section['daycare_content_box_one']['heading'] = $request->input('daycare_content_box_one.heading');
                }
                if ($request->has('daycare_content_box_one.description')) {
                    $section['daycare_content_box_one']['description'] = $request->input('daycare_content_box_one.description');
                }

                    // Daycare Content Box 2 - Section Two
                if ($request->hasFile('daycare_content_box_2_two.image')) {
                    $section['daycare_content_box_2_two']['image'] = $this->uploadImage($request->file('daycare_content_box_2_two.image'), 'pages');
                    } else {
                        if ((string)$request->input('daycare_content_box_2_two.remove_image') === '1') {
                            $section['daycare_content_box_2_two']['image'] = null;
                        } else {
                        	$section['daycare_content_box_2_two']['image'] = $page->content['daycare_content_box_2_two']['image'] ?? null;
                        }
                }

                if ($request->has('daycare_content_box_2_two.title')) {
                    $section['daycare_content_box_2_two']['title'] = $request->input('daycare_content_box_2_two.title');
                }
                if ($request->has('daycare_content_box_2_two.description')) {
                    $section['daycare_content_box_2_two']['description'] = $request->input('daycare_content_box_2_two.description');
                }
                if ($request->has('daycare_content_box_2_two.points')) {
                    $section['daycare_content_box_2_two']['points'] = $request->input('daycare_content_box_2_two.points', []);
                }

                    // Daycare Content Box 2 - Section Three
                if ($request->hasFile('daycare_content_box_2_three.image')) {
                    $section['daycare_content_box_2_three']['image'] = $this->uploadImage($request->file('daycare_content_box_2_three.image'), 'pages');
                    } else {
                        if ((string)$request->input('daycare_content_box_2_three.remove_image') === '1') {
                            $section['daycare_content_box_2_three']['image'] = null;
                        } else {
                        	$section['daycare_content_box_2_three']['image'] = $page->content['daycare_content_box_2_three']['image'] ?? null;
                        }
                }

                if ($request->has('daycare_content_box_2_three.title')) {
                    $section['daycare_content_box_2_three']['title'] = $request->input('daycare_content_box_2_three.title');
                }
                if ($request->has('daycare_content_box_2_three.description')) {
                    $section['daycare_content_box_2_three']['description'] = $request->input('daycare_content_box_2_three.description');
                }
                if ($request->has('daycare_content_box_2_three.points')) {
                    $section['daycare_content_box_2_three']['points'] = $request->input('daycare_content_box_2_three.points', []);
                }
            }

            // Handle file uploads for scholarship financial page
            if ($request->template_slug == 'scholarship-financial') {
                // Scholarship Financial Banner Image
                if ($request->hasFile('scholarship_financial_banner.image')) {
                    $section['scholarship_financial_banner']['image'] = $this->uploadImage($request->file('scholarship_financial_banner.image'), 'pages');
                } else {
                    // Keep existing image if no new upload
                    $section['scholarship_financial_banner']['image'] = $page->content['scholarship_financial_banner']['image'] ?? null;
                }

                // Store text data for scholarship_financial_banner
                if ($request->has('scholarship_financial_banner.title')) {
                    $section['scholarship_financial_banner']['title'] = $request->input('scholarship_financial_banner.title');
                }

                // Scholarship Entry Section
                if ($request->hasFile('scholarship_entry_section.image')) {
                    $section['scholarship_entry_section']['image'] = $this->uploadImage($request->file('scholarship_entry_section.image'), 'pages');
                } else {
                    if ((string)$request->input('scholarship_entry_section.remove_image') === '1') {
                        $section['scholarship_entry_section']['image'] = null;
                    } else {
                        // Keep existing image if no new upload
                        $section['scholarship_entry_section']['image'] = $page->content['scholarship_entry_section']['image'] ?? null;
                    }
                }

                if ($request->has('scholarship_entry_section.heading')) {
                    $section['scholarship_entry_section']['heading'] = $request->input('scholarship_entry_section.heading');
                }
                if ($request->has('scholarship_entry_section.description')) {
                    $section['scholarship_entry_section']['description'] = $request->input('scholarship_entry_section.description');
                }
                if ($request->has('scholarship_entry_section.points')) {
                    $points = $request->input('scholarship_entry_section.points', []);
                    $pointsRemove = $request->input('scholarship_entry_section.points_remove', []);
                    $filtered = [];
                    foreach ($points as $idx => $val) {
                        if (isset($pointsRemove[$idx]) && (string)$pointsRemove[$idx] === '1') { continue; }
                        if ($val !== null && $val !== '') { $filtered[] = $val; }
                    }
                    $section['scholarship_entry_section']['points'] = array_values($filtered);
                }

                // Eligibility Criteria Section image
                if ($request->hasFile('eligibility_criteria.image')) {
                    $section['eligibility_criteria']['image'] = $this->uploadImage($request->file('eligibility_criteria.image'), 'pages');
                } else {
                    if ((string)$request->input('eligibility_criteria.remove_image') === '1') {
                        $section['eligibility_criteria']['image'] = null;
                    } else {
                        // Keep existing image if no new upload
                        $section['eligibility_criteria']['image'] = $page->content['eligibility_criteria']['image'] ?? null;
                    }
                }

                if ($request->has('eligibility_criteria.heading')) {
                    $section['eligibility_criteria']['heading'] = $request->input('eligibility_criteria.heading');
                }
                if ($request->has('eligibility_criteria.description')) {
                    $section['eligibility_criteria']['description'] = $request->input('eligibility_criteria.description');
                }

                // Handle eligibility criteria items (support both structures)
                // Old structure: criteria with icons
                if (isset($page->content['eligibility_criteria']['criteria'])) {
                    $section['eligibility_criteria']['criteria'] = $page->content['eligibility_criteria']['criteria'];
                }
                if ($request->has('eligibility_criteria.criteria')) {
                    foreach ($request->input('eligibility_criteria.criteria', []) as $index => $criteriaData) {
                        // allow removal by flag
                        if ((string)($criteriaData['remove'] ?? '0') === '1') { unset($section['eligibility_criteria']['criteria'][$index]); continue; }
                        $section['eligibility_criteria']['criteria'][$index] = $criteriaData;
                    }
                    if (isset($section['eligibility_criteria']['criteria'])) {
                        $section['eligibility_criteria']['criteria'] = array_values($section['eligibility_criteria']['criteria']);
                    }
                }
                if ($request->hasFile('eligibility_criteria.criteria')) {
                    foreach ($request->file('eligibility_criteria.criteria', []) as $index => $criteriaFiles) {
                        if (isset($criteriaFiles['icon']) && $criteriaFiles['icon'] instanceof \Illuminate\Http\UploadedFile) {
                            $section['eligibility_criteria']['criteria'][$index]['icon'] = $this->uploadImage($criteriaFiles['icon'], 'pages');
                        } else {
                            $section['eligibility_criteria']['criteria'][$index]['icon'] = $page->content['eligibility_criteria']['criteria'][$index]['icon'] ?? null;
                        }
                    }
                }

                // New structure: sections with points, plus notes and important_note
                if ($request->has('eligibility_criteria.sections')) {
                    $sectionsInput = $request->input('eligibility_criteria.sections', []);
                    $builtSections = [];
                    foreach ($sectionsInput as $sIndex => $sec) {
                        if ((string)($sec['remove'] ?? '0') === '1') { continue; }
                        $built = [];
                        if (isset($sec['title'])) { $built['title'] = $sec['title']; }
                        // points with optional points_remove
                        $points = $sec['points'] ?? [];
                        $removeMap = $sec['points_remove'] ?? [];
                        $filteredPoints = [];
                        foreach ($points as $pIdx => $pVal) {
                            if (isset($removeMap[$pIdx]) && (string)$removeMap[$pIdx] === '1') { continue; }
                            if ($pVal !== null && $pVal !== '') { $filteredPoints[] = $pVal; }
                        }
                        if (!empty($filteredPoints)) { $built['points'] = array_values($filteredPoints); }
                        $builtSections[] = $built;
                    }
                    $section['eligibility_criteria']['sections'] = $builtSections;
                }
                // notes and important note
                if ($request->has('eligibility_criteria.notes')) {
                    $notes = $request->input('eligibility_criteria.notes', []);
                    $notesRemove = $request->input('eligibility_criteria.notes_remove', []);
                    $filteredNotes = [];
                    foreach ($notes as $nIdx => $nVal) {
                        if (isset($notesRemove[$nIdx]) && (string)$notesRemove[$nIdx] === '1') { continue; }
                        if ($nVal !== null && $nVal !== '') { $filteredNotes[] = $nVal; }
                    }
                    $section['eligibility_criteria']['notes'] = array_values($filteredNotes);
                }
                if ($request->has('eligibility_criteria.important_note')) {
                    $section['eligibility_criteria']['important_note'] = $request->input('eligibility_criteria.important_note');
                }
            }

        // Handle facilitator enablement page
        if ($request->template_slug == 'facilitators-enablement') {
            // Initialize sections with request data first
            $section['facilitator_enablement_banner'] = $request->facilitator_enablement_banner ?? [];
            $section['facilitator_enablement_facilitator_content'] = $request->facilitator_enablement_facilitator_content ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('facilitator_enablement_banner.image')) {
                $section['facilitator_enablement_banner']['image'] = $this->uploadImage($request->file('facilitator_enablement_banner.image'), 'pages');
            } else {
                // Keep existing image if no new upload
                $section['facilitator_enablement_banner']['image'] = $existingContent['facilitator_enablement_banner']['image'] ?? null;
            }

            // Handle first section image
            if ($request->hasFile('facilitator_enablement_facilitator_content.first.image')) {
                $section['facilitator_enablement_facilitator_content']['first']['image'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.first.image'), 'pages');
            } else {
                $section['facilitator_enablement_facilitator_content']['first']['image'] = $existingContent['facilitator_enablement_facilitator_content']['first']['image'] ?? null;
            }

            // Handle second section image
            if ($request->hasFile('facilitator_enablement_facilitator_content.second.image')) {
                $section['facilitator_enablement_facilitator_content']['second']['image'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.second.image'), 'pages');
            } else {
                $section['facilitator_enablement_facilitator_content']['second']['image'] = $existingContent['facilitator_enablement_facilitator_content']['second']['image'] ?? null;
            }

            // Handle third section images
            if ($request->hasFile('facilitator_enablement_facilitator_content.third.image_one')) {
                $section['facilitator_enablement_facilitator_content']['third']['image_one'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.third.image_one'), 'pages');
            } else {
                $section['facilitator_enablement_facilitator_content']['third']['image_one'] = $existingContent['facilitator_enablement_facilitator_content']['third']['image_one'] ?? null;
            }

            if ($request->hasFile('facilitator_enablement_facilitator_content.third.image_two')) {
                $section['facilitator_enablement_facilitator_content']['third']['image_two'] = $this->uploadImage($request->file('facilitator_enablement_facilitator_content.third.image_two'), 'pages');
            } else {
                $section['facilitator_enablement_facilitator_content']['third']['image_two'] = $existingContent['facilitator_enablement_facilitator_content']['third']['image_two'] ?? null;
            }
        }

        // Handle admission procedure page
        if ($request->template_slug == 'admission-procedure') {
            // Initialize sections with request data first
            $section['admission_procedure_banner'] = $request->admission_procedure_banner ?? [];
            $section['admission_procedure_content_box_2'] = $request->admission_procedure_content_box_2 ?? [];
            $section['admission_procedure_point_box_one'] = $request->admission_procedure_point_box_one ?? [];
            $section['admission_procedure_point_box_two'] = $request->admission_procedure_point_box_two ?? [];
            $section['admission_procedure_point_box_three'] = $request->admission_procedure_point_box_three ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('admission_procedure_banner.image')) {
                $section['admission_procedure_banner']['image'] = $this->uploadImage($request->file('admission_procedure_banner.image'), 'pages');
            } else {
                $section['admission_procedure_banner']['image'] = $existingContent['admission_procedure_banner']['image'] ?? null;
            }

            // Handle content box 2 image
            if ($request->hasFile('admission_procedure_content_box_2.image')) {
                $section['admission_procedure_content_box_2']['image'] = $this->uploadImage($request->file('admission_procedure_content_box_2.image'), 'pages');
            } else {
                $section['admission_procedure_content_box_2']['image'] = $existingContent['admission_procedure_content_box_2']['image'] ?? null;
            }
        }

        // Handle programs for careers page
        if ($request->template_slug == 'programs-for-careers') {
            // Initialize sections with request data first
            $section['programs_career_banner'] = $request->programs_career_banner ?? [];
            $section['programs_career_content_box_4'] = $request->programs_career_content_box_4 ?? [];
            $section['programs_career_point_box'] = $request->programs_career_point_box ?? [];
            $section['programs_career_candidates_apply'] = $request->programs_career_candidates_apply ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('programs_career_banner.image')) {
                $section['programs_career_banner']['image'] = $this->uploadImage($request->file('programs_career_banner.image'), 'pages');
            } else {
                $section['programs_career_banner']['image'] = $existingContent['programs_career_banner']['image'] ?? null;
            }

            // Handle content box 4 image
            if ($request->hasFile('programs_career_content_box_4.image')) {
                $section['programs_career_content_box_4']['image'] = $this->uploadImage($request->file('programs_career_content_box_4.image'), 'pages');
            } else {
                $section['programs_career_content_box_4']['image'] = $existingContent['programs_career_content_box_4']['image'] ?? null;
            }
        }

        // Handle professional development programs page
        if ($request->template_slug == 'professional-development-programs') {
            // Initialize sections with request data first
            $section['professional_development_banner'] = $request->professional_development_banner ?? [];
            $section['professional_development_image_content'] = $request->professional_development_image_content ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('professional_development_banner.image')) {
                $section['professional_development_banner']['image'] = $this->uploadImage($request->file('professional_development_banner.image'), 'pages');
            } else {
                $section['professional_development_banner']['image'] = $existingContent['professional_development_banner']['image'] ?? null;
            }

            // Handle image content image
            if ($request->hasFile('professional_development_image_content.image')) {
                $section['professional_development_image_content']['image'] = $this->uploadImage($request->file('professional_development_image_content.image'), 'pages');
            } else {
                $section['professional_development_image_content']['image'] = $existingContent['professional_development_image_content']['image'] ?? null;
            }
        }

        // Handle alums and beyond page
        if ($request->template_slug == 'alums_and_beyond') {
            // Initialize sections with request data first
            $section['alums_beyond_banner'] = $request->alums_beyond_banner ?? [];
            $section['alums_beyond_alums_and_beyond'] = $request->alums_beyond_alums_and_beyond ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('alums_beyond_banner.image')) {
                $section['alums_beyond_banner']['image'] = $this->uploadImage($request->file('alums_beyond_banner.image'), 'pages');
            } else {
                $section['alums_beyond_banner']['image'] = $existingContent['alums_beyond_banner']['image'] ?? null;
            }

            // Handle main image
            if ($request->hasFile('alums_beyond_alums_and_beyond.main_image')) {
                $section['alums_beyond_alums_and_beyond']['main_image'] = $this->uploadImage($request->file('alums_beyond_alums_and_beyond.main_image'), 'pages');
            } else {
                $section['alums_beyond_alums_and_beyond']['main_image'] = $existingContent['alums_beyond_alums_and_beyond']['main_image'] ?? null;
            }

            // Handle alumni images (array of images) - 1-based indexing with remove flags
            if ($request->has('alums_beyond_alums_and_beyond.alumnis')) {
                $alumnis = $request->alums_beyond_alums_and_beyond['alumnis'] ?? [];
                $existingAlumnis = $existingContent['alums_beyond_alums_and_beyond']['alumnis'] ?? [];
                $section['alums_beyond_alums_and_beyond']['alumnis'] = [];

                foreach ($alumnis as $index => $alumni) {
                    if (isset($alumni['remove']) && (string)$alumni['remove'] === '1') {
                        continue;
                    }
                    $entry = [
                        'text' => $alumni['text'] ?? null,
                    ];
                    if ($request->hasFile("alums_beyond_alums_and_beyond.alumnis.{$index}.image")) {
                        $entry['image'] = $this->uploadImage($request->file("alums_beyond_alums_and_beyond.alumnis.{$index}.image"), 'pages');
                    } else {
                        $entry['image'] = $alumni['existing_image'] ?? ($existingAlumnis[$index]['image'] ?? null);
                    }
                    $section['alums_beyond_alums_and_beyond']['alumnis'][] = $entry;
                }
            }
        }

        // Handle ananad/anand vihar home page (update)
        if ($request->template_slug == 'ananad-vihar-home' || $request->template_slug == 'anand-vihar-home') {
            // Initialize sections with request data first
            $section['ananad_vihar_home_banner'] = $request->ananad_vihar_home_banner ?? [];
            $section['ananad_vihar_home_section2'] = $request->ananad_vihar_home_section2 ?? [];
            $section['ananad_vihar_home_programs_gallery'] = $request->ananad_vihar_home_programs_gallery ?? [];
            $section['ananad_vihar_home_main_gallery'] = $request->ananad_vihar_home_main_gallery ?? [];
            $section['ananad_vihar_home_testimonial'] = $request->ananad_vihar_home_testimonial ?? [];
            $section['ananad_vihar_home_counters'] = $request->ananad_vihar_home_counters ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Banner image
            if ($request->hasFile('ananad_vihar_home_banner.image')) {
                $section['ananad_vihar_home_banner']['image'] = $this->uploadImage($request->file('ananad_vihar_home_banner.image'), 'pages');
            } else {
                $section['ananad_vihar_home_banner']['image'] = $request->ananad_vihar_home_banner['existing_image'] ?? ($existingContent['ananad_vihar_home_banner']['image'] ?? null);
            }

            // Section2 items
            $sec2Items = $request->input('ananad_vihar_home_section2.items', []);
            foreach (array_keys($sec2Items) as $idx) {
                if ($request->hasFile("ananad_vihar_home_section2.items.$idx.image")) {
                    $section['ananad_vihar_home_section2']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_section2.items.$idx.image"), 'pages');
                } else {
                    $section['ananad_vihar_home_section2']['items'][$idx]['image'] = $request->input("ananad_vihar_home_section2.items.$idx.existing_image") ?? ($existingContent['ananad_vihar_home_section2']['items'][$idx]['image'] ?? null);
                }
            }

            // Programs gallery items
            $pgItems = $request->input('ananad_vihar_home_programs_gallery.items', []);
            foreach (array_keys($pgItems) as $idx) {
                if ($request->hasFile("ananad_vihar_home_programs_gallery.items.$idx.image")) {
                    $section['ananad_vihar_home_programs_gallery']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_programs_gallery.items.$idx.image"), 'pages');
                } else {
                    $section['ananad_vihar_home_programs_gallery']['items'][$idx]['image'] = $request->input("ananad_vihar_home_programs_gallery.items.$idx.existing_image") ?? ($existingContent['ananad_vihar_home_programs_gallery']['items'][$idx]['image'] ?? null);
                }
                // persist text fields for each program item (title, years)
                $itemData = $request->input("ananad_vihar_home_programs_gallery.items.$idx", []);
                if (isset($itemData['title'])) {
                    $section['ananad_vihar_home_programs_gallery']['items'][$idx]['title'] = $itemData['title'];
                }
                if (isset($itemData['years'])) {
                    $section['ananad_vihar_home_programs_gallery']['items'][$idx]['years'] = $itemData['years'];
                }
            }

            // Section level title and description for programs gallery
            if ($request->has('ananad_vihar_home_programs_gallery.title')) {
                $section['ananad_vihar_home_programs_gallery']['title'] = $request->input('ananad_vihar_home_programs_gallery.title');
            }
            if ($request->has('ananad_vihar_home_programs_gallery.description')) {
                $section['ananad_vihar_home_programs_gallery']['description'] = $request->input('ananad_vihar_home_programs_gallery.description');
            }

            // Testimonial items (image per testimonial)
            $tItems = $request->input('ananad_vihar_home_testimonial.items', []);
            $existingTItems = $existingContent['ananad_vihar_home_testimonial']['items'] ?? [];
            foreach (array_keys($tItems) as $idx) {
                if ($request->hasFile("ananad_vihar_home_testimonial.items.$idx.image")) {
                    $section['ananad_vihar_home_testimonial']['items'][$idx]['image'] = $this->uploadImage($request->file("ananad_vihar_home_testimonial.items.$idx.image"), 'pages');
                } else {
                    $section['ananad_vihar_home_testimonial']['items'][$idx]['image'] = $request->input("ananad_vihar_home_testimonial.items.$idx.existing_image") ?? ($existingTItems[$idx]['image'] ?? null);
                }
            }

            // Main gallery image (single)
            if ($request->hasFile('ananad_vihar_home_main_gallery.image')) {
                $section['ananad_vihar_home_main_gallery']['image'] = $this->uploadImage($request->file('ananad_vihar_home_main_gallery.image'), 'pages/gallery');
            } else {
                $section['ananad_vihar_home_main_gallery']['image'] = $request->input('ananad_vihar_home_main_gallery.existing_image') ?? ($existingContent['ananad_vihar_home_main_gallery']['image'] ?? null);
            }
        }

        // Handle withdrawal and transfer certificate page
        if ($request->template_slug == 'withdrawal-and-transfer-certificate') {
            // Initialize sections with request data first
            $section['withdrawl_transfer_banner'] = $request->withdrawl_transfer_banner ?? [];
            $section['withdrawl_transfer_rules'] = $request->withdrawl_transfer_rules ?? [];
            $section['transfer_certificate'] = $request->transfer_certificate ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner image
            if ($request->hasFile('withdrawl_transfer_banner.image')) {
                $section['withdrawl_transfer_banner']['image'] = $this->uploadImage($request->file('withdrawl_transfer_banner.image'), 'pages');
            } else {
                // Preserve existing image if no new upload
                // First check if the form data has an existing image path, otherwise use existing from database
                $section['withdrawl_transfer_banner']['image'] = $request->withdrawl_transfer_banner['existing_image'] ?? $existingContent['withdrawl_transfer_banner']['image'] ?? null;
            }
        }

        // Handle home page
        if ($request->template_slug == 'home') {
            // Initialize sections with request data first
            $section['banner'] = $request->banner ?? [];
            $section['welcome'] = $request->welcome ?? [];
            $section['education_facilities'] = $request->education_facilities ?? [];
            $section['why_sapphire'] = $request->why_sapphire ?? [];
            $section['curriculum'] = $request->curriculum ?? [];
            $section['gallery'] = $request->gallery ?? [];
            $section['community'] = $request->community ?? [];
            $section['collaboration'] = $request->collaboration ?? [];
            $section['testimonial'] = $request->testimonial ?? [];
            $section['voice'] = $request->voice ?? [];

            // Preserve existing images and handle new uploads
            $existingContent = $page->content ?? [];

            // Handle banner images
            if ($request->hasFile('banner.image')) {
                $section['banner']['image'] = $this->uploadImage($request->file('banner.image'), 'pages');
            } else {
                $section['banner']['image'] = $request->banner['existing_image'] ?? $existingContent['banner']['image'] ?? null;
            }
            if ($request->hasFile('banner.sm_image')) {
                $section['banner']['sm_image'] = $this->uploadImage($request->file('banner.sm_image'), 'pages');
            } else {
                $section['banner']['sm_image'] = $request->banner['existing_sm_image'] ?? $existingContent['banner']['sm_image'] ?? null;
            }

            // Handle welcome images
            if ($request->hasFile('welcome.image')) {
                $section['welcome']['image'] = $this->uploadImage($request->file('welcome.image'), 'pages');
            } else {
                $section['welcome']['image'] = $request->welcome['existing_image'] ?? $existingContent['welcome']['image'] ?? null;
            }
            if ($request->hasFile('welcome.sm_image')) {
                $section['welcome']['sm_image'] = $this->uploadImage($request->file('welcome.sm_image'), 'pages');
            } else {
                $section['welcome']['sm_image'] = $request->welcome['existing_sm_image'] ?? $existingContent['welcome']['sm_image'] ?? null;
            }

            // Handle education facilities icons
            if ($request->has('education_facilities.facilities')) {
                $facilities = $request->education_facilities['facilities'] ?? [];
                $existingFacilities = $existingContent['education_facilities']['facilities'] ?? [];
                foreach ($facilities as $index => $facility) {
                    if ($request->hasFile("education_facilities.facilities.{$index}.icon")) {
                        $section['education_facilities']['facilities'][$index]['icon'] = $this->uploadImage($request->file("education_facilities.facilities.{$index}.icon"), 'pages');
                    } else {
                        $section['education_facilities']['facilities'][$index]['icon'] = $facility['existing_icon'] ?? $existingFacilities[$index]['icon'] ?? null;
                    }
                }
            }

            // Handle why sapphire feature images
            if ($request->has('why_sapphire.features')) {
                $features = $request->why_sapphire['features'] ?? [];
                $existingFeatures = $existingContent['why_sapphire']['features'] ?? [];
                foreach ($features as $index => $feature) {
                    if ($request->hasFile("why_sapphire.features.{$index}.image")) {
                        $section['why_sapphire']['features'][$index]['image'] = $this->uploadImage($request->file("why_sapphire.features.{$index}.image"), 'pages');
                    } else {
                        $section['why_sapphire']['features'][$index]['image'] = $feature['existing_image'] ?? $existingFeatures[$index]['image'] ?? null;
                    }
                }
            }

            // Handle curriculum level images
            if ($request->has('curriculum.levels')) {
                $levels = $request->curriculum['levels'] ?? [];
                $existingLevels = $existingContent['curriculum']['levels'] ?? [];
                foreach ($levels as $index => $level) {
                    if ($request->hasFile("curriculum.levels.{$index}.image")) {
                        $section['curriculum']['levels'][$index]['image'] = $this->uploadImage($request->file("curriculum.levels.{$index}.image"), 'pages');
                    } else {
                        $section['curriculum']['levels'][$index]['image'] = $level['existing_image'] ?? $existingLevels[$index]['image'] ?? null;
                    }
                }
            }

            // Handle gallery images
            if ($request->has('gallery.images')) {
                $images = $request->gallery['images'] ?? [];
                $existingImages = $existingContent['gallery']['images'] ?? [];
                foreach ($images as $index => $image) {
                    if ($request->hasFile("gallery.images.{$index}")) {
                        $section['gallery']['images'][$index] = $this->uploadImage($request->file("gallery.images.{$index}"), 'pages');
                    } else {
                        $section['gallery']['images'][$index] = $image['existing_image'] ?? $existingImages[$index] ?? null;
                    }
                }
            }

            // Handle community images
            if ($request->hasFile('community.images')) {
                $section['community']['images'] = $this->uploadImage($request->file('community.images'), 'pages');
            } else {
                $section['community']['images'] = $request->community['existing_images'] ?? $existingContent['community']['images'] ?? null;
            }

            // Handle collaboration logos
            if ($request->has('collaborations.logos')) {
                $logos = $request->collaborations['logos'] ?? [];
                $existingLogos = $existingContent['collaborations']['logos'] ?? [];
                foreach ($logos as $index => $logo) {
                    if ($request->hasFile("collaborations.logos.{$index}")) {
                        $section['collaborations']['logos'][$index] = $this->uploadImage($request->file("collaborations.logos.{$index}"), 'pages');
                    } else {
                        $section['collaborations']['logos'][$index] = $logo['existing_logo'] ?? $existingLogos[$index] ?? null;
                    }
                }
            }

            // Handle testimonial thumbnails and videos
            if ($request->has('testimonials.items')) {
                $items = $request->testimonials['items'] ?? [];
                $existingItems = $existingContent['testimonials']['items'] ?? [];
                foreach ($items as $index => $item) {
                    if ($request->hasFile("testimonials.items.{$index}.thumbnail")) {
                        $section['testimonials']['items'][$index]['thumbnail'] = $this->uploadImage($request->file("testimonials.items.{$index}.thumbnail"), 'pages');
                    } else {
                        $section['testimonials']['items'][$index]['thumbnail'] = $item['existing_thumbnail'] ?? $existingItems[$index]['thumbnail'] ?? null;
                    }

                    if ($request->hasFile("testimonials.items.{$index}.video_file")) {
                        $section['testimonials']['items'][$index]['video_file'] = $this->uploadImage($request->file("testimonials.items.{$index}.video_file"), 'pages');
                    } else {
                        $section['testimonials']['items'][$index]['video_file'] = $item['existing_video_file'] ?? $existingItems[$index]['video_file'] ?? null;
                    }
                }
            }

            // Handle voice images and videos
            if ($request->has('voices.items')) {
                $items = $request->voices['items'] ?? [];
                $existingItems = $existingContent['voices']['items'] ?? [];
                foreach ($items as $index => $item) {
                    if ($request->hasFile("voices.items.{$index}.image")) {
                        $section['voices']['items'][$index]['image'] = $this->uploadImage($request->file("voices.items.{$index}.image"), 'pages');
                    } else {
                        $section['voices']['items'][$index]['image'] = $item['existing_image'] ?? $existingItems[$index]['image'] ?? null;
                    }

                    if ($request->hasFile("voices.items.{$index}.video_file")) {
                        $section['voices']['items'][$index]['video_file'] = $this->uploadImage($request->file("voices.items.{$index}.video_file"), 'pages');
                    } else {
                        $section['voices']['items'][$index]['video_file'] = $item['existing_video_file'] ?? $existingItems[$index]['video_file'] ?? null;
                    }
                }
            }
        }


            $page->update([
                'title' => $request->title,
                'slug' => $request->slug,
                'templete_id' => $request->template_id,
                'content' => $section,
                'school_slug' => $request->school_slug
            ]);

            return redirect()->route('admin.page.index')
                ->with('success', 'Page updated successfully');
        }



    public function page_destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.page.index')
            ->with('success', 'Page deleted successfully');
    }

    public function page_menu()
    {
        return view('admin.page.menu', [
            'pages' => Page::all()
        ]);
    }
}
