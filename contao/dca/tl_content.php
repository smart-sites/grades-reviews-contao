<?php

use GradesCom\ContaoGradesReviews\Controller\ContentElement\GradesReviewsController;

$GLOBALS['TL_DCA']['tl_content']['palettes'][GradesReviewsController::TYPE] =
    '{type_legend},type,headline;'
    . '{grades_reviews_legend},gradesWidgetCode;'
    . '{template_legend:hide},customTpl;'
    . '{protected_legend:hide},protected;'
    . '{expert_legend:hide},cssID;'
    . '{invisible_legend:hide},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['fields']['gradesWidgetCode'] = [
    'exclude' => true,
    'inputType' => 'textarea',
    'eval' => [
        'mandatory' => true,
        'allowHtml' => true,
        'preserveTags' => true,
        'decodeEntities' => true,
        'class' => 'monospace',
        'rows' => 5,
        'tl_class' => 'clr',
    ],
    'save_callback' => [
        static fn ($value) => GradesReviewsController::clean($value),
    ],
    'sql' => 'text NULL',
];
