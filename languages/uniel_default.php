<?php

$dictionary = array(
	'UNIEL_TYPE_AUTOMATION' => 'Automation',
	'UNIEL_TYPE_LIGHT' => 'Light controller',
	'UNIEL_TYPE_DIMMER' => 'Dimmer controller',
	'UNIEL_ADVANCED_TAB' => 'Advanced',
	'UNIEL_COMMAND_RESULT' => 'Command result',
	'UNIEL_CUSTOM_COMMAND' => 'Custom command',
	'UNIEL_SEND_COMMAND' => 'Send command',
	'UNIEL_COMMAND_EXAMPLE' => 'ex: FF FF 05 01 00 0A 00 10',
	'UNIEL_SET_LOW_THRESHOLD' => 'Set Low Threshold',
	'UNIEL_LOW_THRESHOLD' => 'Low Threshold',
	'UNIEL_SET_HIGH_THRESHOLD' => 'Set High Threshold',
	'UNIEL_HIGH_THRESHOLD' => 'High Threshold',
	'UNIEL_OUTPUT' => 'Output',
	'UNIEL_SET_FADING' => 'Set Fading',
	'UNIEL_FADE' => 'Fade',
	'UNIEL_SET_TIMEOUT' => 'Set Timeout',
	'UNIEL_TIMEOUT' => 'Timeout (0-255)',
	'UNIEL_SET_INPUT_TYPE' => 'Set Input type',
	'UNIEL_INPUT' => 'Input',
	'UNIEL_INPUT_SW' => 'SW (button)',
	'UNIEL_INPUT_MS' => 'MS (motion sensor)',
	'UNIEL_ADDRESS_CHANGE' => 'Address change',
	'UNIEL_SET_ADDRESS_BROADCAST' => 'Set address broadcast mode',
	'UNIEL_SET_NEW_ADDRESS' => 'Set new address',
	'UNIEL_CONNECTION_TYPE' => 'Connection type',
	'UNIEL_RS485_ADDRESS' => 'RS485 address',
	'UNIEL_LOG_NO_DEVICES' => 'No devices to auto-update. Exit.',
	'UNIEL_LOG_RUNNING' => 'running %s',
	'UNIEL_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
	'UNIEL_SOCKET_CREATE_FAIL' => 'socket_create() failed: reason: %s',
	'UNIEL_SOCKET_CONNECT_FAIL' => "socket_connect() failed.\nReason: (%s) %s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
