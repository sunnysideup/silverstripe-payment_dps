# Breaking changes: 5 -> main

Compared: `5` (11a0ab1) -> `main` (ab1f5f5), generated 2026-12-07.

## Summary

The `main` branch targets Silverstripe 6 (`recipe-cms ^6.0`, `framework ^6.3.10`) and the `ecommerce` `dev-main` branch. It also changes a few of our own APIs and one table name.

## Breaking changes

### PHP

- `OrderStepAmountConfirmedLog::i18n_plural_name()` was renamed to `plural_name()`. Code that calls or overrides `i18n_plural_name()` on this class must switch to `plural_name()`.
- `PxPayRequest` validation now throws a `RuntimeException` instead of calling `trigger_error(..., E_USER_ERROR)` when a field is invalid (bad TxnType, or a field that is too long). Code that relied on the old error behaviour must catch the exception.
- `PxPayCurl::__construct()` now uses promoted public properties, and the argument order is `($Url, $UserId, $Key)` -> `($PxPay_Url, $PxPay_Userid, $PxPay_Key)`. The positional order is unchanged, so only named-argument callers break (unconfirmed).
- `DpsPxPost::onBeforeWrite()` now declares a `: void` return type. Subclasses that override it must add `: void`.
- `CustomerOrderStepForm::SESSION_KEY_ORDER_IDS` is now a typed constant (`private const string`). It is private, so nothing outside the class is affected.
- `CustomerOrderStepForm` now uses `RequiredFieldsValidator` (instead of `RequiredFields`) and `SilverStripe\Core\Validation\ValidationResult`. Code that expects the old validator class from this form will break.
- The dependencies' PHP and namespace changes (Silverstripe 6, ecommerce `dev-main`) apply to everything that extends these classes. Check your own subclasses of `DpsPxPayPayment`, `DpsPxPayStoredPayment`, `DpsPxPost` and the order step classes (unconfirmed).

### Database

- `DpsPxPayStoredPayment` now has an explicit `table_name` of `DpsPxPayStoredPayment`. Before, the table name came from the default naming, which was probably the fully qualified class name. Existing data may no longer be found, so migrate or rename the table (unconfirmed).

### Composer

- `silverstripe/recipe-cms` changed from `^4.0 || ^5.0` to `^6.0`. Silverstripe 4 and 5 are no longer supported.
- `silverstripe/framework` `^6.3.10` is now required directly.
- `sunnysideup/ecommerce` changed from `5.x-dev` to `dev-main`.
- `minimum-stability` is now `dev` (with `prefer-stable`). Projects that depend on this module must allow dev versions.
