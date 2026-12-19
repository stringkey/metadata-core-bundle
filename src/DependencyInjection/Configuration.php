<?php declare(strict_types=1);

namespace Stringkey\MetadataCoreBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('stringkey_metadata_core');

        $treeBuilder->getRootNode()
            ->children()
                ->arrayNode('help')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('route')
                            ->info('Route of the REST endpoint that shows a help text by id; when the app has no such route, the help\'s own uri is used')
                            ->defaultValue('help_rest_get_help')
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
