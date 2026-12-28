<?php declare(strict_types = 1);

namespace Tests\Fixtures\Service;

use DateTimeZone;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Nette\DI\Attributes\Inject;
use Nette\DI\Container;

class ServiceFixture implements FixtureInterface
{

	#[Inject]
	public Container $container;

	public function __construct(public DateTimeZone $timezone)
	{
	}

	public function load(ObjectManager $manager): void
	{
		// Not needed
	}

}
