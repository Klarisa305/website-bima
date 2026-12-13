<?php

namespace App\Services;

use App\Models\SiteContent;

class SiteContentService
{
    /**
     * @return array<string, array{label: string, default: string, type: string}>
     */
    public function fields(string $page): array
    {
        $sections = config("cms.pages.{$page}.sections", []);
        $fields = [];

        foreach ($sections as $sectionFields) {
            $fields = [...$fields, ...$sectionFields];
        }

        return $fields;
    }

    /**
     * @return array<string, string>
     */
    public function page(string $page): array
    {
        $defaults = [];

        foreach ($this->fields($page) as $key => $field) {
            $defaults[$key] = $field['default'];
        }

        return array_replace(
            $defaults,
            SiteContent::query()
                ->where('page', $page)
                ->pluck('value', 'content_key')
                ->all(),
        );
    }

    /**
     * @param  array<string, string>  $values
     */
    public function savePage(string $page, array $values): void
    {
        foreach ($this->fields($page) as $key => $field) {
            if (! array_key_exists($key, $values)) {
                continue;
            }

            SiteContent::query()->updateOrCreate(
                ['page' => $page, 'content_key' => $key],
                ['value' => $values[$key]],
            );
        }
    }
}
