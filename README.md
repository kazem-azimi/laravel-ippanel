# laravel-ippanel

IPPanel (FarazSMS) SMS provider integration for Laravel 11/12.

## Installation

```bash
composer require kazem-azimi/laravel-ippanel
```

## Configuration

Publish config:

```bash
php artisan vendor:publish --tag=ippanel-config
```

Add to `.env`:

```
IPPANEL_API_KEY=your-edge-api-key
IPPANEL_USERNAME=your-pattern-username
IPPANEL_PASSWORD=your-pattern-password
IPPANEL_FROM_NUMBER=+983000xxxxxxx
IPPANEL_OTP_PATTERN=your-pattern-code
IPPANEL_OTP_VARIABLE=onetimepassword     # default; matches your pattern's variable name
```

Optional:

```
IPPANEL_LOG_CHANNEL=stack
IPPANEL_TIMEOUT=30
```

## Usage

### Quick OTP

Uses the configured `IPPANEL_OTP_PATTERN` and the default variable name:

```php
use KazemAzimi\IPPanel\Facades\IPPanel;

IPPanel::sendOtp('09120000000', '4567');
```

### Free-text SMS (edge webservice API)

```php
IPPanel::sendText('09120000000', 'سفارش شما ارسال شد');
```

### Generic pattern (multi-variable)

```php
IPPanel::sendPattern(
    phone: '09120000000',
    patternCode: 'abcd1234',
    variables: ['name' => 'علی', 'code' => '4567'],
);
```

### Implementing a contract

The `KazemAzimi\IPPanel\Contracts\SmsChannel` interface is exposed for typehinting:

```php
use KazemAzimi\IPPanel\Contracts\SmsChannel;

class NotifyUser
{
    public function __construct(private SmsChannel $sms) {}
}
```

## Local development (path repo)

In your consuming project's `composer.json`:

```json
{
    "repositories": [
        { "type": "path", "url": "C:/packages/laravel-ippanel", "options": { "symlink": true } }
    ],
    "require": {
        "kazem-azimi/laravel-ippanel": "*"
    }
}
```

## Testing

```bash
composer install
composer test
```

## License

MIT
