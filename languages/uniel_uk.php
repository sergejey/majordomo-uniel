<?php

$dictionary = array(
	'UNIEL_TYPE_AUTOMATION' => 'Автоматика',
	'UNIEL_TYPE_LIGHT' => 'Контролер освітлення',
	'UNIEL_TYPE_DIMMER' => 'Контролер димера',
	'UNIEL_ADVANCED_TAB' => 'Додатково',
	'UNIEL_COMMAND_RESULT' => 'Результат команди',
	'UNIEL_CUSTOM_COMMAND' => 'Довільна команда',
	'UNIEL_SEND_COMMAND' => 'Надіслати команду',
	'UNIEL_COMMAND_EXAMPLE' => 'приклад: FF FF 05 01 00 0A 00 10',
	'UNIEL_SET_LOW_THRESHOLD' => 'Задати нижній поріг',
	'UNIEL_LOW_THRESHOLD' => 'Нижній поріг',
	'UNIEL_SET_HIGH_THRESHOLD' => 'Задати верхній поріг',
	'UNIEL_HIGH_THRESHOLD' => 'Верхній поріг',
	'UNIEL_OUTPUT' => 'Вихід',
	'UNIEL_SET_FADING' => 'Задати плавну зміну',
	'UNIEL_FADE' => 'Плавна зміна',
	'UNIEL_SET_TIMEOUT' => 'Задати тайм-аут',
	'UNIEL_TIMEOUT' => 'Тайм-аут (0-255)',
	'UNIEL_SET_INPUT_TYPE' => 'Задати тип входу',
	'UNIEL_INPUT' => 'Вхід',
	'UNIEL_INPUT_SW' => 'SW (кнопка)',
	'UNIEL_INPUT_MS' => 'MS (датчик руху)',
	'UNIEL_ADDRESS_CHANGE' => 'Зміна адреси',
	'UNIEL_SET_ADDRESS_BROADCAST' => 'Увімкнути широкомовний режим зміни адреси',
	'UNIEL_SET_NEW_ADDRESS' => 'Задати нову адресу',
	'UNIEL_CONNECTION_TYPE' => 'Тип підключення',
	'UNIEL_RS485_ADDRESS' => 'Адреса RS485',
	'UNIEL_LOG_NO_DEVICES' => 'Немає пристроїв для автооновлення. Вихід.',
	'UNIEL_LOG_RUNNING' => 'запущено %s',
	'UNIEL_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
	'UNIEL_SOCKET_CREATE_FAIL' => 'Помилка socket_create(): %s',
	'UNIEL_SOCKET_CONNECT_FAIL' => "Помилка socket_connect().\nПричина: (%s) %s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
