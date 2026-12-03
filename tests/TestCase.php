<?php

namespace Devmount\KirbyUpdater;

use Kirby\Cms\App;
use Kirby\Filesystem\Dir;
use PHPUnit\Framework\TestCase as BaseTestCase;
use ReflectionProperty;

/**
 * Sets up a Kirby site in a temp folder with a separate kirby/
 * folder, so the updater never touches the Kirby used by the tests
 */
class TestCase extends BaseTestCase
{
	protected App $app;
	protected string $tmp;

	protected function setUp(): void
	{
		$this->tmp = sys_get_temp_dir() . '/kirby-updater-tests-' . uniqid();

		Dir::make($this->tmp . '/kirby');
		Dir::make($this->tmp . '/site');

		$this->app = $this->app();
	}

	protected function tearDown(): void
	{
		// Restore write access, in case a test removed it
		@chmod($this->tmp . '/kirby', 0755);
		Dir::remove($this->tmp);

		$this->setVersion(null);
		App::destroy();
	}

	/**
	 * Creates a fresh app with the given plugin options
	 */
	protected function app(array $options = []): App
	{
		return $this->app = new App([
			'roots' => [
				'index' => $this->tmp,
				'kirby' => $this->tmp . '/kirby',
				'site'  => $this->tmp . '/site',
			],
			'options' => [
				'devmount.kirby-updater' => $options,
			],
		]);
	}

	/**
	 * Fakes the installed Kirby version, `null` resets it
	 */
	protected function setVersion(string|null $version): void
	{
		(new ReflectionProperty(App::class, 'version'))->setValue(null, $version);
	}

	/**
	 * Creates a backup folder in the updater folder, optionally with a Kirby version
	 */
	protected function createBackup(string $name, string|null $version = null): void
	{
		$dir = $this->tmp . '/site/kirby-updater/' . $name;
		Dir::make($dir);

		if ($version !== null) {
			file_put_contents($dir . '/composer.json', json_encode(['version' => $version]));
		}
	}

	protected function updater(): TestUpdater
	{
		return new TestUpdater($this->app);
	}
}

/**
 * Updater with fixture data instead of remote requests, a switchable
 * Composer install check and request preparation without side effects
 */
class TestUpdater extends Updater
{
	public array $fixtures = [];
	public bool $composer  = false;
	public bool $prepared  = false;

	protected function json(string $url): array|null
	{
		return $this->fixtures[$url] ?? null;
	}

	protected function prepareRequest(): void
	{
		$this->prepared = true;
	}

	protected function isComposerInstall(): bool
	{
		return $this->composer;
	}
}
