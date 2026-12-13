<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

/** Admin > Languages: the list shown in the globe popup. Strings live in lang/{code}.json. */
class LanguageController extends Controller
{
    public function index(): View
    {
        $languages = Language::query()->orderBy('sort')->orderBy('name')->get();
        $missing = $languages->filter(fn ($l) => ! is_file(lang_path($l->code.'.json')) && $l->code !== 'en')->pluck('code')->all();

        return view('admin.languages.index', compact('languages', 'missing'));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'regex:/^[a-z]{2,3}(-[A-Za-z]{2,4})?$/', Rule::unique('languages', 'code')],
            'name' => ['required', 'string', 'max:80'],
            'native_name' => ['required', 'string', 'max:80'],
            'direction' => ['required', 'in:ltr,rtl'],
        ]);
        $lang = Language::query()->create($data + ['active' => true, 'is_default' => false, 'sort' => (int) Language::query()->max('sort') + 1]);
        $this->flush();
        $audit->log('language.added', $lang, [], $data);

        return back()->with('status', $lang->name.' added. Add lang/'.$lang->code.'.json for the translated text; until then the English text shows.');
    }

    public function update(Request $request, Language $language, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'native_name' => ['required', 'string', 'max:80'],
            'direction' => ['required', 'in:ltr,rtl'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
        $active = $request->boolean('active');
        $makeDefault = $request->boolean('is_default');

        if ($language->is_default && ! $active) {
            return back()->with('error', 'The default language must stay active. Choose another default first.');
        }
        if ($makeDefault && ! $active) {
            return back()->with('error', 'A default language must be active.');
        }

        $old = $language->only(['active', 'is_default', 'direction', 'sort']);
        DB::transaction(function () use ($language, $data, $active, $makeDefault) {
            if ($makeDefault) {
                Language::query()->where('id', '!=', $language->getKey())->update(['is_default' => false]);
            }
            $language->update($data + ['active' => $active, 'is_default' => $makeDefault || $language->is_default, 'sort' => $data['sort'] ?? $language->sort]);
        });
        $this->flush();
        $audit->log('language.updated', $language, $old, $language->only(['active', 'is_default', 'direction', 'sort']));

        return back()->with('status', $language->name.' saved.');
    }

    public function destroy(Language $language, AuditLogger $audit): RedirectResponse
    {
        if ($language->is_default) {
            return back()->with('error', 'The default language cannot be removed.');
        }
        $audit->log('language.removed', $language, $language->only(['code', 'name']), []);
        $language->delete();
        $this->flush();

        return back()->with('status', 'Language removed.');
    }

    private function flush(): void
    {
        Cache::forget('languages.active');
    }
}
