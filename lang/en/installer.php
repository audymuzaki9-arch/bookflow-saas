<?php

/*
|--------------------------------------------------------------------------
| Installer Language Lines
|--------------------------------------------------------------------------
| Copy shown by the web installer wizard. Keep buyer-facing, plain English.
*/

return [
    'title' => 'Web Installer',
    'brand' => 'BookFlow SaaS',
    'welcome' => 'Welcome to the installation wizard. Follow the steps below to get your application running in minutes.',
    'step' => 'Step :current of :total',
    'steps' => [
        'requirements' => 'Server Requirements',
        'environment' => 'Environment & Database',
        'account' => 'Administrator Account',
        'complete' => 'Finish',
    ],

    'requirements' => [
        'heading' => 'Server Requirements',
        'description' => 'We checked your server against the requirements below. Everything green means you are ready to continue.',
        'php_section' => 'PHP Version & Extensions',
        'permissions_section' => 'File Permissions',
        'php_version_label' => 'PHP Version',
        'current' => 'Current: :value',
        'path' => 'Path: :value',
        'passed' => 'All requirements passed! You can continue to the next step.',
        'failed' => 'Some requirements are not met. Please ask your hosting provider to enable the missing items, then refresh this page.',
        'storage_directory' => 'Storage directory',
        'framework_cache' => 'Framework cache directory',
        'framework_sessions' => 'Framework sessions directory',
        'framework_views' => 'Compiled views directory',
        'application_logs' => 'Application logs directory',
        'bootstrap_cache' => 'Bootstrap cache directory',
        'environment_file' => '.env file (writable)',
        'refresh' => 'Re-check requirements',
        'next' => 'Continue to Environment Setup',
    ],

    'environment' => [
        'heading' => 'Environment & Database',
        'description' => 'Enter your application details and MySQL database credentials. We test the connection before saving anything.',
        'application_section' => 'Application',
        'database_section' => 'MySQL Database',
        'app_name' => 'Application Name',
        'app_name_hint' => 'Shown across the platform, e.g. "BookFlow SaaS".',
        'app_url' => 'Application URL',
        'app_url_hint' => 'The full URL visitors use to reach the app, e.g. https://yourdomain.com.',
        'db_host' => 'Database Host',
        'db_port' => 'Database Port',
        'db_database' => 'Database Name',
        'db_database_hint' => 'The database is created automatically if it does not exist yet.',
        'db_username' => 'Database Username',
        'db_password' => 'Database Password',
        'db_password_hint' => 'Leave empty when the database user has no password.',
        'database_name_rule' => 'The database name may only contain letters, numbers and underscores.',
        'connection_failed' => 'We could not connect to the database: :reason',
        'database_creation_failed' => 'The database could not be created automatically: :reason',
        'env_not_writable' => 'The .env file is not writable. Please set its permissions to 775 (or 644) and try again.',
        'submit' => 'Test Connection & Save',
        'previous' => 'Back to Requirements',
    ],

    'account' => [
        'heading' => 'Administrator Account',
        'description' => 'The database was configured successfully. Now create the first Super Admin account that manages the platform.',
        'name' => 'Full Name',
        'email' => 'Email Address',
        'email_hint' => 'You will use this email to sign in to the admin panel.',
        'password' => 'Password',
        'password_confirmation' => 'Confirm Password',
        'installing_note' => 'On submit we run the database migrations, seed initial data and create your account. This may take a few seconds.',
        'installation_failed' => 'The installation could not be completed: :reason',
        'marker_not_writable' => 'The storage directory is not writable, so the installer could not lock itself.',
        'submit' => 'Install BookFlow SaaS',
        'previous' => 'Back to Environment',
    ],

    'complete' => [
        'heading' => 'Installation Complete!',
        'description' => 'Congratulations, your copy of BookFlow SaaS is installed and ready to use.',
        'details' => 'The installer is now locked. For security, never delete the storage/installed marker file on a production server.',
        'admin_hint' => 'Sign in with the Super Admin email :email when the admin panel is ready.',
        'visit_site' => 'Visit Homepage',
        'admin_login' => 'Go to Admin Panel',
        'docs_hint' => 'Read the bundled documentation for cron job setup and payment gateway configuration.',
    ],

    'footer' => 'BookFlow SaaS — Appointment & Booking Platform',
    'not_installed_redirect' => 'The application is already installed.',
];
