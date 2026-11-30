<?php


namespace Mapbender\CoreBundle\Element\Type;


use Mapbender\Component\LayerTreeMenuItemProvider;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LayerTreeMenuType extends AbstractType
{
    /**
     * @param LayerTreeMenuItemProvider[] $menuItemProviders
     */
    public function __construct(protected array $menuItemProviders = [])
    {
    }

    /**
     * @inheritdoc
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $choices = $this->getChoices();
        $resolver->setDefaults([
            'choices' => $choices,
            'multiple' => true,
            'attr' => [
                'size' => count($choices),
            ],
        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    /**
     * @return string[]
     */
    public function getChoices(): array
    {
        $choices = [
            'mb.core.layertree.admin.layerremove' => 'layerremove',
            'mb.core.layertree.admin.opacity' => 'opacity',
            'mb.core.layertree.admin.zoomtolayer' => 'zoomtolayer',
            'mb.core.layertree.admin.metadata' => 'metadata',
            'mb.core.layertree.admin.dimension' => 'dimension',
            'mb.core.layertree.admin.select_style' => 'select_style',
        ];
        foreach ($this->menuItemProviders as $provider) {
            $choices += $provider->getMenuItems();
        }
        return $choices;
    }
}
