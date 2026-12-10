# phpQuery

phpQuery is a server-side, chainable PHP library for working with HTML and XML
documents using a jQuery-inspired API. It parses documents into PHP's DOM
extension and lets you select, inspect, and modify nodes with CSS selectors.

This fork supports **PHP 8.0 and newer**, including PHP 8.5. The compatibility
changes preserve the existing public method signatures and return values.

> phpQuery is a legacy library with a broad API and a limited automated test
> suite. The compatibility claim describes PHP runtime support; it does not
> imply complete parity with jQuery or exhaustive testing of every feature.

## Requirements

- PHP 8.0 or newer
- PHP's DOM extension (`ext-dom`)

## Installation

Install the package with Composer:

```sh
composer require pavlovich-app/phpquery
```

## Quick start

Load the library bootstrap, create a document, and use `pq()` to query it:

```php
<?php

require_once __DIR__ . '/vendor/electrolinux/phpquery/phpQuery/phpQuery.php';

$document = phpQuery::newDocumentHTML(
    '<!doctype html><html><body><h1 class="title">Hello</h1></body></html>'
);

$title = pq('.title', $document)->text();
echo $title; // Hello

pq('.title', $document)->addClass('highlight');
echo $document->htmlOuter();
```

`newDocumentHTML()` creates and selects a document. Pass the document (or its
ID) as the second argument to `pq()` when you want to make the context explicit,
particularly when working with multiple documents.

## Working with documents

Create documents from markup or files:

```php
$html = phpQuery::newDocumentHTML('<main><p>First</p></main>');
$xml = phpQuery::newDocumentXML(
    '<?xml version="1.0"?><catalog><book>Example</book></catalog>'
);
$fromFile = phpQuery::newDocumentFileHTML(__DIR__ . '/page.html');
```

Use the chainable selection API to find and update elements:

```php
$items = pq('main p', $html);

$items->addClass('result');
$items->eq(0)->text('Updated text');

echo $html->htmlOuter();
```

Common operations include `find()`, `filter()`, `children()`, `parent()`,
`attr()`, `text()`, `html()`, `addClass()`, `remove()`, `append()`, and
`prepend()`. `phpQueryObject` also supports iteration, counting, and
array-style selector access.

## PHP compatibility and tests

The package declares `php >=8.0.0` in `composer.json`. Its compatibility test
can be run with:

```sh
composer test
```

The test covers generated callbacks, DOM event binding/triggering/removal, and
basic HTML selection. The project does not yet have comprehensive regression
coverage for its full API.

## License

phpQuery is distributed under the MIT License. See the source headers for
copyright and attribution details.
