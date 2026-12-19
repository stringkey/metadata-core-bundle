<?php

use Stringkey\MetadataCoreBundle\Listener\MetadataTablePrefixListener;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure();

    // Paths are relative to this folder (src/Resources/config). Events are value objects, not services.
    $services->load('Stringkey\\MetadataCoreBundle\\', '../../')
        ->exclude([
            '../../{DependencyInjection,Docs,Entity,Event,Exception,Resources,Types}',
            '../../StringkeyMetadataCoreBundle.php',
        ]);

    // Handle prefix for table names
    $services->set(MetadataTablePrefixListener::class)
        ->arg('$prefix', '%env(METADATA_TABLE_PREFIX)%')
        ->tag('doctrine.event_listener', [
            'event' => 'loadClassMetadata',
            'priority' => 500,
            'connection' => 'default',
        ]);
};
