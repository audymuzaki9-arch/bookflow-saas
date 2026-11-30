<?php

namespace App\Http\Requests\Installer;

use App\Services\Installer\RequirementsChecker;
use Illuminate\Foundation\Http\FormRequest;

class SaveEnvironmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // The application must not be installed yet; the middleware
        // already blocks installed apps, this is a defense in depth.
        return ! is_file(storage_path('installed'))
            && app(RequirementsChecker::class)->allPassed();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'app_name' => ['required', 'string', 'max:255'],
            'app_url' => ['required', 'url', 'max:255'],
            'db_host' => ['required', 'string', 'max:255'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_]+$/'],
            'db_username' => ['required', 'string', 'max:64'],
            'db_password' => ['nullable', 'string', 'max:64'],
        ];
    }

    /**
     * Custom messages for the most technical fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'db_database.regex' => __('installer/environment.database_name_rule'),
        ];
    }

    /**
     * Normalized database configuration array for the connection tester.
     *
     * @return array{host: string, port: int, database: string, username: string, password: ?string}
     */
    public function databaseConfig(): array
    {
        return [
            'host' => (string) $this->validated('db_host'),
            'port' => (int) $this->validated('db_port'),
            'database' => (string) $this->validated('db_database'),
            'username' => (string) $this->validated('db_username'),
            'password' => $this->validated('db_password') !== null ? (string) $this->validated('db_password') : null,
        ];
    }
}
