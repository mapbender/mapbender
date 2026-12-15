<?php

namespace Mapbender\Component\Event;

use Mapbender\CoreBundle\Entity\Application;
use Mapbender\CoreBundle\Entity\ReusableSourceInstanceAssignment;
use Mapbender\CoreBundle\Entity\SourceInstance;

class SourceInstanceConfigEvent extends ApplicationConfigEvent
{
    /**
     * Dispatched after each source assignment's frontend configuration is generated.
     * Listeners can extend the configuration via getConfiguration() and setConfiguration().
     */
    const EVTNAME_AFTER_CONFIG = 'mapbender.after_source_instance_config';

    public function __construct(
        Application $application,
        protected SourceInstance|ReusableSourceInstanceAssignment $assignment,
        array $configuration,
    ) {
        parent::__construct($application, $configuration);
    }

    public function getAssignment(): SourceInstance|ReusableSourceInstanceAssignment
    {
        return $this->assignment;
    }
}
