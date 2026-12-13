<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\SiteMedia;
use App\Services\AuditLogger;
use App\Services\SiteMediaService;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** One CRUD for every simple content type, driven by config/admin_content.php. */
class ContentController extends Controller
{
    public function __construct(private readonly SiteMediaService $slots, private readonly AuditLogger $audit) {}

    private function def(string $resource): array
    {
        $def = config("admin_content.$resource");
        abort_unless(is_array($def), 404);

        return $def;
    }

    public function index(Request $request, string $resource): View
    {
        $def = $this->def($resource);
        /** @var class-string<Model> $model */
        $model = $def['model'];
        $q = trim((string) $request->query('q', ''));

        $query = $model::query()->with($def['with'] ?? []);
        if ($q !== '') {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
            $search = collect($def['fields'])->filter(fn ($f) => in_array($f['type'], ['text'], true))->keys()->take(3);
            $query->where(fn ($w) => $search->each(fn ($col) => $w->orWhere($col, 'like', $like)));
        }
        foreach ($def['order'] as $col) {
            $query->orderBy($col);
        }

        return view('admin.content.index', [
            'resource' => $resource, 'def' => $def, 'rows' => $query->paginate(25)->withQueryString(), 'q' => $q,
        ]);
    }

    public function create(string $resource): View
    {
        return $this->form($resource, new ($this->def($resource)['model']));
    }

    public function edit(string $resource, string $id): View
    {
        $def = $this->def($resource);

        return $this->form($resource, $def['model']::query()->findOrFail($id));
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->def($resource);
        $model = new $def['model'];
        $this->save($request, $resource, $def, $model);

        return redirect(route("admin.content.$resource.edit", ['id' => $model->getKey()], false))->with('status', ucfirst($def['singular']).' created.');
    }

    public function update(Request $request, string $resource, string $id): RedirectResponse
    {
        $def = $this->def($resource);
        $model = $def['model']::query()->findOrFail($id);
        $this->save($request, $resource, $def, $model);

        return back()->with('status', ucfirst($def['singular']).' saved.');
    }

    public function destroy(string $resource, string $id): RedirectResponse
    {
        $def = $this->def($resource);
        $model = $def['model']::query()->findOrFail($id);
        $this->audit->log("content.$resource.deleted", $model, $model->attributesToArray(), []);
        $model->delete();
        $this->afterChange($def);

        return redirect(route("admin.content.$resource.index", [], false))->with('status', ucfirst($def['singular']).' deleted.');
    }

    /* ----------------------------------------------------------------- */

    private function form(string $resource, Model $model): View
    {
        $def = $this->def($resource);
        $options = [];
        $slotRows = [];
        foreach ($def['fields'] as $name => $f) {
            if (($f['options_model'] ?? null)) {
                [$class, $col] = $f['options_model'];
                $options[$name] = $class::query()->orderBy($col)->pluck($col, 'id')->all();
            }
            if ($f['type'] === 'media' && $model->exists) {
                $slotRows[$name] = SiteMedia::query()->with('file')->where('key', $this->slotKey($f['slot'], $model))->first();
            }
        }

        return view('admin.content.form', [
            'resource' => $resource, 'def' => $def, 'model' => $model, 'options' => $options, 'slotRows' => $slotRows,
            'icons' => Icons::names(),
            'uploadEndpoint' => preg_replace('#/init$#', '', route('admin.uploads.init', [], false)),
        ]);
    }

    private function slotKey(string $pattern, Model $model): string
    {
        return str_replace('{slug}', (string) $model->getAttribute('slug'), $pattern);
    }

    private function save(Request $request, string $resource, array $def, Model $model): void
    {
        $rules = [];
        foreach ($def['fields'] as $name => $f) {
            if ($f['type'] === 'media') {
                $rules[$name.'_id'] = ['nullable', 'uuid'];

                continue;
            }
            if ($f['type'] === 'toggle') {
                continue;
            }
            $r = is_string($f['rules'] ?? null) ? explode('|', $f['rules']) : ($f['rules'] ?? ['nullable']);
            if (! empty($f['unique'])) {
                $r[] = Rule::unique($model->getTable(), $name)->ignore($model->exists ? $model->getKey() : null);
            }
            if ($f['type'] === 'icon') {
                $r[] = Rule::in(Icons::names());
            }
            if ($f['type'] === 'select' && isset($f['options'])) {
                $r[] = Rule::in(array_keys($f['options']));
            }
            $rules[$name] = $r;
        }
        $data = $request->validate($rules);

        $before = $model->exists ? $model->attributesToArray() : [];
        $values = [];
        foreach ($def['fields'] as $name => $f) {
            if ($f['type'] === 'media') {
                continue;
            }
            if ($f['type'] === 'toggle') {
                $values[$name] = $request->boolean($name);
            } elseif ($f['type'] === 'number') {
                $values[$name] = ($data[$name] ?? '') === '' || ! isset($data[$name]) ? ($f['default'] ?? null) : (int) $data[$name];
            } else {
                $values[$name] = isset($data[$name]) && $data[$name] !== '' ? $data[$name] : null;
            }
        }

        if (array_key_exists('slug', $def['fields']) && empty($values['slug'])) {
            $source = $def['fields']['slug']['from'] ?? 'name';
            $values['slug'] = $this->uniqueSlug($model, Str::slug((string) ($values[$source] ?? '')) ?: Str::random(8));
        }

        $model->fill($values)->save();

        foreach ($def['fields'] as $name => $f) {
            if ($f['type'] === 'media' && ! empty($data[$name.'_id'])) {
                $this->attach($f, $this->slotKey($f['slot'], $model), $data[$name.'_id'], $name);
            }
        }

        $this->audit->log("content.$resource.".($before ? 'updated' : 'created'), $model, $before, $model->attributesToArray());
        $this->afterChange($def);
    }

    private function uniqueSlug(Model $model, string $base): string
    {
        $slug = $base;
        $i = 2;
        while ($model::query()->where('slug', $slug)->when($model->exists, fn ($q) => $q->whereKeyNot($model->getKey()))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function attach(array $field, string $key, string $fileId, string $inputName): void
    {
        $this->slots->sync();
        $slot = SiteMedia::query()->where('key', $key)->first();
        $file = MediaFile::query()->whereKey($fileId)->where('status', 'ready')->first();
        $ok = $file && $slot && ($slot->kind === 'video' ? in_array($file->kind, ['video', 'image'], true) : $file->kind === 'image');
        if (! $ok) {
            throw ValidationException::withMessages([$inputName.'_id' => 'That upload is not ready or is the wrong type for this slot.']);
        }
        $this->slots->assign($slot, $file);
    }

    private function afterChange(array $def): void
    {
        if (! empty($def['sync_media'])) {
            $this->slots->sync();
        }
        Cache::forget('marketing.nav');
    }
}
