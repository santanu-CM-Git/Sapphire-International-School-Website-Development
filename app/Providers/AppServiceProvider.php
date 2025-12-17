<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use App\Models\ContactInfo;
// use Illuminate\Filesystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        // Fix: Bind 'files' alias for Laravel 11
        // $this->app->alias(Filesystem::class, 'files');

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share settings and contact_info with all frontend views
        View::composer('frontend.*', function ($view) {
            $settings = Setting::pluck('value', 'key')->map(function ($value, $key) {
                // if (in_array($key, ['quick_link_one', 'quick_link_two'])) {
                if (in_array($key, ['quick_link_one', 'quick_link_two', 'quick_link_one_crossings', 'quick_link_two_crossings'])) {
                    return json_decode($value, true) ?? [];
                }
                return $value;
            })->toArray();

            $contact_info = ContactInfo::latest()->first();
            $content = null;

            if ($contact_info && $contact_info->content) {
                $content = is_string($contact_info->content) ? json_decode($contact_info->content, true) : $contact_info->content;
            }

            $view->with([
                'settings' => $settings,
                'contact_info' => $contact_info,
                'content' => $content
            ]);
        });
    }
}
