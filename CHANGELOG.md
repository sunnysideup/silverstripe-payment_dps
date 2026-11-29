# Changelog

## [Unreleased] — from 0ee5f30 to 11a0ab1 (2026-11-29)

### Added
- Payment responses from the DPS gateway are now checked against the stored payment. A "successful" response whose amount or currency does not match is no longer accepted. The payment is left as pending with a message asking for a manual check, and the mismatch is logged as an error.
- Stored-card payments now send the payment's currency to the gateway.
- Debug output hides the encryption key and is HTML-escaped.

### Changed
- The payment return URLs now return a 404 if the PxPay user ID or encryption key is not configured.
- Payments that are already successful are not processed again, either on the return URL or when `processPayment` is called. This stops double charges and repeat status changes.
- Stored-card payments now take the amount from the saved payment, not from submitted form data.
- Using a stored card now requires the card to belong to the logged-in member. Otherwise the payment fails.
- Card number, CVV and expiry date are no longer saved to the database for direct-post (PxPost) payments. Only a masked card number is kept, and the real values are held in memory for that request.
- All requests to DPS now verify SSL certificates and have connection and overall timeouts. Gateway failures and invalid responses now fail the payment cleanly instead of raising errors.
- Values sent to the gateway in XML are now escaped. Gateway responses are parsed without `eval`.
- The random deduction for "random amount" payments now uses a cryptographically secure generator and whole-cent steps (0.00 to the maximum).
- The amount-confirmation form can only confirm the order it was shown for in the current session, or an order the user is allowed to view.
- The `ecommerce` requirement in `composer.json` is now `5.x-dev` instead of `*`. The file was also reformatted and its file mode changed.
- Minor tidy-ups: code style, removal of empty constructors, and more defensive handling of missing request data.

### Fixed
- The amount-confirmation lockout was wrong. It looked at attempts in the next day instead of the previous day, so it never locked out. It also allowed one attempt more than the configured maximum.
- Amount-confirmation answers were being compared incorrectly because of SQL escaping on form data.
- `getCurrencySettlement()` returned nothing and now returns the currency.
- A stored card that did not yet exist was not detected correctly, so new cards might not have been saved. The success check on stored-card responses also compared the wrong types.
- Stored-card payment code used an invalid config access for the username and password.
- The PxPost success check never matched because of type and amount comparison problems.
- Database queries in the class-name migrations and stored-card deletion are now parameterised or cast.

### Dependencies
- No lock-file delta was supplied. The only change is `sunnysideup/ecommerce`, from `*` to `5.x-dev`.

### ⚠️ Review carefully
- **Payments:** Success is now refused on any amount or currency mismatch. Check that settlement currency and the random deduction line up in your setup, or valid payments may stay pending.
- **Card data:** Direct-post (PxPost) card data is no longer stored. Anything that read the CVV, expiry or full card number from the saved record will now see blank or masked values.
- **Stored cards:** Users can only pay with their own stored cards, and only while logged in.
- **SSL:** Certificate verification is now on. Servers without a proper CA bundle will fail to reach DPS.
- **Config:** The return URLs now 404 without `pxpay_userid` and `pxpay_encryption_key`.
- **Dependency:** `sunnysideup/ecommerce` is pinned to `5.x-dev`. This is a dev-stability constraint and may need `minimum-stability` settings.
- **Order confirmation:** Behaviour changes for lockout and form access.

---


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
