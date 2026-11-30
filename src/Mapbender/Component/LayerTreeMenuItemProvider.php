<?php


namespace Mapbender\Component;


interface LayerTreeMenuItemProvider
{
    /**
     * Returns menu item codes mapped by label or translation key.
     * Register providers with the mapbender.layertree.menu_item_provider tag.
     * Existing labels take precedence over duplicate provider labels.
     *
     * @return array<string, string>
     */
    public function getMenuItems(): array;

    /**
     * Returns the Twig template rendering this provider's menu items.
     * Use configuration.menu to check enabled items and data-menu-action
     * to identify their menu item codes.
     */
    public function getTwigTemplate(): ?string;

    /**
     * Returns the JavaScript asset reference (e.g. '@MyBundle/Resources/public/js/menu.js')
     * initialising this provider's menu items, or null if none is required.
     * The script should listen to the 'mb.layertree.menuaction.init' event on document
     * and only handle events whose 'action' payload matches one of its menu item codes.
     * Payload: {$menu, action, $actionElement, $layerNode, layer}
     */
    public function getJavascriptAsset(): ?string;

    /**
     * Returns SCSS asset references, or an empty array if none are required.
     *
     * @return string[]
     */
    public function getCssAssets(): array;
}
