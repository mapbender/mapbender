# Extending the Layertree menu

Bundles can add menu items to the Layertree by registering a service that implements
`Mapbender\Component\LayerTreeMenuItemProvider` and is tagged with
`mapbender.layertree.menu_item_provider`.

The provider supplies the menu choices and the assets used to render and initialize
them:

```php
<?php

namespace Acme\ExampleBundle\Component;

use Mapbender\Component\LayerTreeMenuItemProvider;

class ExampleMenuItemProvider implements LayerTreeMenuItemProvider
{
    public function getMenuItems(): array
    {
        return [
            'acme.example.layertree.menu.example' => 'example',
        ];
    }

    public function getTwigTemplate(): ?string
    {
        return '@AcmeExample/Element/layertree-menu-example.html.twig';
    }

    public function getJavascriptAsset(): ?string
    {
        return '@AcmeExampleBundle/Resources/public/js/layertree-menu-example.js';
    }

    public function getScssAssets(): array
    {
        return [
            '@AcmeExampleBundle/Resources/public/sass/layertree-menu-example.scss',
        ];
    }
}
```

Register the service and tag it in your bundle's service configuration. For example,
in XML:

```xml
<service id="acme.example.layertree_menu_item_provider"
         class="Acme\ExampleBundle\Component\ExampleMenuItemProvider">
    <tag name="mapbender.layertree.menu_item_provider" />
</service>
```

`getMenuItems()` returns a label (usually a translation key) mapped to the menu action
code. The action code is the value stored in the Layertree's `menu` configuration.
Built-in choices take precedence if a provider uses a duplicate label.

## Making an action available to layers

The action must be enabled in the Layertree configuration and supported by the
layer. To add an action to the default options for all source layers, extend
`Mapbender.SourceLayer.defaultMenuOptions` in JavaScript before the Layertree is
initialized:

```javascript
Mapbender.SourceLayer.defaultMenuOptions.push('example');
```

This affects layers whose `getSupportedMenuOptions()` uses the defaults, including
subclasses that call `super.getSupportedMenuOptions()`.

For source-specific or conditional availability, do not add the action globally.
Instead, override `getSupportedMenuOptions()` in the corresponding source's
`SourceLayer` subclass. For example, a source that supplies an `allowExample` layer
option could use:

```javascript
getSupportedMenuOptions() {
    const options = super.getSupportedMenuOptions();
    if (this.options.allowExample) {
        options.push('example');
    }
    return options;
}
```

## Rendering and initializing menu items

The Twig template is included inside the layer menu. Check `configuration.menu` to
render only enabled options and add `data-menu-action` with the action code so the
Layertree can filter the menu item for each layer:

```twig
{% if 'example' in configuration.menu %}
    <button type="button" data-menu-action="example">
        {{ 'acme.example.layertree.menu.example'|trans }}
    </button>
{% endif %}
```

The optional JavaScript asset should listen for
`mb.layertree.menuaction.init` on `document` and return unless the event's `action`
matches one of the provider's menu action codes. The event payload contains `$menu`,
`action`, `$actionElement`, `$layerNode`, and `layer`:

```javascript
$(document).on('mb.layertree.menuaction.init', function (event, data) {
    if (data.action !== 'example') {
        return;
    }

    data.$actionElement.on('click', function () {
        // Handle the menu action for data.layer.
    });
});
```

Return `null` from `getTwigTemplate()` or `getJavascriptAsset()` when the provider
does not need that asset. Return an empty array from `getScssAssets()` when no SCSS
assets are required. The SCSS references are added to the Layertree's CSS assets.
