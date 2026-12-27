<?php

namespace App\Providers;

use App\Core\Audit\Listeners\PersistAuthorizationSecurityAudit;
use App\Core\Audit\Listeners\PersistAuthSecurityAudit;
use App\Core\Auth\Events\AuthSecurityEvent;
use App\Core\Auth\Listeners\LogAuthSecurityEvent;
use App\Core\Authorization\EffectivePermissions;
use App\Core\Authorization\EffectivePlatformPermissions;
use App\Core\Authorization\Events\AuthorizationSecurityEvent;
use App\Core\Authorization\Listeners\LogAuthorizationSecurityEvent;
use App\Core\Shared\CorrelationId;
use App\Core\Shared\Idempotency\IdempotencyStore;
use App\Core\Shared\Idempotency\IdempotencyStoreInterface;
use App\Core\Shared\Policies\Phase3FeaturePolicy;
use App\Core\Tenancy\Models\Tenant;
use App\Models\User;
use App\Modules\Assets\Models\Asset;
use App\Modules\Assets\Models\AssetCategory;
use App\Modules\Assets\Models\AssetCustody;
use App\Modules\Assets\Policies\AssetCategoryPolicy;
use App\Modules\Assets\Policies\AssetCustodyPolicy;
use App\Modules\Assets\Policies\AssetPolicy;
use App\Modules\Audit\Models\AuditLog;
use App\Modules\Audit\Policies\AuditLogPolicy;
use App\Modules\Authorization\Models\Role;
use App\Modules\Authorization\Policies\RolePolicy;
use App\Modules\Contracts\Models\Contract;
use App\Modules\Contracts\Models\ContractCategory;
use App\Modules\Contracts\Policies\ContractCategoryPolicy;
use App\Modules\Contracts\Policies\ContractPolicy;
use App\Modules\Dashboard\Policies\DashboardPolicy;
use App\Modules\Decisions\Models\Decision;
use App\Modules\Decisions\Policies\DecisionPolicy;
use App\Modules\Documents\Models\Document;
use App\Modules\Documents\Models\DocumentCategory;
use App\Modules\Documents\Policies\DocumentCategoryPolicy;
use App\Modules\Documents\Policies\DocumentPolicy;
use App\Modules\Employees\Models\Employee;
use App\Modules\Employees\Models\Position;
use App\Modules\Employees\Policies\EmployeePolicy;
use App\Modules\Employees\Policies\PositionPolicy;
use App\Modules\ExecutiveAlerts\Models\ExecutiveAlert;
use App\Modules\ExecutiveAlerts\Policies\ExecutiveAlertPolicy;
use App\Modules\ExecutiveDashboard\Policies\ExecutiveDashboardPolicy;
use App\Modules\ExecutiveReports\Policies\ExecutiveReportPolicy;
use App\Modules\Gps\Contracts\GpsProviderInterface;
use App\Modules\Gps\Exceptions\GpsProviderNotApprovedException;
use App\Modules\Gps\Models\GpsDeviceBinding;
use App\Modules\Gps\Models\GpsProvider;
use App\Modules\Gps\Policies\GpsDeviceBindingPolicy;
use App\Modules\Gps\Policies\GpsProviderPolicy;
use App\Modules\Gps\Providers\NullGpsProvider;
use App\Modules\Inventory\Models\InventoryBalance;
use App\Modules\Inventory\Models\InventoryCategory;
use App\Modules\Inventory\Models\InventoryItem;
use App\Modules\Inventory\Models\Warehouse;
use App\Modules\Inventory\Policies\InventoryCategoryPolicy;
use App\Modules\Inventory\Policies\InventoryItemPolicy;
use App\Modules\Inventory\Policies\InventoryStockPolicy;
use App\Modules\Inventory\Policies\WarehousePolicy;
use App\Modules\Meetings\Models\Meeting;
use App\Modules\Meetings\Policies\MeetingPolicy;
use App\Modules\Notifications\Contracts\NotificationPort;
use App\Modules\Notifications\Models\Notification;
use App\Modules\Notifications\Policies\NotificationPolicy;
use App\Modules\Notifications\Support\LaravelNotificationPort;
use App\Modules\OperationalKpis\Policies\OperationalKpiPolicy;
use App\Modules\OrganizationStructure\Models\OrganizationUnit;
use App\Modules\OrganizationStructure\Policies\OrganizationUnitPolicy;
use App\Modules\Platform\Policies\PlatformTenantPolicy;
use App\Modules\RisksAndComplaints\Models\OperationalComplaint;
use App\Modules\RisksAndComplaints\Models\OperationalRisk;
use App\Modules\RisksAndComplaints\Policies\OperationalComplaintPolicy;
use App\Modules\RisksAndComplaints\Policies\OperationalRiskPolicy;
use App\Modules\SeasonalTemplates\Models\SeasonCopyPreview;
use App\Modules\SeasonalTemplates\Models\SeasonCopyRun;
use App\Modules\SeasonalTemplates\Models\SeasonReminderRule;
use App\Modules\SeasonalTemplates\Models\SeasonTemplate;
use App\Modules\SeasonalTemplates\Policies\SeasonCopyPolicy;
use App\Modules\SeasonalTemplates\Policies\SeasonReminderRulePolicy;
use App\Modules\SeasonalTemplates\Policies\SeasonTemplatePolicy;
use App\Modules\SeasonPilgrims\Models\Pilgrim;
use App\Modules\SeasonPilgrims\Models\Season;
use App\Modules\SeasonPilgrims\Models\SeasonFamilyGroup;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrim;
use App\Modules\SeasonPilgrims\Models\SeasonPilgrimGroup;
use App\Modules\SeasonPilgrims\Models\SeasonProgram;
use App\Modules\SeasonPilgrims\Policies\PilgrimPolicy;
use App\Modules\SeasonPilgrims\Policies\SeasonFamilyGroupPolicy;
use App\Modules\SeasonPilgrims\Policies\SeasonPilgrimGroupPolicy;
use App\Modules\SeasonPilgrims\Policies\SeasonPilgrimPolicy;
use App\Modules\SeasonPilgrims\Policies\SeasonPolicy;
use App\Modules\SeasonPilgrims\Policies\SeasonProgramPolicy;
use App\Modules\SeasonProjects\Models\SeasonProject;
use App\Modules\SeasonProjects\Policies\SeasonProjectPolicy;
use App\Modules\Settings\Mail\TenantMailChannel;
use App\Modules\Settings\Policies\TenantSettingsPolicy;
use App\Modules\Settings\Support\TenantMailSenderResolver;
use App\Modules\SuppliersAndProcurement\Models\PurchaseRequest;
use App\Modules\SuppliersAndProcurement\Models\Supplier;
use App\Modules\SuppliersAndProcurement\Models\SupplierEvaluation;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Policies\TaskPolicy;
use App\Modules\Users\Policies\UserPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CorrelationId::class);
        $this->app->scoped(EffectivePermissions::class);
        $this->app->scoped(EffectivePlatformPermissions::class);
        $this->app->singleton(IdempotencyStoreInterface::class, IdempotencyStore::class);
        $this->app->singleton(NotificationPort::class, LaravelNotificationPort::class);

        // G0: default NullGpsProvider. G4 Live vendor binding remains BLOCKED —
        // unknown GPS_PROVIDER keys fail closed (do not silently degrade to null).
        $this->app->bind(GpsProviderInterface::class, function (): GpsProviderInterface {
            $provider = strtolower(trim((string) config('gps.provider', 'null')));

            return match ($provider) {
                'null', '' => new NullGpsProvider,
                default => throw new GpsProviderNotApprovedException(
                    "GPS provider [{$provider}] is not an Owner-approved live binding (G4 BLOCKED).",
                ),
            };
        });
    }

    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(8)->letters()->numbers());

        // Tenant-aware mail channel for all notification mail (isolated SMTP; no Config::set).
        NotificationFacade::extend('mail', function ($app) {
            return $app->make(TenantMailChannel::class);
        });

        ResetPassword::createUrlUsing(function (User $user, string $token): string {
            $frontend = rtrim((string) config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173')), '/');

            return $frontend.'/reset-password?'.http_build_query([
                'token' => $token,
                'email' => $user->email,
            ]);
        });

        ResetPassword::toMailUsing(function (User $user, string $token): MailMessage {
            $frontend = rtrim((string) config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:5173')), '/');
            $url = $frontend.'/reset-password?'.http_build_query([
                'token' => $token,
                'email' => $user->email,
            ]);

            $sender = app(TenantMailSenderResolver::class)->resolveForTenantId(
                $user->tenant_id !== null ? (int) $user->tenant_id : null,
            );

            $message = (new MailMessage)
                ->subject('تعيين كلمة المرور — رفيع')
                ->greeting('مرحبًا '.$user->name)
                ->line('تم إنشاء حسابك أو طلب إعادة تعيين كلمة المرور في منصة رفيع.')
                ->line('اضغط الزر أدناه لتعيين كلمة مرور جديدة.')
                ->action('تعيين كلمة المرور', $url)
                ->line('رابط التعيين صالح لمدة 60 دقيقة.')
                ->line('إذا لم تطلب ذلك، يمكنك تجاهل هذه الرسالة.')
                ->salutation('مع التحية، فريق رفيع');

            if ($sender['address'] !== '') {
                $message->from($sender['address'], $sender['name'] !== '' ? $sender['name'] : null);
            }

            return $message;
        });

        Event::listen(AuthSecurityEvent::class, LogAuthSecurityEvent::class);
        Event::listen(AuthSecurityEvent::class, PersistAuthSecurityAudit::class);
        Event::listen(AuthorizationSecurityEvent::class, LogAuthorizationSecurityEvent::class);
        Event::listen(AuthorizationSecurityEvent::class, PersistAuthorizationSecurityAudit::class);

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Tenant::class, PlatformTenantPolicy::class);
        Gate::policy(OrganizationUnit::class, OrganizationUnitPolicy::class);
        Gate::policy(Employee::class, EmployeePolicy::class);
        Gate::policy(Position::class, PositionPolicy::class);
        Gate::policy(Contract::class, ContractPolicy::class);
        Gate::policy(ContractCategory::class, ContractCategoryPolicy::class);
        Gate::policy(Meeting::class, MeetingPolicy::class);
        Gate::policy(Decision::class, DecisionPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(SeasonProject::class, SeasonProjectPolicy::class);
        Gate::policy(OperationalRisk::class, OperationalRiskPolicy::class);
        Gate::policy(OperationalComplaint::class, OperationalComplaintPolicy::class);
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(DocumentCategory::class, DocumentCategoryPolicy::class);
        Gate::policy(Warehouse::class, WarehousePolicy::class);
        Gate::policy(InventoryCategory::class, InventoryCategoryPolicy::class);
        Gate::policy(InventoryItem::class, InventoryItemPolicy::class);
        Gate::policy(InventoryBalance::class, InventoryStockPolicy::class);
        Gate::policy(Asset::class, AssetPolicy::class);
        Gate::policy(AssetCategory::class, AssetCategoryPolicy::class);
        Gate::policy(AssetCustody::class, AssetCustodyPolicy::class);
        Gate::policy(Notification::class, NotificationPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
        Gate::policy(Season::class, SeasonPolicy::class);
        Gate::policy(Pilgrim::class, PilgrimPolicy::class);
        Gate::policy(SeasonPilgrim::class, SeasonPilgrimPolicy::class);
        Gate::policy(SeasonProgram::class, SeasonProgramPolicy::class);
        Gate::policy(SeasonFamilyGroup::class, SeasonFamilyGroupPolicy::class);
        Gate::policy(SeasonPilgrimGroup::class, SeasonPilgrimGroupPolicy::class);
        Gate::policy(SeasonTemplate::class, SeasonTemplatePolicy::class);
        Gate::policy(SeasonCopyPreview::class, SeasonCopyPolicy::class);
        Gate::policy(SeasonCopyRun::class, SeasonCopyPolicy::class);
        Gate::policy(SeasonReminderRule::class, SeasonReminderRulePolicy::class);
        Gate::policy(ExecutiveAlert::class, ExecutiveAlertPolicy::class);
        Gate::policy(GpsProvider::class, GpsProviderPolicy::class);
        Gate::policy(GpsDeviceBinding::class, GpsDeviceBindingPolicy::class);

        Gate::define('viewDashboard', [DashboardPolicy::class, 'view']);
        Gate::define('viewOperationalKpis', [OperationalKpiPolicy::class, 'view']);
        Gate::define('viewExecutiveDashboard', [ExecutiveDashboardPolicy::class, 'view']);
        Gate::define('viewExecutiveAlerts', [ExecutiveAlertPolicy::class, 'view']);
        Gate::define('acknowledgeExecutiveAlert', [ExecutiveAlertPolicy::class, 'acknowledge']);
        Gate::define('viewExecutiveReports', [ExecutiveReportPolicy::class, 'view']);
        Gate::define('viewTenantSettings', [TenantSettingsPolicy::class, 'view']);
        Gate::define('updateTenantSettings', [TenantSettingsPolicy::class, 'update']);
        Gate::define('viewPhase3Features', [Phase3FeaturePolicy::class, 'view']);
        Gate::define('managePhase3Features', [Phase3FeaturePolicy::class, 'manage']);

        Relation::enforceMorphMap([
            'contract' => Contract::class,
            'meeting' => Meeting::class,
            'decision' => Decision::class,
            'task' => Task::class,
            'employee' => Employee::class,
            'organization_unit' => OrganizationUnit::class,
            'warehouse' => Warehouse::class,
            'inventory_item' => InventoryItem::class,
            'asset' => Asset::class,
            'custody' => AssetCustody::class,
            'supplier' => Supplier::class,
            'supplier_evaluation' => SupplierEvaluation::class,
            'purchase_request' => PurchaseRequest::class,
            'operational_risk' => OperationalRisk::class,
            'operational_complaint' => OperationalComplaint::class,
        ]);

        Route::bind('user', function (string $value): User {
            $actor = auth()->user();

            if ($actor === null || $actor->tenant_id === null) {
                abort(404);
            }

            return User::query()
                ->whereKey($value)
                ->where('tenant_id', $actor->tenant_id)
                ->firstOrFail();
        });

        // Recipient-owned: other users / cross-tenant → 404 (no existence leak).
        Route::bind('notification', function (string $value): Notification {
            $actor = auth()->user();

            if ($actor === null || $actor->tenant_id === null) {
                abort(404);
            }

            return Notification::query()
                ->whereKey($value)
                ->where('recipient_user_id', $actor->id)
                ->firstOrFail();
        });

        // Tenant audit rows only — foreign / platform-null → 404.
        Route::bind('auditLog', function (string $value): AuditLog {
            $actor = auth()->user();

            if ($actor === null || $actor->tenant_id === null) {
                abort(404);
            }

            return AuditLog::query()
                ->whereKey($value)
                ->where('tenant_id', $actor->tenant_id)
                ->firstOrFail();
        });

    }
}
