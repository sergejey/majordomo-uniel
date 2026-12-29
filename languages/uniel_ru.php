<?php

$dictionary = array(
	'UNIEL_TYPE_AUTOMATION' => 'Автоматика',
	'UNIEL_TYPE_LIGHT' => 'Контроллер освещения',
	'UNIEL_TYPE_DIMMER' => 'Контроллер диммера',
	'UNIEL_ADVANCED_TAB' => 'Дополнительно',
	'UNIEL_COMMAND_RESULT' => 'Результат команды',
	'UNIEL_CUSTOM_COMMAND' => 'Произвольная команда',
	'UNIEL_SEND_COMMAND' => 'Отправить команду',
	'UNIEL_COMMAND_EXAMPLE' => 'пример: FF FF 05 01 00 0A 00 10',
	'UNIEL_SET_LOW_THRESHOLD' => 'Задать нижний порог',
	'UNIEL_LOW_THRESHOLD' => 'Нижний порог',
	'UNIEL_SET_HIGH_THRESHOLD' => 'Задать верхний порог',
	'UNIEL_HIGH_THRESHOLD' => 'Верхний порог',
	'UNIEL_OUTPUT' => 'Выход',
	'UNIEL_SET_FADING' => 'Задать плавное изменение',
	'UNIEL_FADE' => 'Плавное изменение',
	'UNIEL_SET_TIMEOUT' => 'Задать тайм-аут',
	'UNIEL_TIMEOUT' => 'Тайм-аут (0-255)',
	'UNIEL_SET_INPUT_TYPE' => 'Задать тип входа',
	'UNIEL_INPUT' => 'Вход',
	'UNIEL_INPUT_SW' => 'SW (кнопка)',
	'UNIEL_INPUT_MS' => 'MS (датчик движения)',
	'UNIEL_ADDRESS_CHANGE' => 'Смена адреса',
	'UNIEL_SET_ADDRESS_BROADCAST' => 'Включить широковещательный режим смены адреса',
	'UNIEL_SET_NEW_ADDRESS' => 'Задать новый адрес',
	'UNIEL_CONNECTION_TYPE' => 'Тип подключения',
	'UNIEL_RS485_ADDRESS' => 'Адрес RS485',
	'UNIEL_LOG_NO_DEVICES' => 'Нет устройств для автообновления. Выход.',
	'UNIEL_LOG_RUNNING' => 'запущен %s',
	'UNIEL_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
	'UNIEL_SOCKET_CREATE_FAIL' => 'Ошибка socket_create(): %s',
	'UNIEL_SOCKET_CONNECT_FAIL' => "Ошибка socket_connect().\nПричина: (%s) %s",
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
