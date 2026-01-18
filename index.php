<?php
require 'config.php';
require 'keyboard.php';

if (!isset($_GET['test'])) {
    exit('Bot Local Test');
}

tg('sendMessage', [
    'chat_id' => 7563144234,
    'text' => 'Local test ishlayapti ✅',
    'reply_markup' => mainKeyboard()
]);

echo "OK";
