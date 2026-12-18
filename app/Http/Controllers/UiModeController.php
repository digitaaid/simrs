<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\UiMode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class UiModeController extends Controller
{
    public function switch(Request $request): RedirectResponse|Response
    {
        $validated = $request->validate([
            'mode' => ['required', 'string', 'in:'.UiMode::MODE_LIVEWIRE.','.UiMode::MODE_RILT],
            'from' => ['nullable', 'string', 'max:255'],
        ]);

        $mode = $validated['mode'];
        $request->session()->put(UiMode::SESSION_KEY, $mode);

        $targetUrl = UiMode::resolveTargetUrl($mode, $validated['from'] ?? null);

        if ($request->header('X-Inertia') && $mode === UiMode::MODE_LIVEWIRE) {
            return Inertia::location($targetUrl);
        }

        return redirect()->to($targetUrl);
    }
}
