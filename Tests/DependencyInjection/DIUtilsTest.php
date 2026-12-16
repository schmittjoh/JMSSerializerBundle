<?php

declare(strict_types=1);

namespace JMS\SerializerBundle\Tests\DependencyInjection;

use DateTimeImmutable;
use JMS\SerializerBundle\DependencyInjection\DIUtils;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class DIUtilsTest extends TestCase
{
    public function testCloneDefinitionsPreservesMethodCallsReturningClones(): void
    {
        $container = new ContainerBuilder();
        $container->register('jms_serializer.date', DateTimeImmutable::class)
            ->setArguments(['2025-01-01'])
            ->addMethodCall('modify', ['+1 day'], true);

        DIUtils::cloneDefinitions($container, ['default', 'api']);

        self::assertSame('2025-01-02', $container->get('jms_serializer.date')->format('Y-m-d'));
        self::assertSame('2025-01-02', $container->get('jms_serializer.instance.api.date')->format('Y-m-d'));
    }
}
