<?php

declare(strict_types=1);

namespace GradesCom\ContaoGradesReviews\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use GradesCom\ContaoGradesReviews\WidgetCode;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The "Grades.com Reviews" content element: prints the widget from the embed code saved in the element.
 */
#[AsContentElement(type: self::TYPE, category: 'includes')]
class GradesReviewsController extends AbstractContentElementController
{
    public const TYPE = 'grades_reviews';

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $settings = self::settings((string) $model->gradesWidgetCode);
        $backend = $this->isBackendScope($request);

        // The back end shows a short note in place of the live widget.
        $template->set('widget', $backend ? '' : WidgetCode::embed($settings));
        $template->set('widget_type', $settings['grades-widget'] ?? '');
        $template->set('backend_preview', $backend);

        return $template->getResponse();
    }

    /**
     * The settings in a saved field value, which Contao may have stored with encoded entities.
     *
     * @return array<string, string>
     */
    public static function settings(string $value): array
    {
        return WidgetCode::parse($value) ?: WidgetCode::parse(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Save callback: scripts and other markup are dropped before the code is saved.
     *
     * @param mixed $value
     */
    public static function clean($value): string
    {
        return WidgetCode::build(self::settings(\is_string($value) ? $value : ''));
    }
}
