# HELASASA security baseline

## Before public launch
- HTTPS only; secure, HTTP-only, SameSite cookies; APP_DEBUG=false; rotate APP_KEY only with a planned session/data impact.
- Configure real SMTP and Laravel email verification. Add phone OTP provider with abuse throttles.
- Add CAPTCHA to register/login and a separate human verification challenge after each successfully completed video.
- Build device registration/revocation and admin-reviewed device bans. A User-Agent hash is not a hardware ID.
- Integrate an IP reputation provider for VPN/proxy/hosting ASN signals; store provider result, timestamp and confidence. Provide appeal/review.
- Use trusted proxy configuration only for Spaceship's documented proxy chain; do not trust arbitrary X-Forwarded-For values.
- Rate-limit authentication, round start/complete, quiz and withdrawal endpoints.
- Enforce campaign geography on the server using provider IP geolocation; treat browser coordinates as optional, consent-based evidence.
- Store videos outside public web access or use signed expiring media URLs; prevent direct directory listing.
- Add audit trail for every admin change, payout approval, user suspension and reward adjustment.
- Add database transactions and unique idempotency keys to every financial mutation.
- Add backup/restore drills, dependency updates, vulnerability scans and independent penetration testing.

## Threat model notes
IP uniqueness cannot reliably identify one human. Shared NAT, mobile carrier NAT, VPNs and dynamic IPs cause false positives. Apply risk scoring and step-up verification rather than indiscriminate blocking. Browser timers, JavaScript events, User-Agent strings and client coordinates are untrusted. A browser can be automated; no CAPTCHA or fingerprint makes a system bot-proof.
