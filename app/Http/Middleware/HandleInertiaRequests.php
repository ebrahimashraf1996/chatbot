<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * Determine the root view dynamically based on framework preference.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     */
    public function rootView(Request $request): string
    {
        // Check for framework preference in query parameter or session
        $framework = $request->query('framework',
            $request->session()->get('preferred_framework', 'vue')
        );

        // Store framework preference in session for subsequent requests
        if ($request->query('framework')) {
            $request->session()->put('preferred_framework', $framework);
        }

        return $framework === 'react' ? 'app-react' : 'app';
    }

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'framework' => $request->session()->get('preferred_framework', 'vue'),
        ];
    }
}
