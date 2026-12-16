<?php

namespace Mapbender\Component\Event;

use Mapbender\CoreBundle\Entity\Element;
use Symfony\Contracts\EventDispatcher\Event;

class FloatingElementMarkupEvent extends Event
{
    /**
     * Dispatched before a floating element's outer wrapper is rendered.
     * Listeners can extend its attributes via getAttributes() and setAttributes().
     */
    const EVTNAME_BEFORE_RENDER = 'mapbender.before_floating_element_markup';

    public function __construct(
        protected Element $element,
        protected array $attributes,
    ) {
    }

    public function getElement(): Element
    {
        return $this->element;
    }

    public function getAttributes(): array
    {
        return $this->attributes;
    }

    public function setAttributes(array $attributes): void
    {
        $this->attributes = $attributes;
    }
}
