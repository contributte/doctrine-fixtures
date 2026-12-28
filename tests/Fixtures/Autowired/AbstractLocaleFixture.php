<?php declare(strict_types = 1);

namespace Tests\Fixtures\Autowired;

use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;

abstract class AbstractLocaleFixture implements FixtureInterface
{

	public function load(ObjectManager $manager): void
	{
		// Not needed
	}

}
