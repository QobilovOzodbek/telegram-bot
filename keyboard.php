<?php
function mainKeyboard()
{
    return [
        'inline_keyboard' => [
            [
                ['text' => '📄 Info', 'callback_data' => 'info'],
                ['text' => '⚙️ Settings', 'callback_data' => 'settings']
            ]
        ]
    ];
}
