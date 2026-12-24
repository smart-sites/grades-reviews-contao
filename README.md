# Grades.com Reviews for Contao

Show your Google reviews and reviews from other sites on your Contao site with a Grades.com review widget, added as a
content element. Reviews update on their own, so new reviews appear without editing your pages.

![Grades.com review carousel widget: Google review cards with star ratings and a 4.1 average from 260 reviews](https://raw.githubusercontent.com/smart-sites/grades-reviews-contao/main/assets/screenshot.png)

## Layouts

Choose the design in Grades.com; the plugin shows whichever one you pick:

- Rating badge
- Review button
- Carousel
- Grid
- List with replies
- Spotlight quote
- Floating badge

See them all at [grades.com/widgets](https://www.grades.com/widgets).

## Requirements

- Contao 5.3 or newer, or 6
- A Grades.com plan with Review Widgets (Starter and up)

## Installation

In the Contao Manager, search for "Grades.com Reviews" (`gradescom/contao-grades-reviews`) and install it. Or with
Composer:

```
composer require gradescom/contao-grades-reviews
```

Then update the database (Contao Manager, or `vendor/bin/contao-console contao:migrate`).

## Setup

1. In Grades.com, open [Review Widgets](https://my.grades.com/review-widgets), choose a design and copy its code.
2. In the Contao back end, edit an article and add a content element. Choose the element type "Grades.com Reviews"
   (under Include elements).
3. Paste the code into "Widget code" and save.

Only the widget settings are saved from the pasted code. The back end shows a short note in place of the live widget;
the widget itself appears on the website.

To change the markup around the widget, override the Twig template `content_element/grades_reviews.html.twig`.

## Tests

```
composer install
php tests/SmokeTest.php
php tests/WidgetCodeTest.php
```

## Privacy and security

Only the widget's settings (the `data-*` attributes of the widget element) are used from pasted code. Scripts, styles
and any other markup in the pasted code are never printed, and every value is escaped.

The page loads the Grades.com loader (`https://app.grades.com/embed/widget.js`), and the visitor's browser loads the
widget from app.grades.com. The loader sets no cookies.

No API key is needed. The key in the widget code is a publishable key that only reads public reviews.

## Support

- Integrations: [grades.com/integrations](https://www.grades.com/integrations)
- Help: support@grades.com
- Bugs: [GitHub issues](https://github.com/smart-sites/grades-reviews-contao/issues)

## License

MIT; see `LICENSE`. The widget loaded from app.grades.com is part of the Grades.com service and is covered by the
[Grades.com Terms](https://www.grades.com/terms), not by this license.
