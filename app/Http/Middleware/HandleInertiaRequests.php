<?php

namespace App\Http\Middleware;

use App\Models\Pengaturan;
use App\Support\UiMode;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'inertia';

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
        $user = $request->user();
        $pengaturan = Pengaturan::current();
        $anjunganTheme = $pengaturan->anjunganTheme();

        return [
            ...parent::share($request),
            'appName' => config('app.name', 'SIMRS'),
            'appLongName' => $pengaturan->namaPanjang(),
            'uiMode' => UiMode::current($request),
            'riltTheme' => [
                'key' => $anjunganTheme['key'] ?? 'green',
                'label' => $anjunganTheme['label'] ?? 'Default',
                'primary' => $anjunganTheme['primary'] ?? '#059669',
                'primaryDark' => $anjunganTheme['primary_dark'] ?? '#047857',
                'vars' => $pengaturan->riltCssVariables(),
            ],
            'adminlte' => [
                'title' => config('adminlte.title', 'SIMRS'),
                'titlePrefix' => config('adminlte.title_prefix', ''),
                'titlePostfix' => config('adminlte.title_postfix', ''),
                'logo' => config('adminlte.logo', 'SIMRS'),
                'logoImg' => config('adminlte.logo_img', 'vendor/adminlte/dist/img/AdminLTELogo.png'),
                'logoImgAlt' => config('adminlte.logo_img_alt', 'SIMRS'),
                'layoutBoxed' => (bool) config('adminlte.layout_boxed', false),
                'layoutFixedSidebar' => (bool) config('adminlte.layout_fixed_sidebar', true),
                'layoutFixedNavbar' => (bool) config('adminlte.layout_fixed_navbar', false),
                'layoutDarkMode' => (bool) config('adminlte.layout_dark_mode', false),
                'classesBody' => (string) config('adminlte.classes_body', 'text-xs'),
                'classesSidebar' => (string) config('adminlte.classes_sidebar', 'sidebar-dark-primary elevation-4'),
                'classesTopnav' => (string) config('adminlte.classes_topnav', 'navbar-white navbar-light'),
                'sidebarMini' => config('adminlte.sidebar_mini', 'lg'),
                'sidebarCollapse' => (bool) config('adminlte.sidebar_collapse', true),
                'sidebarCollapseRemember' => (bool) config('adminlte.sidebar_collapse_remember', false),
                'sidebarCollapseRememberNoTransition' => (bool) config('adminlte.sidebar_collapse_remember_no_transition', true),
                'sidebarNavAccordion' => (bool) config('adminlte.sidebar_nav_accordion', false),
                'sidebarNavAnimationSpeed' => (int) config('adminlte.sidebar_nav_animation_speed', 300),
            ],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->getKey(),
                    'name' => $user->name,
                    'email' => $user->email ?? '',
                    'roles' => method_exists($user, 'getRoleNames')
                        ? $user->getRoleNames()->values()->all()
                        : [],
                    'permissions' => method_exists($user, 'getAllPermissions')
                        ? $user->getAllPermissions()->pluck('name')->values()->all()
                        : [],
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
            ],
        ];
    }
}
