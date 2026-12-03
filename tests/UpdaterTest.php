<?php

namespace Devmount\KirbyUpdater;

use Kirby\Exception\Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use ReflectionMethod;

#[CoversClass(Updater::class)]
class UpdaterTest extends TestCase
{
	// Shaped like getkirby.com/security.json and releases.json, releases intentionally unsorted
	protected const SECURITY = ['versions' => ['6.*' => ['latest' => '6.1.0'], '5.*' => ['latest' => '5.6.4']]];
	protected const RELEASES = ['versions' => ['6.0.2', '6.1.0', '6.0.10', '5.6.4', '6.0.9']];

	/**
	 * Updater for the given installed version with all fixture data available
	 */
	protected function updaterFor(string $version, array $options = []): TestUpdater
	{
		$this->setVersion($version);
		$this->app($options);

		$updater           = $this->updater();
		$updater->fixtures = [
			Updater::DATA_URL     => static::SECURITY,
			Updater::RELEASES_URL => static::RELEASES,
		];

		return $updater;
	}

	/**
	 * Calls a protected method of the updater
	 */
	protected function call(Updater $updater, string $method, mixed ...$args): mixed
	{
		return (new ReflectionMethod($updater, $method))->invoke($updater, ...$args);
	}

	public function testTargetVersionIsLatestOfMajor(): void
	{
		$this->assertSame('6.1.0', $this->updaterFor('6.0.1')->targetVersion());
	}

	public function testTargetVersionIsLatestPatchWithoutMinorUpdates(): void
	{
		$this->assertSame('6.0.10', $this->updaterFor('6.0.1', ['allowMinor' => false])->targetVersion());
	}

	public function testTargetVersionIsNullIfUpToDate(): void
	{
		$this->assertNull($this->updaterFor('6.1.0')->targetVersion());
		$this->assertNull($this->updaterFor('6.2.0')->targetVersion());
		$this->assertNull($this->updaterFor('6.0.10', ['allowMinor' => false])->targetVersion());
	}

	public function testTargetVersionIsNullWithoutDataForMajor(): void
	{
		$this->assertNull($this->updaterFor('7.0.0')->targetVersion());
	}

	public function testTargetVersionFailsWithoutData(): void
	{
		$updater           = $this->updaterFor('6.0.1');
		$updater->fixtures = [];

		$this->expectException(Exception::class);
		$this->expectExceptionMessage('Could not load the update data from getkirby.com');

		$updater->targetVersion();
	}

	public function testLatestPatch(): void
	{
		$updater = $this->updaterFor('6.0.1');

		// Compared as versions, not strings, so 6.0.10 wins over 6.0.9
		$this->assertSame('6.0.10', $this->call($updater, 'latestPatch', '6.0.1'));
		$this->assertSame('6.1.0', $this->call($updater, 'latestPatch', '6.1.0'));
		$this->assertSame('5.6.4', $this->call($updater, 'latestPatch', '5.6.0'));
		$this->assertNull($this->call($updater, 'latestPatch', '6.2.0'));
	}

	public function testLatestPatchFailsWithoutReleases(): void
	{
		$updater           = $this->updaterFor('6.0.1', ['allowMinor' => false]);
		$updater->fixtures = [Updater::DATA_URL => static::SECURITY];

		$this->expectException(Exception::class);
		$this->expectExceptionMessage('Could not load the release list from getkirby.com');

		$updater->targetVersion();
	}

	public function testNoBlockers(): void
	{
		$this->assertSame([], $this->updater()->blockers());
	}

	public function testBlockerForComposerInstall(): void
	{
		$updater           = $this->updater();
		$updater->composer = true;

		$this->assertStringContainsString('managed by Composer', $updater->blockers()[0]);
	}

	public function testBlockerForSymlink(): void
	{
		rename($this->tmp . '/kirby', $this->tmp . '/shared-kirby');
		symlink($this->tmp . '/shared-kirby', $this->tmp . '/kirby');

		$this->assertStringContainsString('is a symlink', $this->updater()->blockers()[0]);
	}

	public function testBlockerForGitRepository(): void
	{
		mkdir($this->tmp . '/kirby/.git');

		$this->assertStringContainsString('git repository', $this->updater()->blockers()[0]);
	}

	public function testBlockerForGitSubmodule(): void
	{
		// Submodules have a .git file pointing to the parent repository
		file_put_contents($this->tmp . '/kirby/.git', 'gitdir: ../.git/modules/kirby');

		$this->assertStringContainsString('git repository', $this->updater()->blockers()[0]);
	}

	public function testBlockerForMissingWriteAccess(): void
	{
		if (function_exists('posix_getuid') === true && posix_getuid() === 0) {
			$this->markTestSkipped('Root can write to read-only folders');
		}

		chmod($this->tmp . '/kirby', 0555);

		$this->assertStringContainsString('not writable', $this->updater()->blockers()[0]);
	}

	public function testBackups(): void
	{
		$this->setVersion('6.0.1');
		$this->app();

		$this->createBackup('backup-20261130120000-5.6.4', '5.6.4');
		$this->createBackup('backup-20261201120000-6.0.0', '6.0.0');
		$this->createBackup('backup-20261202120000-6.0.1', '6.0.1');
		// Without composer.json, so its version can't be detected
		$this->createBackup('backup-20261203120000-6.1.0');
		// Not created by the updater
		$this->createBackup('backup-foo', '6.0.0');
		$this->createBackup('backup-123-6.0.0', '6.0.0');
		touch($this->tmp . '/site/kirby-updater/backup-20261204120000-6.0.2');

		$this->assertSame([
			['name' => 'backup-20261203120000-6.1.0', 'version' => null, 'restorable' => false],
			['name' => 'backup-20261202120000-6.0.1', 'version' => '6.0.1', 'restorable' => true],
			['name' => 'backup-20261201120000-6.0.0', 'version' => '6.0.0', 'restorable' => true],
			['name' => 'backup-20261130120000-5.6.4', 'version' => '5.6.4', 'restorable' => false],
		], $this->updater()->backups());
	}

	public function testBackupsWithoutUpdaterFolder(): void
	{
		$this->assertSame([], $this->updater()->backups());
	}

	public function testDelete(): void
	{
		$this->createBackup('backup-20261202120000-6.0.1', '6.0.1');
		$updater = $this->updater();

		$this->assertSame(
			['backup' => 'backup-20261202120000-6.0.1', 'version' => '6.0.1'],
			$updater->delete('backup-20261202120000-6.0.1')
		);
		$this->assertDirectoryDoesNotExist($this->tmp . '/site/kirby-updater/backup-20261202120000-6.0.1');
		$this->assertTrue($updater->prepared);
	}

	public function testDeleteFailsForUnknownBackup(): void
	{
		$this->expectException(Exception::class);
		$this->expectExceptionMessage('There is no backup backup-20261202120000-6.0.1');

		$this->updater()->delete('backup-20261202120000-6.0.1');
	}

	public function testMajorAndMinor(): void
	{
		$updater = $this->updater();

		$this->assertSame('6', $this->call($updater, 'major', '6.0.1'));
		$this->assertSame('6.0', $this->call($updater, 'minor', '6.0.1'));
		$this->assertSame('3', $this->call($updater, 'major', '3.10.1.2'));
		$this->assertSame('3.10', $this->call($updater, 'minor', '3.10.1.2'));
	}
}
