<?php

namespace Database\Seeders;

use App\Models\Partner;
use App\Models\Project;
use App\Models\SiteContent;
use App\Models\SiteTheme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('cms.pages') as $page => $definition) {
            foreach ($definition['sections'] as $fields) {
                foreach ($fields as $key => $field) {
                    SiteContent::query()->firstOrCreate(
                        ['page' => $page, 'content_key' => $key],
                        ['value' => $field['default']],
                    );
                }
            }
        }

        foreach (config('cms.projects') as $index => $project) {
            $slug = Str::slug($project['title']);

            Project::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    ...$project,
                    'slug' => $slug,
                    'is_featured' => in_array($index, [1, 3, 8], true),
                    'sort_order' => $index,
                ],
            );
        }

        foreach (config('cms.partners') as $index => $partner) {
            $slug = Str::slug($partner['name']);

            Partner::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $partner['name'],
                    'category' => $partner['category'] ?? 'Business Partner',
                    'description' => $partner['description'] ?? 'Kerja sama dalam pengembangan layanan bisnis.',
                    'logo_path' => 'image/'.$partner['logo'],
                    'sort_order' => $index,
                ],
            );
        }

        SiteTheme::query()->firstOrCreate(['id' => 1], config('cms.theme'));
    }
}
