# LINE Integration Guide

## Overview
This guide explains the LINE integration functionality implemented in the Children's Cafe system, including connection and disconnection features.

## Features Implemented

### 1. LINE Account Connection
- **Route**: `GET /line/connect`
- **Controller**: `App\Http\Controllers\Frontend\LineController@connect`
- **Function**: Redirects users to LINE OAuth for account linking
- **Security**: Uses state parameter for CSRF protection
- **Prerequisites**: User must be logged in

### 2. LINE OAuth Callback
- **Route**: `GET /line/callback` 
- **Controller**: `App\Http\Controllers\Frontend\LineController@callback`
- **Function**: Handles LINE OAuth response and saves user data
- **Features**:
  - Validates state parameter
  - Retrieves user profile from LINE API
  - Prevents duplicate connections
  - Updates both `users` and `line_accounts` tables
  - Sends welcome message via LINE
  - Comprehensive error handling and logging

### 3. LINE Account Disconnection ✨ NEW
- **Route**: `POST /line/disconnect`
- **Controller**: `App\Http\Controllers\Frontend\LineController@disconnect`
- **Function**: Safely disconnects LINE account from user profile
- **Features**:
  - Sends goodbye message before disconnecting
  - Removes LINE data from user account
  - Cleans up `line_accounts` table records
  - Graceful error handling
  - Works even if message sending fails
  - Comprehensive logging

### 4. Profile Integration
- **View**: `resources/views/frontend/profile/show.blade.php`
- **Features**:
  - Shows LINE connection status
  - Displays connected LINE profile information
  - Connect button for unconnected accounts
  - Disconnect button with confirmation dialog
  - Success/error message display

## Database Structure

### Users Table Extensions
```php
$table->string('line_user_id')->nullable();
$table->string('line_display_name')->nullable();
$table->string('line_picture_url')->nullable();
```

### LINE Accounts Table (New)
```php
$table->id();
$table->foreignId('user_id')->constrained()->onDelete('cascade');
$table->string('line_user_id')->unique();
$table->text('access_token')->nullable();
$table->text('refresh_token')->nullable();
$table->timestamp('token_expires_at')->nullable();
$table->timestamps();
```

## Models

### User Model
- Added `lineAccount()` relationship
- Added LINE-related fields to `$fillable`

### LineAccount Model
- Manages LINE OAuth tokens and user relationships
- Belongs to User model
- Handles token expiration

## Services

### LineMessagingService
- Handles LINE message sending
- Queue management for bulk messages
- Rate limiting and retry logic
- Error handling and logging

## Security Features

1. **State Parameter Validation**: Prevents CSRF attacks during OAuth flow
2. **Duplicate Connection Prevention**: Checks if LINE account is already connected to another user
3. **User Authentication**: All LINE routes require user authentication
4. **Token Management**: Secure storage of OAuth tokens
5. **Comprehensive Logging**: All actions are logged for security auditing

## Error Handling

### Connect Method
- Checks for existing connections
- Validates state parameter
- Handles API failures gracefully
- Provides user-friendly error messages

### Disconnect Method  
- Verifies LINE connection exists
- Attempts to send goodbye message
- Removes data even if message fails
- Provides clear feedback to users

## Usage Instructions

### For Users:
1. **To Connect**: Go to Profile → Click "เชื่อมต่อบัญชี LINE" → Authorize on LINE
2. **To Disconnect**: Go to Profile → Click "ยกเลิกการเชื่อมต่อ" → Confirm action

### For Developers:
1. Ensure LINE channel credentials are configured in `.env`
2. Run migrations to create `line_accounts` table
3. Configure LINE webhook for message receiving (if needed)

## Configuration Required

```env
LINE_CHANNEL_ID=your_channel_id
LINE_CHANNEL_SECRET=your_channel_secret
LINE_CHANNEL_TOKEN=your_channel_token
LINE_LOGIN_CHANNEL_ID=your_login_channel_id
LINE_LOGIN_CHANNEL_SECRET=your_login_channel_secret
LINE_LOGIN_CALLBACK_URL=http://your-domain.com/line/callback
```

## Testing

To test the LINE integration:
1. Start the Laravel server: `php artisan serve`
2. Login to the system
3. Go to Profile page
4. Test both connect and disconnect functionality
5. Check logs for any errors

## Future Enhancements

1. Bulk disconnect for admin panel
2. LINE notification preferences
3. Rich message templates
4. LINE Bot commands
5. Integration with booking notifications

## Troubleshooting

### Common Issues:
1. **State validation failed**: Check session configuration
2. **API connection failed**: Verify LINE credentials
3. **Message sending failed**: Check LINE channel token
4. **Duplicate connection error**: LINE account already linked to another user

### Debugging:
- Check Laravel logs: `storage/logs/laravel.log`
- Enable LINE debugging: Set `LOG_LEVEL=debug` in `.env`
- Monitor network requests in browser dev tools

---

**Implementation Status**: ✅ Complete
**Last Updated**: 2025-08-23
**Version**: 1.0
