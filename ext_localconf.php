<?php

use ElementareTeilchen\Logmodifier\Log\Processor\CompactExceptionProcessor;
use ElementareTeilchen\Logmodifier\Log\Processor\RequestUrlProcessor;
use TYPO3\CMS\Core\Log\LogLevel;

defined('TYPO3') || die();

$GLOBALS['TYPO3_CONF_VARS']['LOG']['processorConfiguration'][LogLevel::DEBUG][RequestUrlProcessor::class] = [];
$GLOBALS['TYPO3_CONF_VARS']['LOG']['processorConfiguration'][LogLevel::DEBUG][CompactExceptionProcessor::class] = [
    'fullLogEnvVar' => 'TYPO3_FULL_LOG',
];
