<?php

namespace Mapbender\Component\Event;

use Mapbender\CoreBundle\Entity\Element;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\EventDispatcher\Event;

class ElementConfigurationFormEvent extends Event
{
    const EVTNAME_AFTER_BUILD = 'mapbender.after_element_configuration_form';

    public function __construct(
        protected Element $element,
        protected FormBuilderInterface $form,
    ) {
    }

    public function getElement(): Element
    {
        return $this->element;
    }

    public function getForm(): FormBuilderInterface
    {
        return $this->form;
    }
}
