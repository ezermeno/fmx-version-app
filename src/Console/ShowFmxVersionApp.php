<?php

namespace Ezermeno\FmxVersionApp\Console;

use Illuminate\Console\Command;
use Ezermeno\FmxVersionApp\FmxVersionApp;

class ShowFmxVersionApp extends Command
{
	protected $signature = 'fmxvapp:version';
	protected $description = 'Show application version';

	public function handle(FmxVersionApp $version)
	{
		$this->info('Version: '.$version->version());

		if ($version->buildAt()) {
			$this->line('Build at: '.$version->buildAt());
		}
	}
}
