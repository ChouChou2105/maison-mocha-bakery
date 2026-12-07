<?php

namespace App\Providers;

use App\View\NamedBladeCompiler;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\DynamicComponent;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Các request validator hiện có được dùng chung với backend cũ.
        $loader = require base_path('vendor/autoload.php');
        $loader->addPsr4('Admin\\Requests\\', base_path('backend/admin/Requests'));

        $this->app->singleton('blade.compiler', function ($app) {
            $config = $app['config'];
            $compiler = new NamedBladeCompiler(
                $app['files'],
                $config['view.compiled'],
                $config->get('view.relative_hash', false) ? $app->basePath() : '',
                $config->get('view.cache', true),
                $config->get('view.compiled_extension', 'php'),
            );
            $compiler->component('dynamic-component', DynamicComponent::class);

            return $compiler;
        });
    }

    public function boot(): void
    {
    }
}
