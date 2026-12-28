<?php declare(strict_types = 1);

namespace Tests\Cases\Unit\DI;

use Contributte\Tester\Toolkit;
use Contributte\Tester\Utils\ContainerBuilder;
use Contributte\Tester\Utils\Neonkit;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ManagerRegistry;
use Mockery;
use Nette\DI\Compiler;
use Nette\DI\Definitions\Statement;
use Nette\DI\ServiceCreationException;
use Nettrine\Fixtures\DI\FixturesExtension;
use Nettrine\Fixtures\Exceptions\LogicalException;
use Nettrine\Fixtures\Loader\FixturesLoader;
use Tester\Assert;
use Tests\Fixtures\Autowired\AbstractLocaleFixture;
use Tests\Fixtures\Autowired\InjectMethodFixture;
use Tests\Fixtures\Autowired\OptionalArgumentFixture;
use Tests\Fixtures\ExtendedServiceFixture;
use Tests\Fixtures\Service\DependentFixture;
use Tests\Fixtures\Service\ServiceFixture;
use Tests\Toolkit\Tests;

require_once __DIR__ . '/../../bootstrap.php';

// Dependency registered as service after dependent fixture
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
					- Tests\Fixtures\Service\DependentFixture
					serviceFixture: Tests\Fixtures\Service\ServiceFixture
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);

	Assert::count(2, $loader->getFixtures());
	Assert::same($container->getService('serviceFixture'), $loader->getFixture(ServiceFixture::class));
});

// Fixtures registered as services and loaded from path
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
					serviceFixture: Tests\Fixtures\Service\ServiceFixture
					- Tests\Fixtures\Service\DependentFixture
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service']);

	Assert::count(2, $loader->getFixtures());
	Assert::same($container->getService('serviceFixture'), $loader->getFixture(ServiceFixture::class));
});

// Fixtures loaded from path are autowired
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service']);

	/** @var ServiceFixture $fixture */
	$fixture = $loader->getFixture(ServiceFixture::class);

	Assert::type(DependentFixture::class, $loader->getFixture(DependentFixture::class));
	Assert::same('UTC', $fixture->timezone->getName());
	Assert::same($container, $fixture->container);
});

// Subclass registered as service does not replace its parent
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
					extendedFixture: Tests\Fixtures\ExtendedServiceFixture
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service']);

	Assert::count(3, $loader->getFixtures());
	Assert::same(ServiceFixture::class, $loader->getFixture(ServiceFixture::class)::class);
	Assert::same($container->getService('extendedFixture'), $loader->getFixture(ExtendedServiceFixture::class));
});

// Not autowired fixture registered as service is used
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
					serviceFixture: {factory: Tests\Fixtures\Service\ServiceFixture, autowired: false}
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service']);

	Assert::count(2, $loader->getFixtures());
	Assert::same($container->getService('serviceFixture'), $loader->getFixture(ServiceFixture::class));
});

// Optional arguments, inject methods and abstract classes
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Autowired']);

	/** @var OptionalArgumentFixture $optionalFixture */
	$optionalFixture = $loader->getFixture(OptionalArgumentFixture::class);
	/** @var InjectMethodFixture $injectFixture */
	$injectFixture = $loader->getFixture(InjectMethodFixture::class);

	Assert::count(2, $loader->getFixtures());
	Assert::null($optionalFixture->timezone);
	Assert::same('cs_CZ', $optionalFixture->locale);
	Assert::same($container, $injectFixture->container);
});

// Optional dependency is autowired
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					timezone: DateTimeZone(UTC)
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Autowired/OptionalArgumentFixture.php']);

	/** @var OptionalArgumentFixture $fixture */
	$fixture = $loader->getFixture(OptionalArgumentFixture::class);

	Assert::same($container->getService('timezone'), $fixture->timezone);
});

// Dependencies are loaded before dependent fixture
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
			$compiler->addConfig(Neonkit::load('
				services:
					- DateTimeZone(UTC)
			'));
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);
	$loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service/DependentFixture.php']);

	Assert::same(
		[ServiceFixture::class, DependentFixture::class],
		array_map(fn (FixtureInterface $fixture): string => $fixture::class, array_values($loader->getFixtures()))
	);
});

// Fixtures which can not be created
Toolkit::test(function (): void {
	$container = ContainerBuilder::of()
		->withCompiler(function (Compiler $compiler): void {
			$compiler->getContainerBuilder()
				->addDefinition('managerRegistry')
				->setType(ManagerRegistry::class)
				->setFactory(new Statement(Mockery::class . '::mock', [ManagerRegistry::class]));

			$compiler->addExtension('fixtures', new FixturesExtension());
		})->build();

	/** @var FixturesLoader $loader */
	$loader = $container->getByType(FixturesLoader::class);

	$creator = new class ([], $container) extends FixturesLoader {

		public function create(string $class): FixtureInterface
		{
			return $this->createFixture($class);
		}

	};

	Assert::exception(
		fn () => $creator->create('App\Fixtures\MissingFixture'),
		LogicalException::class,
		'Fixture class "App\Fixtures\MissingFixture" does not exist'
	);
	Assert::exception(
		fn () => $creator->create(AbstractLocaleFixture::class),
		ServiceCreationException::class,
		'%a%AbstractLocaleFixture%a%'
	);
	Assert::exception(
		fn () => $loader->loadPaths([Tests::APP_PATH . '/Fixtures/Service/ServiceFixture.php']),
		ServiceCreationException::class,
		'Service of type DateTimeZone required by $timezone in %a%ServiceFixture::__construct() not found.%A?%'
	);
});
