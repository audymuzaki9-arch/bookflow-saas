<?php

namespace App\Http\Controllers\Installer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Installer\CreateAdminAccountRequest;
use App\Http\Requests\Installer\SaveEnvironmentRequest;
use App\Models\User;
use App\Services\Installer\DatabaseConnectionTester;
use App\Services\Installer\EnvironmentWriter;
use App\Services\Installer\RequirementsChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

/**
 * Web Installer wizard: server requirements, environment configuration,
 * Super Admin creation and self-locking on completion.
 */
class InstallerController extends Controller
{
    /**
     * Create the controller with its collaborators.
     */
    public function __construct(
        protected RequirementsChecker $checker,
        protected DatabaseConnectionTester $connectionTester,
        protected EnvironmentWriter $envWriter,
    ) {}

    /**
     * Step 1 — server requirements and permissions overview.
     */
    public function requirements(): View
    {
        return view('installer.steps.requirements', [
            'phpVersion' => $this->checker->phpVersion(),
            'extensions' => $this->checker->extensions(),
            'permissions' => $this->checker->permissions(),
            'phpPassed' => $this->checker->phpRequirementsPassed(),
            'permissionsPassed' => $this->checker->permissionsPassed(),
            'allPassed' => $this->checker->allPassed(),
        ]);
    }

    /**
     * Step 2 — environment and database configuration form.
     */
    public function environment(): View
    {
        return view('installer.steps.environment');
    }

    /**
     * Step 2 submit — test the connection, write the .env file
     * and prepare the next step.
     */
    public function saveEnvironment(SaveEnvironmentRequest $request): RedirectResponse
    {
        $databaseConfig = $request->databaseConfig();

        try {
            $this->connectionTester->verify($databaseConfig);
        } catch (RuntimeException $exception) {
            return back()
                ->withInput($request->safe()->except(['db_password']))
                ->withErrors(['db_database' => $exception->getMessage()]);
        }

        $this->envWriter->write([
            'APP_NAME' => (string) $request->validated('app_name'),
            'APP_URL' => (string) $request->validated('app_url'),
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $databaseConfig['host'],
            'DB_PORT' => (string) $databaseConfig['port'],
            'DB_DATABASE' => $databaseConfig['database'],
            'DB_USERNAME' => $databaseConfig['username'],
            'DB_PASSWORD' => $databaseConfig['password'] ?? '',
            'SESSION_DRIVER' => 'file',
            'CACHE_STORE' => 'database',
            'QUEUE_CONNECTION' => 'database',
        ]);

        // Regenerate a fresh application key so every purchase ships unique.
        Artisan::call('key:generate', ['--force' => true]);

        $request->session()->put('installer.environment_saved', true);

        return redirect()->route('installer.account');
    }

    /**
     * Step 3 — first Super Admin account form.
     */
    public function account(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('installer.environment_saved') !== true) {
            return redirect()->route('installer.environment');
        }

        return view('installer.steps.account');
    }

    /**
     * Step 3 submit — migrate, seed, create the Super Admin
     * and lock the installer.
     */
    public function saveAccount(CreateAdminAccountRequest $request): RedirectResponse
    {
        try {
            Artisan::call('migrate', ['--force' => true]);

            Artisan::call('db:seed', ['--force' => true]);

            $user = User::create([
                'name' => (string) $request->validated('name'),
                'email' => (string) $request->validated('email'),
                'password' => (string) $request->validated('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'status' => 'active',
            ]);

            $this->writeInstallMarker();

            Artisan::call('optimize:clear');
        } catch (Throwable $exception) {
            Log::error('Installer failed to complete the installation', [
                'reason' => $exception->getMessage(),
            ]);

            return back()
                ->withInput($request->safe()->except(['password', 'password_confirmation']))
                ->withErrors([
                    'general' => __('installer/account.installation_failed', [
                        'reason' => $exception->getMessage(),
                    ]),
                ]);
        }

        return redirect()->route('installer.complete', ['admin' => $user->email]);
    }

    /**
     * Step 4 — success page.
     */
    public function complete(Request $request): View|RedirectResponse
    {
        if (! is_file(storage_path('installed'))) {
            return redirect()->route('installer.requirements');
        }

        return view('installer.steps.complete', [
            'adminEmail' => (string) $request->query('admin', ''),
        ]);
    }

    /**
     * Write the marker file that locks the installer permanently.
     */
    protected function writeInstallMarker(): void
    {
        $payload = json_encode([
            'installed_at' => now()->toIso8601String(),
            'app_version' => '1.0.0',
            'framework_version' => app()->version(),
        ], JSON_PRETTY_PRINT);

        if ($payload === false || file_put_contents(storage_path('installed'), $payload) === false) {
            throw new RuntimeException(__('installer/account.marker_not_writable'));
        }
    }
}
