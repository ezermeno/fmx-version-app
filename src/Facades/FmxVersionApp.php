<?php

namespace Ezermeno\FmxVersionApp\Facades;

use Illuminate\Support\Facades\Facade;

class FmxVersionApp extends Facade
{
	protected static function getFacadeAccessor()
	{
		return \Ezermeno\FmxVersionApp\FmxVersionApp::class;
	}
}
