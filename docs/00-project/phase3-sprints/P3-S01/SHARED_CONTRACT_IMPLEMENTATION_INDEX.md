# P3-S01 — Shared Contract Implementation Index

| Contract | Path |
|---|---|
| Domain event | `backend/app/Core/Shared/Events/Phase3DomainEvent.php` |
| Event catalog | `backend/app/Core/Shared/Events/Phase3EventCatalog.php` |
| Event dispatcher | `backend/app/Core/Shared/Events/Phase3EventDispatcher.php` |
| Idempotency interface | `backend/app/Core/Shared/Idempotency/IdempotencyStoreInterface.php` |
| Idempotency store | `backend/app/Core/Shared/Idempotency/IdempotencyStore.php` |
| Request hasher | `backend/app/Core/Shared/Idempotency/CanonicalRequestHasher.php` |
| Idempotency middleware | `backend/app/Core/Shared/Middleware/HandlePhase3Idempotency.php` |
| Feature catalog | `backend/app/Core/Shared/Features/Phase3FeatureCatalog.php` |
| Feature resolver | `backend/app/Core/Shared/Features/Phase3Feature.php` |
| Feature models | `backend/app/Core/Shared/Models/Phase3FeatureFlag.php`, `Phase3IdempotencyKey.php` |
| Feature API | `backend/app/Core/Shared/Http/Controllers/Phase3FeatureController.php` |
| Feature policy | `backend/app/Core/Shared/Policies/Phase3FeaturePolicy.php` |
| Transaction helper | `backend/app/Core/Shared/Transactions/Phase3Transaction.php` |
| Error helper | `backend/app/Core/Shared/Exceptions/Phase3DomainException.php` |
| Notification port | `backend/app/Modules/Notifications/Contracts/NotificationPort.php` |
| Notification adapter | `backend/app/Modules/Notifications/Support/LaravelNotificationPort.php` |
| Purge command | `backend/app/Core/Shared/Console/PurgeExpiredPhase3IdempotencyKeysCommand.php` |
