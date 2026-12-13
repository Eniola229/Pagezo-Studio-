<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\DeleteMediaObject;
use App\Models\MediaFile;
use App\Models\SiteMedia;
use App\Models\Template;
use App\Models\Tool;
use Illuminate\Support\Facades\Cache;

/**
 * Every image and video on the public site is a named slot. The admin uploads or replaces the file for
 * each slot from Admin > Site media; pages ask for a slot by key and fall back to a designed placeholder.
 */
class SiteMediaService
{
    private const CACHE_KEY = 'pagezo.site_media';

    /** @return array<string, array{kind: string, url: ?string, poster: ?string, alt: ?string, aspect: ?string}> */
    public function map(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                $map = [];
                SiteMedia::query()->with(['file', 'poster'])->get()->each(function (SiteMedia $slot) use (&$map) {
                    $map[$slot->key] = [
                        'kind' => $slot->kind,
                        'url' => $slot->file?->url() ?: $slot->fallback_url,
                        'poster' => $slot->poster?->url(),
                        'alt' => $slot->alt,
                        'aspect' => $slot->aspect,
                    ];
                });

                return $map;
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public function get(string $key): ?array
    {
        return $this->map()[$key] ?? null;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Attach (or clear) the file for a slot. The previous file is removed from storage. */
    public function assign(SiteMedia $slot, ?MediaFile $file, string $field = 'media_file_id'): void
    {
        $previous = $slot->{$field} ? MediaFile::query()->find($slot->{$field}) : null;
        $slot->{$field} = $file?->getKey();
        $slot->save();

        if ($previous && $previous->getKey() !== $file?->getKey()) {
            $previous->delete();
            DeleteMediaObject::dispatch($previous->getKey());
        }

        $this->flush();
    }

    /** Create any missing slots from config/site_media.php and from tools and templates. Never touches uploaded files. */
    public function sync(): int
    {
        $created = 0;
        $sort = 0;

        $ensure = function (string $key, array $def) use (&$created, &$sort) {
            $sort++;
            $slot = SiteMedia::query()->firstOrNew(['key' => $key]);
            $isNew = ! $slot->exists;
            $slot->fill([
                'label' => $def['label'],
                'group' => $def['group'],
                'kind' => $def['kind'],
                'aspect' => $def['aspect'] ?? null,
                'hint' => $def['hint'] ?? null,
                'sort' => $sort,
            ])->save();
            $created += $isNew ? 1 : 0;
        };

        foreach ((array) config('site_media.slots') as $key => $def) {
            $ensure($key, $def);
        }

        foreach (Tool::query()->orderBy('sort')->get() as $tool) {
            $ensure("tool.{$tool->slug}.card", ['label' => $tool->name.' - card image', 'group' => 'Tools', 'kind' => 'image', 'aspect' => '16/10', 'hint' => 'Shown on the tools grid and the home page.']);
            $ensure("tool.{$tool->slug}.hero", ['label' => $tool->name.' - hero video or image', 'group' => 'Tools', 'kind' => 'video', 'aspect' => '16/9', 'hint' => 'Shown at the top of the tool page. A short looping demo works best.']);
        }

        foreach (Template::query()->orderBy('category')->orderBy('sort')->get() as $tpl) {
            $ensure("template.{$tpl->slug}.preview", ['label' => $tpl->name.' - preview', 'group' => 'Template previews', 'kind' => 'image', 'aspect' => '4/5', 'hint' => 'Preview image for the template gallery.']);
        }

        $this->flush();

        return $created;
    }
}
