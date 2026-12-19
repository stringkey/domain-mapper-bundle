<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure();

    // Paths are relative to this folder (src/Resources/config).
    $services->load('Stringkey\\MapperBundle\\', '../../')
        ->exclude([
            '../../{DependencyInjection,Entity,Exception,Resources}',
            '../../StringkeyMapperBundle.php',
        ]);
};
