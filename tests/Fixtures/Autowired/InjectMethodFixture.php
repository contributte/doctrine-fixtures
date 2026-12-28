<?php declare(strict_types = 1);

namespace Tests\Fixtures\Autowired;

use Nette\DI\Container;

class InjectMethodFixture extends AbstractLocaleFixture
{

	public ?Container $container = null;

	public function injectContainer(Container $container): void
	{
		$this->container = $container;
	}

}
