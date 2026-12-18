<?php

namespace DreamFactory\Core\Email\Tests;

use DreamFactory\Core\Email\Models\LocalEmailConfig;
use DreamFactory\Core\Email\Services\Local;
use DreamFactory\Core\Exceptions\ServiceUnavailableException;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;

/**
 * The mail command of a local email service while DF_SCRIPTING_DISABLE turns off all scripting.
 */
class LocalCommandSettingTest extends TestCase
{
    /** @var Container|null */
    protected $previous;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previous = Container::getInstance();
        $app = new Container();
        Container::setInstance($app);
        $app->instance('config', new Repository(['df' => ['scripting' => ['disable' => null]]]));
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->previous);

        parent::tearDown();
    }

    protected function validate($command)
    {
        $model = new LocalEmailConfig();
        $model->setAttribute('command', $command);

        return $model->validate($model->getAttributes());
    }

    protected function setTransport(array $config)
    {
        $service = (new \ReflectionClass(Local::class))->newInstanceWithoutConstructor();
        $method = new \ReflectionMethod(Local::class, 'setTransport');
        $method->invoke($service, $config);
    }

    public function testCommandIsAvailableUnlessAllScriptingIsDisabled()
    {
        foreach ([null, '', 'php', 'nodejs, python'] as $setting) {
            config(['df.scripting.disable' => $setting]);
            $this->assertTrue($this->validate('/usr/sbin/sendmail -t -i'));
            Local::checkCommandAvailable('sendmail -bs');
        }
    }

    public function testCommandIsRefusedOnSaveAndRunWhenAllScriptingIsDisabled()
    {
        config(['df.scripting.disable' => 'all']);

        $this->assertTrue($this->validate(null));
        $this->assertTrue($this->validate(''));
        $this->assertTrue($this->validate('  '));

        try {
            $this->validate('/usr/sbin/sendmail -t -i');
            $this->fail('refused on save');
        } catch (ServiceUnavailableException $ex) {
            $this->assertSame(
                'A mail command in the service configuration is not available while all scripting is disabled for ' .
                'this instance. Leave the command empty to use the default mail command of this instance.',
                $ex->getMessage()
            );
        }

        $this->expectException(ServiceUnavailableException::class);
        $this->setTransport(['command' => 'sendmail -bs']);
    }
}
