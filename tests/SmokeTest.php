<?php

/**
 * Loads the bundle classes against the installed Contao core and checks the save callback:
 * php tests/SmokeTest.php (after composer install).
 */

require __DIR__ . '/../vendor/autoload.php';

use GradesCom\ContaoGradesReviews\ContaoGradesReviewsBundle;
use GradesCom\ContaoGradesReviews\ContaoManager\Plugin;
use GradesCom\ContaoGradesReviews\Controller\ContentElement\GradesReviewsController;

$failures = 0;
$check = static function (string $name, bool $ok) use (&$failures): void {
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . PHP_EOL;
    $failures += $ok ? 0 : 1;
};

$check('controller loads against the Contao base class', class_exists(GradesReviewsController::class));
$check('bundle path is the package root', is_dir((new ContaoGradesReviewsBundle())->getPath() . '/contao/dca'));
$check('template root marker exists', is_file(__DIR__ . '/../contao/templates/.twig-root'));
$bundles = (new Plugin())->getBundles(new Contao\ManagerPlugin\Bundle\Parser\DelegatingParser());
$check('manager plugin registers the bundle', $bundles[0]->getName() === ContaoGradesReviewsBundle::class);

$GLOBALS['TL_DCA']['tl_content'] = ['palettes' => [], 'fields' => []];
require __DIR__ . '/../contao/dca/tl_content.php';
$check('palette is added', isset($GLOBALS['TL_DCA']['tl_content']['palettes']['grades_reviews']));
$save = $GLOBALS['TL_DCA']['tl_content']['fields']['gradesWidgetCode']['save_callback'][0];
$check('save callback keeps only the widget settings', $save('<div data-grades-widget="list" data-key="k" onclick="x()"></div><script>alert(1)</script>') === '<div data-grades-widget="list" data-key="k"></div>');
$check('save callback reads encoded code', $save('&lt;div data-grades-widget=&quot;grid&quot; data-key=&quot;k&quot;&gt;&lt;/div&gt;') === '<div data-grades-widget="grid" data-key="k"></div>');
$check('save callback refuses scripts', $save('<script>alert(1)</script>') === '');

echo 'Contao core ' . Composer\InstalledVersions::getPrettyVersion('contao/core-bundle') . PHP_EOL;
echo $failures ? "$failures failed" . PHP_EOL : 'All passed' . PHP_EOL;
exit($failures ? 1 : 0);
