<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Package Service Providers
    |--------------------------------------------------------------------------
    |
    | Here you configure which service providers are loaded when the Sitekit
    | is registered. You’ll rarely need to do this, with the exception of
    | CmsServiceProvider which is almost always overriden for the app.
    |
    */
    'providers' => [
        'analytics'    => \FewFar\Sitekit\Analytics\AnalyticsServiceProvider::class,
        'cms'          => \FewFar\Sitekit\Cms\CmsServiceProvider::class,
        'forms'        => \FewFar\Sitekit\Forms\FormsServiceProvider::class,
        'imaging'      => \FewFar\Sitekit\Imaging\ImagingServiceProvider::class,
        'redirects'    => \FewFar\Sitekit\Redirects\RedirectServiceProvider::class,
        'social_share' => \FewFar\Sitekit\SocialShare\SocialShareServiceProvider::class,
        'statamic'     => \FewFar\Sitekit\Statamic\StatamicServiceProvider::class,
        'support'      => \FewFar\Sitekit\Support\SupportServiceProvider::class,
        'view_models'  => \FewFar\Sitekit\ViewModels\ViewModelsServiceProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Share image generation
    |--------------------------------------------------------------------------
    |
    | Here you configure how the headless Chrome instance us used to create
    | screenshots of the social share templates. It is possible to cache
    | the images as well as control the lock used in generating them.
    |
    */
    'social_share' => [

        'enabled' => env('SITEKIT_SOCIAL_SHARE_ENABLED', true),
        'chrome_path' => env('SITEKIT_SOCIAL_SHARE_CHROME_PATH', '/usr/bin/chromium'),
        'render_url' => env('SITEKIT_SOCIAL_SHARE_RENDER_URL', 'http://localhost:8000'),
        'window_size' => env('SITEKIT_SOCIAL_SHARE_WINDOW_SIZE', '1200x840'),

        'entry_mixins' => [
            \FewFar\Sitekit\Database\QueryMixins\WherePageIsPublished::class,
            \FewFar\Sitekit\Database\QueryMixins\WherePageIsVisible::class,
        ],

        'cache' => [
            'enabled' => env('SITEKIT_SOCIAL_SHARE_CACHE_ENABLED', true),
            'disk' => env('SITEKIT_SOCIAL_SHARE_CACHE_DISK', null),
        ],

        'lock' => [
            'name' => env('SITEKIT_SOCIAL_SHARE_LOCK_NAME', 'sitekit/social-share'),
            'expiry_seconds' => env('SITEKIT_SOCIAL_SHARE_LOCK_EXPIRE', 61),
            'block_seconds' => env('SITEKIT_SOCIAL_SHARE_LOCK_BLOCK', 10),
        ],

    ],

];
