<?php

set_error_handler(function($severity, $message, $file, $line) {
	if ($severity === E_DEPRECATED || $severity === E_USER_DEPRECATED)
		throw new ErrorException($message, 0, $severity, $file, $line);
	return false;
});

require dirname(__DIR__).'/phpQuery/phpQuery.php';

function assertSameValue($expected, $actual, $message) {
	if ($expected !== $actual)
		throw new RuntimeException($message);
}

$callback = new CallbackBody('$value', 'return strtoupper($value);');
assertSameValue(
	'VALUE',
	phpQuery::callbackRun($callback, array('value')),
	'CallbackBody must execute its generated callback.'
);

$document = phpQuery::newDocumentHTML('<div>before</div>');
$invocations = 0;
$handler = function($event) use (&$invocations) {
	$invocations++;
};
$document->find('div')->bind('click', null, $handler);
$document->find('div')->trigger('click');
assertSameValue(1, $invocations, 'Bound event handlers must run.');

$document->find('div')->unbind('click', $handler);
$document->find('div')->trigger('click');
assertSameValue(1, $invocations, 'Unbound event handlers must not run.');
assertSameValue(
	'before',
	$document->find('div')->html(),
	'HTML parsing and selection must preserve the existing return value.'
);

restore_error_handler();
echo "PHP 8 compatibility checks passed.\n";
