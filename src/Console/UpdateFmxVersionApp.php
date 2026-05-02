<?php

namespace Ezermeno\FmxVersionApp\Console;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class UpdateFmxVersionApp extends Command
{
	protected $signature = 'fmxvapp:update
							{--file=config : config|version}'
	;

	protected $description = 'Update application version file with current git commit';

	public function handle(): int
	{
		if (! $this->gitAvailable()) {
			$this->error('Git is not available.');
			return self::FAILURE;
		}

		$commit = trim($this->git(['git', 'rev-parse', '--short', 'HEAD']));

		if (! $commit) {
			$this->error('Unable to resolve git commit.');
			return self::FAILURE;
		}

		return $this->option('file') === 'version'
			? $this->writeVersionFile($commit)
			: $this->writeConfigFile($commit);
	}

	protected function git(array $cmd): string
	{
		$process = new Process($cmd, base_path());
		$process->run();
		return $process->isSuccessful() ? $process->getOutput() : '';
	}

	protected function gitAvailable(): bool
	{
		$process = new Process(['git', '--version']);
		$process->run();
		return $process->isSuccessful();
	}

	protected function writeConfigFile(string $commit): int
	{
		$path = config_path('fmx-version-app.php');

		$content = <<<PHP
<?php

return [
	'version' => '{$commit}',
	'build_at' => date('c'),
];
PHP;

		file_put_contents($path, $content);
		$this->info("Updated config/fmx-version-app.php with commit {$commit}");
		return self::SUCCESS;
	}

	protected function writeVersionFile(string $commit): int
	{
		file_put_contents(base_path('VERSION'), $commit);
		$this->info("Updated VERSION with commit {$commit}");
		return self::SUCCESS;
	}
}
