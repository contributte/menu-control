<?php declare(strict_types = 1);

namespace Contributte\MenuControl\Config;

final class TemplatePaths
{

	public function __construct(
		public string $menu = __DIR__ . '/../UI/templates/menu.latte',
		public string $breadcrumbs = __DIR__ . '/../UI/templates/breadcrumbs.latte',
		public string $sitemap = __DIR__ . '/../UI/templates/sitemap.latte',
	)
	{
	}

}
