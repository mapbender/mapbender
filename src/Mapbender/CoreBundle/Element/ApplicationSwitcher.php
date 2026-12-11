<?php

namespace Mapbender\CoreBundle\Element;

use Mapbender\CoreBundle\Element\Type\ApplicationSwitcherAdminType;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Mapbender\Component\Element\AbstractElementService;
use Mapbender\Component\Element\TemplateView;
use Mapbender\CoreBundle\Component\ElementBase\ConfigMigrationInterface;
use Mapbender\CoreBundle\Entity\Element;
use Mapbender\CoreBundle\Component\Application\DbAndYamlApplicationResolver;

class ApplicationSwitcher extends AbstractElementService implements ConfigMigrationInterface
{
    public function __construct(protected DbAndYamlApplicationResolver $applicationResolver,
                                protected AuthorizationCheckerInterface $authChecker,
                                protected UrlGeneratorInterface $router,
                                protected string $rootDir)
    {

    }

    public static function getClassTitle(): string
    {
        return 'mb.core.applicationSwitcher.class.title';
    }

    public static function getClassDescription(): string
    {
        return 'mb.core.applicationSwitcher.class.description';
    }

    public static function getDefaultConfiguration(): array
    {
        return [
            'open_in_new_tab' => false,
            'applications' => [],
            'element_icon' => self::getDefaultIcon(),
        ];
    }
    public static function getDefaultIcon(): string
    {
        return 'iconImages';
    }

    public static function getType(): string
    {
        return ApplicationSwitcherAdminType::class;
    }

    public static function getFormTemplate(): string
    {
        return '@MapbenderCore/ElementAdmin/applicationswitcher.html.twig';
    }

    public function getWidgetName(Element $element): string
    {
        return 'MbApplicationSwitcher';
    }

    public function getRequiredAssets(Element $element): array
    {
        return [
            'js' => [
                '@MapbenderCoreBundle/Resources/public/elements/MbApplicationSwitcher.js',
            ],
            'css' => [
                '@MapbenderCoreBundle/Resources/public/sass/element/mbApplicationSwitcher.scss',
            ],
        ];
    }

    public function getView(Element $element): TemplateView
    {
        $view = new TemplateView('@MapbenderCore/Element/application_switcher.html.twig');
        $view->attributes['class'] = 'mb-element-applicationswitcher';
        $view->attributes['data-title'] = $element->getTitle();
        $view->attributes['title'] = $element->getTitle();
        $view->variables['config'] = $this->getClientConfiguration($element);
        $view->variables['region'] = $element->getRegion();
        return $view;
    }

    public function getClientConfiguration(Element $element)
    {
        $config = $element->getConfiguration() ?: [];
        $config['applications'] = $this->prepareAppConfigurations($config['applications']);
        return $config;
    }

    /**
     * @return non-empty-array[]
     */
    public function prepareAppConfigurations($appConfigurations): array
    {
        $preparedAppConfig = [];
        foreach ($appConfigurations as $slug => $appConfig) {
            $group = (!empty($appConfig['group'])) ? $appConfig['group'] : '__nogroup__';
            if (!empty($preparedAppConfig[$group]) && array_key_exists($slug, $preparedAppConfig[$group])) {
                continue;
            }
            try {
                $application = $this->applicationResolver->getApplicationEntity($slug);
                $appConfig['title'] = (!empty($appConfig['title'])) ? $appConfig['title'] : $application->getTitle();
                $appConfig['description'] = (!empty($appConfig['description'])) ? $appConfig['description'] : $application->getDescription();
                if (empty($appConfig['url'])) {
                    $baseUrl = $this->router->generate('mapbender_core_application_application', ['slug' => $slug]);
                    $placeholders = '?#%scale%@%lat%/%lon%r%rotation%@EPSG:%srs%';
                    $appConfig['url'] = $baseUrl . $placeholders;
                }
                if (empty($appConfig['img_url'])) {
                    $appConfig['img_url'] = false;
                    $imgPath = '/uploads/' . $slug . '/' . $application->getScreenshot();
                    if (@\is_file($this->rootDir . '/public' . $imgPath)) {
                        $appConfig['img_url'] = $this->router->getContext()->getBaseUrl() . $imgPath;
                    }
                }
                if (!empty($appConfig['add_wms'])) {
                    if (isset($appConfig['add_wms']['mb_layer_merge'])) {
                        $appConfig['add_wms']['mb_layer_merge'] = ($appConfig['add_wms']['mb_layer_merge']) ? 1 : 0;
                    }
                    if (isset($appConfig['add_wms']['mb_wms_merge'])) {
                        $appConfig['add_wms']['mb_wms_merge'] = ($appConfig['add_wms']['mb_wms_merge']) ? 1 : 0;
                    }
                }
                $preparedAppConfig[$group][$slug] = $appConfig;
            } catch (AccessDeniedException | NotFoundHttpException $e) {
                // external app (neither yaml nor database app).
                // If it's neither an internal app nor a url is found, ignore the entry
                if ($e::class === NotFoundHttpException::class && (!empty($appConfig['url']) || !empty($appConfig['add_wms']))) {
                    $preparedAppConfig[$group][$slug] = $appConfig;
                }
            }
        }
        return $preparedAppConfig;
    }

    public static function updateEntityConfig(Element $entity): void
    {
        $conf = $entity->getConfiguration();
        if (!empty($conf['applications'][0]) && is_string($conf['applications'][0])) {
            $appConfig = [];
            foreach ($conf['applications'] as $slug) {
                $appConfig[$slug] = [
                    'title' => null,
                    'description' => null,
                    'url' => null,
                    'img_url' => null,
                    'group' => null,
                ];
            }
            $conf['applications'] = $appConfig;
        }
        $entity->setConfiguration($conf);
    }
}
