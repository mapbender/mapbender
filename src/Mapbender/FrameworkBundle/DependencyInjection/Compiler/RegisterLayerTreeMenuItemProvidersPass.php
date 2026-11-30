<?php


namespace Mapbender\FrameworkBundle\DependencyInjection\Compiler;


use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PriorityTaggedServiceTrait;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class RegisterLayerTreeMenuItemProvidersPass implements CompilerPassInterface
{
    use PriorityTaggedServiceTrait;

    public function __construct(protected string $typeId)
    {
    }

    public function process(ContainerBuilder $container): void
    {
        $providers = $this->findAndSortTaggedServices('mapbender.layertree.menu_item_provider', $container);
        $container->getDefinition($this->typeId)->replaceArgument(0, $providers);
    }
}
