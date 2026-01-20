<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $uploadPath = public_path('uploads');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);

            File::makeDirectory($uploadPath . '/profile_images', 0755, true);
            File::makeDirectory($uploadPath . '/documents', 0755, true);
            File::makeDirectory($uploadPath . '/temporary', 0755, true);

            File::put($uploadPath . '/profile_images/.gitkeep', '');
            File::put($uploadPath . '/documents/.gitkeep', '');
            File::put($uploadPath . '/temporary/.gitkeep', '');
        }
    }
}
