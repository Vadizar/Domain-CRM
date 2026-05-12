<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Services\DomainChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DomainController extends Controller
{
    public function index(): View
    {
        $domains = Auth::user()
            ->domains()
            ->with('latestCheck')
            ->withCount('checks')
            ->latest()
            ->paginate(12);

        return view('domains.index', compact('domains'));
    }

    public function create(): View
    {
        return view('domains.create', [
            'domain' => new Domain([
                'check_interval_minutes' => 5,
                'timeout_seconds' => 5,
                'check_method' => Domain::METHOD_HEAD,
                'is_active' => true,
            ]),
            'methods' => Domain::METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedDomainAttributes($request);

        $domain = Auth::user()->domains()->create($attributes + [
            'next_check_at' => now(),
        ]);

        return redirect()
            ->route('domains.show', $domain)
            ->with('status', 'Домен добавлен. Первая проверка будет выполнена ближайшим запуском scheduler.');
    }

    public function show(Domain $domain): View
    {
        $this->ensureOwner($domain);

        $checks = $domain->checks()
            ->latest('checked_at')
            ->paginate(25);

        return view('domains.show', compact('domain', 'checks'));
    }

    public function edit(Domain $domain): View
    {
        $this->ensureOwner($domain);

        return view('domains.edit', [
            'domain' => $domain,
            'methods' => Domain::METHODS,
        ]);
    }

    public function update(Request $request, Domain $domain): RedirectResponse
    {
        $this->ensureOwner($domain);

        $domain->update($this->validatedDomainAttributes($request, $domain));

        if ($domain->wasChanged(['check_interval_minutes', 'is_active'])) {
            $domain->forceFill(['next_check_at' => $domain->is_active ? now() : null])->save();
        }

        return redirect()
            ->route('domains.show', $domain)
            ->with('status', 'Настройки домена обновлены.');
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        $this->ensureOwner($domain);

        $domain->delete();

        return redirect()
            ->route('domains.index')
            ->with('status', 'Домен удален.');
    }

    public function checkNow(Domain $domain, DomainChecker $checker): RedirectResponse
    {
        $this->ensureOwner($domain);

        $check = $checker->check($domain);

        return redirect()
            ->route('domains.show', $domain)
            ->with('status', sprintf(
                'Проверка выполнена: %s, HTTP %s, %d мс.',
                $check->is_available ? 'доступен' : 'недоступен',
                $check->status_code ?? '-',
                $check->response_time_ms,
            ));
    }

    private function validatedDomainAttributes(Request $request, ?Domain $domain = null): array
    {
        $uniqueUrlRule = Rule::unique('domains', 'url')->where('user_id', Auth::id());

        if ($domain?->exists) {
            $uniqueUrlRule->ignore($domain);
        }

        $request->merge([
            'url' => $this->normalizeUrl((string) $request->input('url')),
            'is_active' => $request->boolean('is_active'),
            'notify_on_failure' => $request->boolean('notify_on_failure'),
        ]);

        return $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'url' => [
                'required',
                'url:http,https',
                'max:2048',
                $uniqueUrlRule,
            ],
            'check_interval_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'timeout_seconds' => ['required', 'integer', 'min:1', 'max:60'],
            'check_method' => ['required', Rule::in(Domain::METHODS)],
            'is_active' => ['boolean'],
            'notify_on_failure' => ['boolean'],
        ]);
    }

    private function normalizeUrl(string $url): string
    {
        $url = trim($url);

        if ($url === '') {
            return $url;
        }

        if (! preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://'.$url;
        }

        return rtrim($url, '/');
    }

    private function ensureOwner(Domain $domain): void
    {
        abort_unless($domain->user_id === Auth::id(), 404);
    }
}
