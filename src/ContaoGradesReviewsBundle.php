<?php

declare(strict_types=1);

namespace GradesCom\ContaoGradesReviews;

use GradesCom\ContaoGradesReviews\Controller\ContentElement\GradesReviewsController;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * Adds the "Grades.com Reviews" content element.
 */
class ContaoGradesReviewsBundle extends AbstractBundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        // The AsContentElement attribute on the controller registers the element.
        $container->services()
            ->set(GradesReviewsController::class)
            ->autowire()
            ->autoconfigure();
    }
}
