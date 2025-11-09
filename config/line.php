<?php
// config/line.php

return [
    // LINE Login (OAuth)
    'login_channel_id' => env('LINE_CLIENT_ID'),
    'login_channel_secret' => env('LINE_CLIENT_SECRET'),
    'login_callback_url' => env('LINE_REDIRECT_URI'),

    // LINE Messaging API
    'channel_id' => env('LINE_CLIENT_ID'),
    'channel_secret' => env('LINE_CLIENT_SECRET'),
    'channel_access_token' => env('LINE_CHANNEL_ACCESS_TOKEN'),
];