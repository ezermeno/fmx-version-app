<?php

namespace Ezermeno\FmxVersionApp;

use Illuminate\Support\ServiceProvider;

class FmxVersionAppServiceProvider extends ServiceProvider
{
	public function register()
	{
		$this->mergeConfigFrom(__DIR__.'/../config/fmx-version-app.php', 'fmx-version-app');

		$this->app->singleton(FmxVersionApp::class, function () {
			return new FmxVersionApp(
				config('fmx-version-app.version'),
				config('fmx-version-app.build_at'),
			);
		});
		
	}

	public function boot()
	{
		$this->publishes([
			__DIR__.'/../config/fmx-version-app.php' => config_path('fmx-version-app.php'),
		], 'config');

		if ($this->app->runningInConsole()) {
			$this->commands([
				Console\ShowFmxVersionApp::class,					
				Console\UpdateFmxVersionApp::class,

			]);
		}
	}
}
