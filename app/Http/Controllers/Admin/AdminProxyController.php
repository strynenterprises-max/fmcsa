<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProxySetting;
use App\Services\Proxy\ProxyManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProxyController extends Controller
{
    public function index(): View
    {
        $proxies = ProxySetting::latest()->get();

        return view('admin.proxies.index', compact('proxies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'protocol' => ['required', 'in:http,https,socks5'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
        ]);

        $proxy = new ProxySetting([
            'name' => $validated['name'],
            'host' => $validated['host'],
            'port' => $validated['port'],
            'protocol' => $validated['protocol'],
            'username' => $validated['username'] ?? null,
            'is_active' => true,
        ]);

        if (! empty($validated['password'])) {
            $proxy->password = $validated['password'];
        }

        $proxy->save();

        AuditLog::record('admin.proxy_created', $request->user()->id, null, $proxy);

        return back()->with('success', 'Proxy added securely.');
    }

    public function update(Request $request, ProxySetting $proxy): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'protocol' => ['required', 'in:http,https,socks5'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $proxy->fill([
            'name' => $validated['name'],
            'host' => $validated['host'],
            'port' => $validated['port'],
            'protocol' => $validated['protocol'],
            'username' => $validated['username'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($validated['password'])) {
            $proxy->password = $validated['password'];
        }

        $proxy->save();

        return back()->with('success', 'Proxy configuration updated.');
    }

    public function test(ProxySetting $proxy, ProxyManager $proxyManager): RedirectResponse
    {
        $result = $proxyManager->testConnection($proxy);

        if ($result['success']) {
            return back()->with('success', "Proxy \"{$proxy->name}\" connected successfully (HTTP {$result['status']}).");
        }

        return back()->with('error', "Proxy \"{$proxy->name}\" failed: {$result['error']}");
    }

    public function destroy(ProxySetting $proxy): RedirectResponse
    {
        $proxy->delete();

        return back()->with('success', 'Proxy deleted.');
    }
}
