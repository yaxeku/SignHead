# Forgot Password System - Documentation

## Overview
The forgot password system allows users to reset their password by verifying their identity with at least 2 matching pieces of information.

## User Flow

### 1. Access Forgot Password Page
- URL: `http://localhost:8080/forgot-password`
- User clicks "Forgot password?" link on the login page
- User is presented with a form asking for 4 pieces of information:
  - Email Address
  - Username
  - Full Name
  - Phone Number

### 2. Identity Verification
- User must provide at least 2 of the 4 fields
- System checks if the provided information matches a user account
- At least 2 fields must match the database records exactly
- If verification fails, user sees an error message
- If verification succeeds, user is redirected to reset password page

### 3. Reset Password
- URL: `http://localhost:8080/forgot-password/reset`
- User sees their verified username and email
- User must enter:
  - New Password (minimum 6 characters)
  - Confirm New Password
- Password requirements are shown:
  - At least 6 characters long
  - Contains at least one letter
  - Contains at least one number (recommended)
- Real-time password strength indicator
- Real-time password match validation
- Session is valid for 15 minutes

### 4. Success
- Password is updated in the database
- User is redirected to login page with success message
- User can now login with the new password

## Security Features

1. **Multi-factor Verification**: Requires at least 2 matching pieces of information
2. **Session Timeout**: Reset session expires after 15 minutes
3. **Password Requirements**: Enforces minimum password standards
4. **Password Hashing**: All passwords are hashed using PHP's password_hash()
5. **CSRF Protection**: All forms include CSRF tokens
6. **Session-based**: Uses secure session storage for verification

## Routes

```php
// View forgot password form
GET  /forgot-password

// Submit identity verification
POST /forgot-password/verify

// View reset password form (requires verified session)
GET  /forgot-password/reset

// Submit new password
POST /forgot-password/reset
```

## Controller Methods

### Auth::forgotPassword()
Displays the forgot password form where users enter their information.

### Auth::verifyIdentity()
- Validates that at least 2 fields were provided
- Searches database for matching user
- Requires at least 2 fields to match exactly
- Stores verification in session
- Redirects to reset password page

### Auth::resetPassword()
- Checks if user has verified identity
- Validates session hasn't expired (15 minutes)
- Displays password reset form with user info

### Auth::resetPasswordPost()
- Validates new password requirements
- Checks password confirmation matches
- Updates user password in database
- Clears reset session
- Redirects to login with success message

## Database Fields Used

The system uses the following fields from the `users` table:
- `id` - User ID
- `email` - Email address
- `username` - Username
- `full_name` - Full name
- `phone` - Phone number
- `password` - Hashed password

## Testing

### Test Case 1: Successful Password Reset
1. Go to `/forgot-password`
2. Enter email and username (both correct)
3. Click "Verify Identity"
4. Should redirect to reset page
5. Enter new password twice
6. Click "Reset Password"
7. Should redirect to login with success message

### Test Case 2: Insufficient Information
1. Go to `/forgot-password`
2. Enter only email
3. Click "Verify Identity"
4. Should show error: "Please provide at least 2 details"

### Test Case 3: Incorrect Information
1. Go to `/forgot-password`
2. Enter email and wrong username
3. Click "Verify Identity"
4. Should show error: "At least 2 of your details must match"

### Test Case 4: Session Timeout
1. Complete verification successfully
2. Wait 16 minutes
3. Try to access reset page
4. Should redirect to forgot password with timeout message

## Customization Options

### Change Session Timeout
In `Auth::resetPassword()` and `Auth::resetPasswordPost()`, change:
```php
if (time() - $resetTime > 900) { // 900 = 15 minutes
```

### Change Password Requirements
In `Auth::resetPasswordPost()`, modify:
```php
if (strlen($newPassword) < 6) {
```

### Change Required Matches
In `Auth::verifyIdentity()`, modify:
```php
if ($providedFields < 2) { // Require 2 fields minimum
```

## Error Messages

- "Please provide at least 2 details to verify your identity"
- "No account found with the provided information"
- "At least 2 of your details must match our records"
- "Session expired. Please verify your identity again."
- "All fields are required"
- "Passwords do not match"
- "Password must be at least 6 characters"

## Success Messages

- "Password reset successful! You can now login with your new password."

## Notes

- Phone field is optional in the users table (add if not exists)
- System is case-insensitive for full name matching
- Email and username matching is case-sensitive
- Reset session stores: user_id, username, email, verified flag, timestamp
