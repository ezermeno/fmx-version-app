<?php

namespace Ezermeno\FmxVersionApp;

class FmxVersionApp
{
	public function __construct(
		protected string $version,
		protected ?string $buildAt = null
	) {}

	public function version(): string
	{
		return $this->version;
	}

	public function buildAt(): ?string
	{
		return $this->buildAt;
	}

	public function toArray(): array
	{
		return [
			'version' => $this->version,
			'build_at' => $this->buildAt,
		];
	}
}
