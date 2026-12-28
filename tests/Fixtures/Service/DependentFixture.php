<?php declare(strict_types = 1);

namespace Tests\Fixtures\Service;

use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;

class DependentFixture implements FixtureInterface, DependentFixtureInterface
{

	/**
	 * @return array<class-string<FixtureInterface>>
	 */
	public function getDependencies(): array
	{
		return [ServiceFixture::class];
	}

	public function load(ObjectManager $manager): void
	{
		// Not needed
	}

}
