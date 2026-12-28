<?php

namespace App\Core\Authorization;

/**
 * Sprint 006 permission catalog definitions (implemented modules only).
 *
 * @see docs/09-modules/02-users-and-authorization/PERMISSIONS.md
 */
final class PermissionCatalog
{
    public const MODULE_DISPLAY = [
        'users' => 'المستخدمون',
        'roles' => 'الأدوار',
        'permissions' => 'الصلاحيات',
        'organization_units' => 'الهيكل التنظيمي',
        'employees' => 'الموظفون',
        'positions' => 'المسميات الوظيفية',
        'contracts' => 'العقود',
        'meetings' => 'الاجتماعات',
        'decisions' => 'القرارات',
        'tasks' => 'المهام',
        'documents' => 'الوثائق',
        'warehouses' => 'المستودعات',
        'inventory' => 'المخزون',
        'assets' => 'الأصول',
        'seasons' => 'المواسم',
        'pilgrims' => 'الحجاج',
        'season_pilgrims' => 'مشاركات الحجاج الموسمية',
        'season_programs' => 'برامج الموسم',
        'season_family_groups' => 'مجموعات العائلات',
        'season_pilgrim_groups' => 'مجموعات الحجاج',
        'season_templates' => 'قوالب المواسم',
        'season_copy' => 'نسخ بيانات المواسم',
        'season_reminders' => 'تذكيرات الموسم',
        'transportation' => 'النقل والأسطول',
        'accommodation' => 'الإسكان والمخيمات',
        'suppliers' => 'الموردون',
        'geo_places' => 'الأماكن الجغرافية',
        'season_projects' => 'مشاريع الموسم',
        'audit_logs' => 'سجل التدقيق',
        'dashboard' => 'لوحة التحكم',
        'operational_kpis' => 'المؤشرات التشغيلية',
        'executive_dashboard' => 'لوحة التحكم التنفيذية',
        'executive_alerts' => 'التنبيهات التشغيلية',
        'executive_reports' => 'التقارير التنفيذية',
        'gps' => 'الخريطة الحية',
        'tenant_settings' => 'إعدادات المنشأة',
        'phase3_features' => 'تفعيل المرحلة الثالثة',
        'platform_tenants' => 'إدارة المنشآت (المنصة)',
    ];

    /**
     * Tenant-grantable permission definitions only.
     * Platform permissions live in {@see platformDefinitions()} and are never
     * included in tenant role templates via {@see allNames()}.
     *
     * @return list<array{name: string, display_name: string, module: string, description: string|null}>
     */
    public static function definitions(): array
    {
        return [
            ['name' => 'users.view', 'display_name' => 'عرض المستخدمين', 'module' => 'users', 'description' => 'عرض قائمة مستخدمي المنشأة وتفاصيلهم'],
            ['name' => 'users.create', 'display_name' => 'إنشاء مستخدم', 'module' => 'users', 'description' => 'إنشاء مستخدمين داخل المنشأة'],
            ['name' => 'users.update', 'display_name' => 'تحديث مستخدم', 'module' => 'users', 'description' => 'تحديث اسم أو بريد المستخدم'],
            ['name' => 'users.disable', 'display_name' => 'تفعيل/تعطيل مستخدم', 'module' => 'users', 'description' => 'تفعيل المستخدمين أو تعطيلهم'],
            ['name' => 'users.assign_roles', 'display_name' => 'تعيين أدوار المستخدم', 'module' => 'users', 'description' => 'استبدال مجموعة أدوار المستخدم'],

            ['name' => 'roles.view', 'display_name' => 'عرض الأدوار', 'module' => 'roles', 'description' => 'عرض قائمة الأدوار وتفاصيلها'],
            ['name' => 'roles.create', 'display_name' => 'إنشاء دور', 'module' => 'roles', 'description' => 'إنشاء أدوار مخصصة'],
            ['name' => 'roles.update', 'display_name' => 'تحديث دور', 'module' => 'roles', 'description' => 'تحديث بيانات الدور أو تفعيله'],
            ['name' => 'roles.delete', 'display_name' => 'حذف دور', 'module' => 'roles', 'description' => 'حذف نهائي للأدوار المخصصة غير المستخدمة'],
            ['name' => 'roles.assign_permissions', 'display_name' => 'تعيين صلاحيات الدور', 'module' => 'roles', 'description' => 'استبدال مجموعة صلاحيات الدور'],

            ['name' => 'permissions.view', 'display_name' => 'عرض كتالوج الصلاحيات', 'module' => 'permissions', 'description' => 'قراءة كتالوج الصلاحيات العام'],

            ['name' => 'organization_units.view', 'display_name' => 'عرض الهيكل التنظيمي', 'module' => 'organization_units', 'description' => 'عرض شجرة الوحدات التنظيمية وتفاصيلها'],
            ['name' => 'organization_units.create', 'display_name' => 'إنشاء وحدة تنظيمية', 'module' => 'organization_units', 'description' => 'إنشاء وحدات تنظيمية'],
            ['name' => 'organization_units.update', 'display_name' => 'تحديث وحدة تنظيمية', 'module' => 'organization_units', 'description' => 'تحديث الوحدات أو نقلها أو تفعيلها/تعطيلها وتعيين مدير الوحدة'],
            ['name' => 'organization_units.delete', 'display_name' => 'حذف وحدة تنظيمية', 'module' => 'organization_units', 'description' => 'حذف نهائي لوحدات تنظيمية طرفية عند السماح'],

            ['name' => 'employees.view', 'display_name' => 'عرض الموظفين', 'module' => 'employees', 'description' => 'عرض قائمة الموظفين وتفاصيلهم'],
            ['name' => 'employees.create', 'display_name' => 'إنشاء موظف', 'module' => 'employees', 'description' => 'إنشاء سجلات موظفين'],
            ['name' => 'employees.update', 'display_name' => 'تحديث موظف', 'module' => 'employees', 'description' => 'تحديث الملف الشخصي أو التفعيل أو ربط/فك ربط مستخدم'],
            ['name' => 'employees.deactivate', 'display_name' => 'تعطيل موظف', 'module' => 'employees', 'description' => 'تعطيل الموظفين'],
            ['name' => 'employees.assign_supervisor', 'display_name' => 'تعيين المشرف المباشر', 'module' => 'employees', 'description' => 'تعيين المشرف المباشر للموظف أو إزالته'],

            ['name' => 'positions.view', 'display_name' => 'عرض المسميات الوظيفية', 'module' => 'positions', 'description' => 'عرض قائمة المسميات الوظيفية وتفاصيلها'],
            ['name' => 'positions.create', 'display_name' => 'إنشاء مسمى وظيفي', 'module' => 'positions', 'description' => 'إنشاء مسميات وظيفية'],
            ['name' => 'positions.update', 'display_name' => 'تحديث مسمى وظيفي', 'module' => 'positions', 'description' => 'تحديث المسميات أو تفعيلها أو تعطيلها'],
            ['name' => 'positions.delete', 'display_name' => 'حذف مسمى وظيفي', 'module' => 'positions', 'description' => 'حذف نهائي للمسميات غير المستخدمة'],

            ['name' => 'contracts.view', 'display_name' => 'عرض العقود', 'module' => 'contracts', 'description' => 'عرض العقود وتصنيفاتها'],
            ['name' => 'contracts.create', 'display_name' => 'إنشاء عقد', 'module' => 'contracts', 'description' => 'إنشاء عقود في حالة المسودة'],
            ['name' => 'contracts.update', 'display_name' => 'تحديث عقد', 'module' => 'contracts', 'description' => 'تحديث عقود المسودة وإدارة التصنيفات'],
            ['name' => 'contracts.review', 'display_name' => 'مراجعة عقد', 'module' => 'contracts', 'description' => 'إرسال العقد للمراجعة أو إعادته للمسودة'],
            ['name' => 'contracts.approve', 'display_name' => 'اعتماد عقد', 'module' => 'contracts', 'description' => 'اعتماد العقود قيد المراجعة'],
            ['name' => 'contracts.sign', 'display_name' => 'توقيع عقد', 'module' => 'contracts', 'description' => 'تسجيل شهادة توقيع العقد'],
            ['name' => 'contracts.execute', 'display_name' => 'تنفيذ عقد', 'module' => 'contracts', 'description' => 'بدء تنفيذ العقد'],
            ['name' => 'contracts.close', 'display_name' => 'إغلاق عقد', 'module' => 'contracts', 'description' => 'إغلاق العقود قيد التنفيذ'],
            ['name' => 'contracts.renew', 'display_name' => 'تجديد عقد', 'module' => 'contracts', 'description' => 'تجديد العقود قيد التنفيذ'],
            ['name' => 'contracts.cancel', 'display_name' => 'إلغاء عقد', 'module' => 'contracts', 'description' => 'إلغاء العقود قبل التوقيع'],
            ['name' => 'contracts.delete', 'display_name' => 'حذف عقد', 'module' => 'contracts', 'description' => 'حذف نهائي لعقود المسودة المؤهلة'],

            ['name' => 'meetings.view', 'display_name' => 'عرض الاجتماعات', 'module' => 'meetings', 'description' => 'عرض الاجتماعات والحضور وجدول الأعمال والمحضر والتوصيات'],
            ['name' => 'meetings.create', 'display_name' => 'إنشاء اجتماع', 'module' => 'meetings', 'description' => 'إنشاء اجتماعات في حالة المسودة'],
            ['name' => 'meetings.update', 'display_name' => 'تحديث اجتماع', 'module' => 'meetings', 'description' => 'تحديث الاجتماع أو جدولته/بدؤه/إكماله وإدارة جدول الأعمال وحذف المسودات المؤهلة'],
            ['name' => 'meetings.cancel', 'display_name' => 'إلغاء اجتماع', 'module' => 'meetings', 'description' => 'إلغاء الاجتماعات في المسودة أو المجدولة أو الجارية'],
            ['name' => 'meetings.manage_attendees', 'display_name' => 'إدارة حضور الاجتماع', 'module' => 'meetings', 'description' => 'إضافة الحضور أو إزالتهم وتحديث حالة الحضور'],
            ['name' => 'meetings.manage_minutes', 'display_name' => 'إدارة محضر الاجتماع', 'module' => 'meetings', 'description' => 'تحديث المحضر وإدارة التوصيات'],

            ['name' => 'decisions.view', 'display_name' => 'عرض القرارات', 'module' => 'decisions', 'description' => 'عرض القرارات وسجلها'],
            ['name' => 'decisions.create', 'display_name' => 'إنشاء قرار', 'module' => 'decisions', 'description' => 'إنشاء قرارات مستقلة أو مبنية على توصية'],
            ['name' => 'decisions.update', 'display_name' => 'تحديث قرار', 'module' => 'decisions', 'description' => 'تعديل قرارات المسودة وإرسالها أو إلغاؤها'],
            ['name' => 'decisions.approve', 'display_name' => 'اعتماد قرار', 'module' => 'decisions', 'description' => 'اعتماد القرارات أو إعادتها للمسودة'],
            ['name' => 'decisions.close', 'display_name' => 'إغلاق قرار', 'module' => 'decisions', 'description' => 'إغلاق القرارات المعتمدة'],
            ['name' => 'decisions.delete', 'display_name' => 'حذف قرار', 'module' => 'decisions', 'description' => 'حذف نهائي لقرارات المسودة غير المستخدمة'],

            ['name' => 'tasks.view', 'display_name' => 'عرض المهام', 'module' => 'tasks', 'description' => 'عرض المهام وسجلها'],
            ['name' => 'tasks.create', 'display_name' => 'إنشاء مهمة', 'module' => 'tasks', 'description' => 'إنشاء مهام مستقلة أو مرتبطة بقرار'],
            ['name' => 'tasks.update', 'display_name' => 'تحديث مهمة', 'module' => 'tasks', 'description' => 'تعديل محتوى المهمة في المسودة أو المعيَّنة'],
            ['name' => 'tasks.assign', 'display_name' => 'تعيين مهمة', 'module' => 'tasks', 'description' => 'تعيين منفّذ المهمة أو إعادة تعيينه'],
            ['name' => 'tasks.change_status', 'display_name' => 'تغيير حالة المهمة', 'module' => 'tasks', 'description' => 'بدء المهمة أو إلغاؤها وتحديث تقدمها'],
            ['name' => 'tasks.complete', 'display_name' => 'إكمال مهمة', 'module' => 'tasks', 'description' => 'إكمال المهام مع ملاحظات الإكمال'],
            ['name' => 'tasks.delete', 'display_name' => 'حذف مهمة', 'module' => 'tasks', 'description' => 'حذف نهائي لمهام المسودة غير المستخدمة'],

            ['name' => 'risks.view', 'display_name' => 'عرض المخاطر', 'module' => 'risks', 'description' => 'عرض قائمة المخاطر وتفاصيلها وخطط المعالجة'],
            ['name' => 'risks.create', 'display_name' => 'إنشاء خطر', 'module' => 'risks', 'description' => 'إنشاء خطر تشغيلي في حالة محددة'],
            ['name' => 'risks.update', 'display_name' => 'تحديث خطر', 'module' => 'risks', 'description' => 'تعديل بيانات الخطر غير المغلقة'],
            ['name' => 'risks.assess', 'display_name' => 'تقييم خطر', 'module' => 'risks', 'description' => 'تسجيل أو تحديث تقييم الاحتمال والأثر'],
            ['name' => 'risks.approve_assessment', 'display_name' => 'اعتماد تقييم خطر', 'module' => 'risks', 'description' => 'اعتماد تقييم الخطر وخطة المعالجة (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'risks.manage_treatment', 'display_name' => 'إدارة خطة معالجة خطر', 'module' => 'risks', 'description' => 'إنشاء أو استبدال خطة معالجة الخطر'],
            ['name' => 'risks.assign', 'display_name' => 'تعيين مسؤول خطر', 'module' => 'risks', 'description' => 'تعيين مالك المعالجة وبدء التنفيذ'],
            ['name' => 'risks.close', 'display_name' => 'إغلاق خطر', 'module' => 'risks', 'description' => 'إغلاق الخطر بنتيجة معتمدة'],
            ['name' => 'risks.delete', 'display_name' => 'حذف خطر', 'module' => 'risks', 'description' => 'حذف ناعم للأخطار في حالة محددة فقط'],

            ['name' => 'complaints.view', 'display_name' => 'عرض الشكاوى', 'module' => 'complaints', 'description' => 'عرض قائمة الشكاوى وتفاصيلها والملاحظات'],
            ['name' => 'complaints.create', 'display_name' => 'إنشاء شكوى', 'module' => 'complaints', 'description' => 'تسجيل شكوى تشغيلية جديدة (استقبال موظفين)'],
            ['name' => 'complaints.update', 'display_name' => 'تحديث شكوى', 'module' => 'complaints', 'description' => 'تعديل محتوى الشكوى وبدء المراجعة'],
            ['name' => 'complaints.assign', 'display_name' => 'تعيين شكوى', 'module' => 'complaints', 'description' => 'تعيين موظف مسؤول وبدء المعالجة'],
            ['name' => 'complaints.escalate', 'display_name' => 'تصعيد شكوى', 'module' => 'complaints', 'description' => 'تصعيد الشكوى إلى موظف آخر مع سبب'],
            ['name' => 'complaints.resolve', 'display_name' => 'حل شكوى', 'module' => 'complaints', 'description' => 'اقتراح حل الشكوى من الموظف المعيَّن'],
            ['name' => 'complaints.close', 'display_name' => 'إغلاق شكوى', 'module' => 'complaints', 'description' => 'إغلاق الشكوى المحلولة مع سبب (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'complaints.reopen', 'display_name' => 'إعادة فتح شكوى', 'module' => 'complaints', 'description' => 'إعادة فتح شكوى مغلقة مع سبب (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'complaints.add_note', 'display_name' => 'إضافة ملاحظة شكوى', 'module' => 'complaints', 'description' => 'إضافة ملاحظات متابعة غير قابلة للتعديل'],
            ['name' => 'complaints.delete', 'display_name' => 'حذف شكوى', 'module' => 'complaints', 'description' => 'حذف ناعم للشكاوى الجديدة غير المعينة فقط'],

            ['name' => 'documents.view', 'display_name' => 'عرض الوثائق', 'module' => 'documents', 'description' => 'عرض بيانات الوثائق الوصفية'],
            ['name' => 'documents.upload', 'display_name' => 'رفع مستند', 'module' => 'documents', 'description' => 'رفع الوثائق وربط اختياري أولي'],
            ['name' => 'documents.download', 'display_name' => 'تنزيل مستند', 'module' => 'documents', 'description' => 'تنزيل ملف المستند'],
            ['name' => 'documents.update', 'display_name' => 'تحديث مستند', 'module' => 'documents', 'description' => 'تحديث البيانات الوصفية والربط'],
            ['name' => 'documents.archive', 'display_name' => 'أرشفة/استعادة مستند', 'module' => 'documents', 'description' => 'أرشفة الوثائق واستعادتها'],
            ['name' => 'documents.delete', 'display_name' => 'حذف مستند', 'module' => 'documents', 'description' => 'حذف نهائي لبيانات المستند وملفه'],
            ['name' => 'documents.manage_categories', 'display_name' => 'إدارة تصنيفات الوثائق', 'module' => 'documents', 'description' => 'إنشاء وتحديث وحذف تصنيفات الوثائق'],

            ['name' => 'warehouses.view', 'display_name' => 'عرض المستودعات', 'module' => 'warehouses', 'description' => 'عرض قائمة المستودعات وتفاصيلها'],
            ['name' => 'warehouses.create', 'display_name' => 'إنشاء مستودع', 'module' => 'warehouses', 'description' => 'إنشاء مستودعات'],
            ['name' => 'warehouses.update', 'display_name' => 'تحديث مستودع', 'module' => 'warehouses', 'description' => 'تحديث المستودعات وتفعيلها أو تعطيلها'],
            ['name' => 'warehouses.delete', 'display_name' => 'حذف مستودع', 'module' => 'warehouses', 'description' => 'حذف نهائي للمستودعات غير المستخدمة'],

            ['name' => 'inventory.view', 'display_name' => 'عرض المخزون', 'module' => 'inventory', 'description' => 'عرض الأصناف والتصنيفات والأرصدة والحركات'],
            ['name' => 'inventory.manage_items', 'display_name' => 'إدارة أصناف المخزون', 'module' => 'inventory', 'description' => 'إدارة الأصناف والتصنيفات وتفعيلها أو تعطيلها'],
            ['name' => 'inventory.add', 'display_name' => 'إضافة مخزون', 'module' => 'inventory', 'description' => 'رصيد افتتاحي واستلام مخزون'],
            ['name' => 'inventory.issue', 'display_name' => 'صرف مخزون', 'module' => 'inventory', 'description' => 'صرف مخزون من المستودعات'],
            ['name' => 'inventory.return', 'display_name' => 'إرجاع مخزون', 'module' => 'inventory', 'description' => 'إرجاع مخزون إلى المستودعات'],
            ['name' => 'inventory.transfer', 'display_name' => 'تحويل مخزون', 'module' => 'inventory', 'description' => 'تحويل المخزون بين المستودعات'],
            ['name' => 'inventory.adjust', 'display_name' => 'تسوية مخزون', 'module' => 'inventory', 'description' => 'تسويات مخزون حساسة'],

            ['name' => 'assets.view', 'display_name' => 'عرض الأصول والعهد', 'module' => 'assets', 'description' => 'عرض الأصول والتصنيفات والعهد'],
            ['name' => 'assets.create', 'display_name' => 'تسجيل أصل', 'module' => 'assets', 'description' => 'تسجيل أصول جديدة'],
            ['name' => 'assets.update', 'display_name' => 'تحديث أصل', 'module' => 'assets', 'description' => 'تحديث بيانات الأصل أو التصنيفات أو الصيانة/الاستعادة'],
            ['name' => 'assets.delete', 'display_name' => 'حذف أصل', 'module' => 'assets', 'description' => 'حذف نهائي للأصول غير المستخدمة'],
            ['name' => 'assets.assign', 'display_name' => 'تسليم عهدة', 'module' => 'assets', 'description' => 'تسليم عهدة أصل'],
            ['name' => 'assets.return', 'display_name' => 'استلام عهدة', 'module' => 'assets', 'description' => 'استلام عهدة أصل'],
            ['name' => 'assets.retire', 'display_name' => 'استبعاد/فقد أصل', 'module' => 'assets', 'description' => 'استبعاد الأصل أو الإبلاغ عن فقده'],

            ['name' => 'seasons.view', 'display_name' => 'عرض المواسم', 'module' => 'seasons', 'description' => 'عرض مواسم الحج وفحص جاهزية الإغلاق'],
            ['name' => 'seasons.create', 'display_name' => 'إنشاء موسم', 'module' => 'seasons', 'description' => 'إنشاء موسم حج بحالة مسودة'],
            ['name' => 'seasons.update', 'display_name' => 'تحديث موسم', 'module' => 'seasons', 'description' => 'تحديث بيانات الموسم غير المغلق'],
            ['name' => 'seasons.delete', 'display_name' => 'حذف موسم', 'module' => 'seasons', 'description' => 'حذف موسم مسودة لم يُفعّل ولا يحتوي بيانات'],
            ['name' => 'seasons.activate', 'display_name' => 'تفعيل موسم', 'module' => 'seasons', 'description' => 'تفعيل موسم مسودة ليصبح الموسم النشط'],
            ['name' => 'seasons.close', 'display_name' => 'إغلاق موسم', 'module' => 'seasons', 'description' => 'إغلاق الموسم النشط بعد فحص الجاهزية'],
            ['name' => 'seasons.reopen', 'display_name' => 'إعادة فتح موسم مغلق', 'module' => 'seasons', 'description' => 'إعادة فتح استثنائية لموسم مغلق مع سبب إلزامي'],

            ['name' => 'pilgrims.view', 'display_name' => 'عرض الحجاج', 'module' => 'pilgrims', 'description' => 'عرض بيانات الحجاج ووثائق هوياتهم'],
            ['name' => 'pilgrims.create', 'display_name' => 'تسجيل حاج', 'module' => 'pilgrims', 'description' => 'تسجيل حاج جديد ولو بهوية غير مكتملة'],
            ['name' => 'pilgrims.update', 'display_name' => 'تحديث بيانات حاج', 'module' => 'pilgrims', 'description' => 'تصحيح بيانات الهوية الحالية للحاج'],
            ['name' => 'pilgrims.delete', 'display_name' => 'حذف حاج', 'module' => 'pilgrims', 'description' => 'حذف حاج لا يملك مشاركات موسمية'],
            ['name' => 'pilgrims.manage_identity_documents', 'display_name' => 'إدارة وثائق الهوية', 'module' => 'pilgrims', 'description' => 'إضافة وتعديل وحذف وثائق هوية الحاج'],
            ['name' => 'pilgrims.import', 'display_name' => 'استيراد الحجاج من Excel', 'module' => 'pilgrims', 'description' => 'استيراد شيت توزيع الحجاج على المشرفين وربطهم بموسم مختار'],

            ['name' => 'season_pilgrims.view', 'display_name' => 'عرض مشاركات الحجاج', 'module' => 'season_pilgrims', 'description' => 'عرض مشاركات الحجاج في الموسم ولقطات الهوية'],
            ['name' => 'season_pilgrims.register', 'display_name' => 'تسجيل حاج في الموسم', 'module' => 'season_pilgrims', 'description' => 'إضافة حاج إلى الموسم بحالة مسجل'],
            ['name' => 'season_pilgrims.activate', 'display_name' => 'تفعيل مشاركة حاج', 'module' => 'season_pilgrims', 'description' => 'تفعيل المشاركة وقفل لقطة الهوية'],
            ['name' => 'season_pilgrims.complete', 'display_name' => 'إكمال مشاركة حاج', 'module' => 'season_pilgrims', 'description' => 'إنهاء مشاركة الحاج في الموسم'],
            ['name' => 'season_pilgrims.cancel', 'display_name' => 'إلغاء مشاركة حاج', 'module' => 'season_pilgrims', 'description' => 'إلغاء المشاركة مع سبب إلزامي'],
            ['name' => 'season_pilgrims.delete', 'display_name' => 'حذف مشاركة خاطئة', 'module' => 'season_pilgrims', 'description' => 'حذف نهائي لمشاركة مسجلة بالخطأ ولم تُستخدم تشغيليًا'],
            ['name' => 'season_pilgrims.refresh_snapshot', 'display_name' => 'تحديث لقطة الهوية', 'module' => 'season_pilgrims', 'description' => 'تحديث لقطة الهوية الموسمية قبل التفعيل'],
            ['name' => 'season_pilgrims.correct_snapshot', 'display_name' => 'تصحيح لقطة هوية مقفلة', 'module' => 'season_pilgrims', 'description' => 'تصحيح تاريخي للقطة الهوية بعد قفلها مع سبب إلزامي'],
            ['name' => 'season_pilgrims.change_program', 'display_name' => 'تغيير برنامج الحاج', 'module' => 'season_pilgrims', 'description' => 'تعيين أو تغيير البرنامج الحالي للمشاركة'],

            ['name' => 'season_programs.view', 'display_name' => 'عرض برامج الموسم', 'module' => 'season_programs', 'description' => 'عرض برامج وباقات الموسم'],
            ['name' => 'season_programs.manage', 'display_name' => 'إدارة برامج الموسم', 'module' => 'season_programs', 'description' => 'إنشاء وتعديل وتفعيل وإيقاف برامج الموسم'],
            ['name' => 'season_programs.delete', 'display_name' => 'حذف برنامج', 'module' => 'season_programs', 'description' => 'حذف برنامج غير مستخدم'],

            ['name' => 'season_family_groups.view', 'display_name' => 'عرض مجموعات العائلات', 'module' => 'season_family_groups', 'description' => 'عرض مجموعات العائلات وأعضائها'],
            ['name' => 'season_family_groups.manage', 'display_name' => 'إدارة مجموعات العائلات', 'module' => 'season_family_groups', 'description' => 'إنشاء وتعديل وحذف مجموعات العائلات وتحديد العضو الرئيسي'],
            ['name' => 'season_family_groups.assign_members', 'display_name' => 'إدارة عضوية العائلات', 'module' => 'season_family_groups', 'description' => 'إضافة الحجاج إلى مجموعات العائلات ونقلهم وإزالتهم'],

            ['name' => 'season_pilgrim_groups.view', 'display_name' => 'عرض مجموعات الحجاج', 'module' => 'season_pilgrim_groups', 'description' => 'عرض مجموعات الحجاج وفرق الإشراف'],
            ['name' => 'season_pilgrim_groups.manage', 'display_name' => 'إدارة مجموعات الحجاج', 'module' => 'season_pilgrim_groups', 'description' => 'إنشاء وتعديل وحذف مجموعات الحجاج'],
            ['name' => 'season_pilgrim_groups.assign_members', 'display_name' => 'تعيين مجموعة الحاج', 'module' => 'season_pilgrim_groups', 'description' => 'تعيين مجموعة الحاج قبل تفعيل المشاركة'],
            ['name' => 'season_pilgrim_groups.manage_supervisors', 'display_name' => 'إدارة فريق الإشراف', 'module' => 'season_pilgrim_groups', 'description' => 'تعيين المشرف الرئيسي والمساعدين وإنهاء تكليفهم'],

            ['name' => 'season_templates.view', 'display_name' => 'عرض قوالب المواسم', 'module' => 'season_templates', 'description' => 'عرض مكتبة قوالب المواسم وتفاصيلها'],
            ['name' => 'season_templates.manage', 'display_name' => 'إدارة قوالب المواسم', 'module' => 'season_templates', 'description' => 'إنشاء قوالب المواسم وتعديلها واعتمادها وأرشفتها'],
            ['name' => 'season_copy.preview', 'display_name' => 'معاينة نسخ الموسم', 'module' => 'season_copy', 'description' => 'إنشاء معاينة إلزامية لنسخ بيانات مرجعية آمنة إلى موسم مسودة'],
            ['name' => 'season_copy.execute', 'display_name' => 'تنفيذ نسخ الموسم', 'module' => 'season_copy', 'description' => 'تنفيذ نسخ بيانات مرجعية آمنة بعد معاينة صالحة'],
            ['name' => 'season_copy.history', 'display_name' => 'سجل نسخ الموسم', 'module' => 'season_copy', 'description' => 'عرض سجل عمليات النسخ ونتائجها'],
            ['name' => 'season_reminders.view', 'display_name' => 'عرض تذكيرات الموسم', 'module' => 'season_reminders', 'description' => 'عرض قواعد تذكير الموسم وحالتها'],
            ['name' => 'season_reminders.manage', 'display_name' => 'إدارة تذكيرات الموسم', 'module' => 'season_reminders', 'description' => 'إنشاء قواعد تذكير الموسم وتعديلها وتفعيلها وإيقافها وأرشفتها'],

            ['name' => 'transportation.view', 'display_name' => 'عرض النقل', 'module' => 'transportation', 'description' => 'عرض نقاط النقل والمركبات والأسطول الموسمي والرحلات وكشوف الركاب والسجل التشغيلي'],
            ['name' => 'transportation.manage_registry', 'display_name' => 'إدارة سجل النقل', 'module' => 'transportation', 'description' => 'إدارة نقاط النقل والمركبات والسائقين الخارجيين وربط المركبة بأصل أو عقد'],
            ['name' => 'transportation.manage_season_fleet', 'display_name' => 'إدارة الأسطول الموسمي', 'module' => 'transportation', 'description' => 'إضافة المركبات إلى الموسم وتحديد السعة ومستوى الخدمة والطاقم الافتراضي'],
            ['name' => 'transportation.manage_entitlements', 'display_name' => 'إدارة استحقاقات النقل', 'module' => 'transportation', 'description' => 'تحديد استحقاق النقل لكل برنامج موسمي'],
            ['name' => 'transportation.manage_movements', 'display_name' => 'إدارة حركات النقل', 'module' => 'transportation', 'description' => 'إنشاء وتعديل وتخطيط وإلغاء الحركات وإنشاء رحلات المركبات'],
            ['name' => 'transportation.operate_runs', 'display_name' => 'تشغيل الرحلات', 'module' => 'transportation', 'description' => 'بدء وإنهاء الحركات وتشغيل الرحلات واستبدال المركبة والطاقم وتسجيل صعود ووصول الركاب'],
            ['name' => 'transportation.manage_manifest', 'display_name' => 'إدارة كشف الركاب', 'module' => 'transportation', 'description' => 'إضافة الركاب إلى الرحلات وإلغاء تعيينهم'],
            ['name' => 'transportation.override_entitlement', 'display_name' => 'تجاوز استحقاق النقل', 'module' => 'transportation', 'description' => 'تعيين راكب على مركبة لا تطابق استحقاق برنامجه مع ذكر السبب'],
            ['name' => 'transportation.correct_history', 'display_name' => 'تصحيح السجل التشغيلي', 'module' => 'transportation', 'description' => 'تسجيل أحداث بتاريخ سابق وتصحيح أوقات الأحداث التشغيلية مع ذكر السبب'],
            ['name' => 'transportation.resolve_reviews', 'display_name' => 'معالجة بنود المراجعة', 'module' => 'transportation', 'description' => 'إغلاق بنود المراجعة الناتجة عن إلغاء مشاركات الحجاج'],

            ['name' => 'accommodation.view', 'display_name' => 'عرض الإسكان', 'module' => 'accommodation', 'description' => 'عرض المنشآت والتخصيص الموسمي ومسودات التسكين ضمن النطاق الممنوح'],
            ['name' => 'accommodation.manage_facilities', 'display_name' => 'إدارة منشآت الإسكان', 'module' => 'accommodation', 'description' => 'إنشاء وتعديل المنشآت والمباني والوحدات والمواضع الثابتة'],
            ['name' => 'accommodation.manage_season_allocation', 'display_name' => 'إدارة تخصيص الموسم', 'module' => 'accommodation', 'description' => 'اختيار المنشآت والوحدات والمواضع للموسم وتخزين نمط التخصيص والسعة والجمهور'],
            ['name' => 'accommodation.draft', 'display_name' => 'إدارة مسودات التسكين', 'module' => 'accommodation', 'description' => 'إنشاء وتعديل وحذف مسودات التسكين دون حجز السعة'],
            ['name' => 'accommodation.confirm', 'display_name' => 'تأكيد التسكين', 'module' => 'accommodation', 'description' => 'تأكيد مسودات التسكين مع إنفاذ السعة ونطاق المنشأة'],
            ['name' => 'accommodation.arrive', 'display_name' => 'تسجيل وصول الإسكان', 'module' => 'accommodation', 'description' => 'تسجيل وصول الحاج للمنشأة دون تسجيل دخول'],
            ['name' => 'accommodation.check_in', 'display_name' => 'تسجيل دخول الإسكان', 'module' => 'accommodation', 'description' => 'تسجيل دخول الحاج إلى الوحدة أو الموضع'],
            ['name' => 'accommodation.check_out', 'display_name' => 'تسجيل خروج الإسكان', 'module' => 'accommodation', 'description' => 'تسجيل خروج الحاج بعد تسجيل الدخول'],
            ['name' => 'accommodation.relocate', 'display_name' => 'نقل التسكين', 'module' => 'accommodation', 'description' => 'نقل التسكين ذرياً مع حجز الوجهة وتحرير المصدر'],
            ['name' => 'accommodation.cancel_assignment', 'display_name' => 'إلغاء تسكين مؤكد', 'module' => 'accommodation', 'description' => 'إلغاء إقامة مؤكدة قبل تسجيل الدخول وتحرير السعة'],
            ['name' => 'accommodation.manage_scopes', 'display_name' => 'إدارة نطاقات الإسكان', 'module' => 'accommodation', 'description' => 'منح وإلغاء نطاق المنشأة ونطاق مشرف الموسم'],

            ['name' => 'suppliers.view', 'display_name' => 'عرض الموردين', 'module' => 'suppliers', 'description' => 'عرض الموردين وتصنيفاتهم (بدون بيانات بنكية)'],
            ['name' => 'suppliers.create', 'display_name' => 'إنشاء مورد', 'module' => 'suppliers', 'description' => 'إنشاء موردين في حالة مسودة'],
            ['name' => 'suppliers.update', 'display_name' => 'تحديث مورد', 'module' => 'suppliers', 'description' => 'تحديث الموردين وإدارة التصنيفات والتغطية وجهات الاتصال'],
            ['name' => 'suppliers.transition', 'display_name' => 'انتقال حالة المورد', 'module' => 'suppliers', 'description' => 'تغيير حالة دورة حياة المورد'],
            ['name' => 'suppliers.delete', 'display_name' => 'حذف مورد', 'module' => 'suppliers', 'description' => 'حذف نهائي لمسودات الموردين المؤهلة'],
            ['name' => 'suppliers.manage_documents', 'display_name' => 'إدارة مستندات تأهيل المورد', 'module' => 'suppliers', 'description' => 'ربط مستندات التأهيل والتحقق منها ورفضها واستبدالها'],
            ['name' => 'suppliers.manage_eligibility_config', 'display_name' => 'إدارة إعدادات التأهيل', 'module' => 'suppliers', 'description' => 'إنشاء وتعديل مسودات إصدارات متطلبات التأهيل'],
            ['name' => 'suppliers.approve_eligibility_config', 'display_name' => 'اعتماد إعدادات التأهيل', 'module' => 'suppliers', 'description' => 'اعتماد إصدار متطلبات التأهيل (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'suppliers.view_banking', 'display_name' => 'إظهار البيانات البنكية', 'module' => 'suppliers', 'description' => 'إظهار المعرفات البنكية عبر عملية مدققة فقط (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'suppliers.manage_banking', 'display_name' => 'إدارة الحسابات البنكية', 'module' => 'suppliers', 'description' => 'إنشاء وتعديل واعتماد أساسي وإلغاء الحسابات البنكية (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'suppliers.verify_banking', 'display_name' => 'التحقق من الحسابات البنكية', 'module' => 'suppliers', 'description' => 'تحقق أو رفض نسخة حساب بنكي معلّقة (صلاحية حساسة — تُمنح صراحةً فقط)'],

            ['name' => 'supplier_evaluations.view', 'display_name' => 'عرض تقييمات الموردين', 'module' => 'supplier_evaluations', 'description' => 'عرض التقييمات وحزم المعايير المنشورة'],
            ['name' => 'supplier_evaluations.prepare', 'display_name' => 'إعداد تقييمات الموردين', 'module' => 'supplier_evaluations', 'description' => 'إنشاء وتعديل وإرسال مسودات التقييم'],
            ['name' => 'supplier_evaluations.approve', 'display_name' => 'اعتماد تقييمات الموردين', 'module' => 'supplier_evaluations', 'description' => 'اعتماد أو رفض التقييمات المعلّقة (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'supplier_evaluations.manage_criteria', 'display_name' => 'إدارة معايير التقييم', 'module' => 'supplier_evaluations', 'description' => 'إنشاء وتعديل مسودات حزم معايير التقييم'],
            ['name' => 'supplier_evaluations.approve_criteria', 'display_name' => 'اعتماد معايير التقييم', 'module' => 'supplier_evaluations', 'description' => 'نشر حزمة معايير التقييم (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'supplier_evaluations.handle_appeal', 'display_name' => 'مراجعة اعتراضات التقييم', 'module' => 'supplier_evaluations', 'description' => 'قبول أو رفض اعتراضات التقييم (صلاحية حساسة — تُمنح صراحةً فقط)'],

            ['name' => 'purchase_requests.view', 'display_name' => 'عرض طلبات الشراء', 'module' => 'purchase_requests', 'description' => 'عرض قائمة وتفاصيل طلبات الشراء'],
            ['name' => 'purchase_requests.create', 'display_name' => 'إنشاء طلب شراء', 'module' => 'purchase_requests', 'description' => 'إنشاء مسودة طلب شراء'],
            ['name' => 'purchase_requests.update', 'display_name' => 'تعديل طلب شراء', 'module' => 'purchase_requests', 'description' => 'تعديل مسودة أو طلب مُعاد للمراجعة'],
            ['name' => 'purchase_requests.submit', 'display_name' => 'إرسال طلب شراء', 'module' => 'purchase_requests', 'description' => 'إرسال طلب الشراء إلى حالة submitted'],
            ['name' => 'purchase_requests.cancel', 'display_name' => 'إلغاء طلب شراء', 'module' => 'purchase_requests', 'description' => 'إلغاء طلب شراء غير معتمد'],
            ['name' => 'purchase_requests.verify_priority', 'display_name' => 'التحقق من أولوية طلب الشراء', 'module' => 'purchase_requests', 'description' => 'تأكيد الأولوية العاجلة أو الطارئة'],
            ['name' => 'purchase_requests.financial_review', 'display_name' => 'المراجعة المالية لطلب الشراء', 'module' => 'purchase_requests', 'description' => 'تسجيل مراجعة مالية على إصدار طلب الشراء (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.approve', 'display_name' => 'اعتماد طلب شراء', 'module' => 'purchase_requests', 'description' => 'اعتماد خطوات طلب الشراء ضمن سقف الصلاحية المالية (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.reject', 'display_name' => 'رفض طلب شراء', 'module' => 'purchase_requests', 'description' => 'رفض نهائي لطلب الشراء في خطوة اعتماد (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.return', 'display_name' => 'إعادة طلب شراء للمراجعة', 'module' => 'purchase_requests', 'description' => 'إعادة طلب الشراء للتعديل (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.cancel_approved', 'display_name' => 'إلغاء طلب شراء معتمد', 'module' => 'purchase_requests', 'description' => 'إلغاء طلب شراء بعد الاعتماد (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.manage_approval_config', 'display_name' => 'إدارة إعدادات اعتماد المشتريات', 'module' => 'purchase_requests', 'description' => 'إدارة مصفوفات الاعتماد وسقوف السلطة وسياسات SLA (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.manage_delegations', 'display_name' => 'إدارة تفويض اعتماد المشتريات', 'module' => 'purchase_requests', 'description' => 'إنشاء وإلغاء تفويضات الاعتماد (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_requests.consolidate_planning', 'display_name' => 'تجميع تخطيط طلبات الشراء', 'module' => 'purchase_requests', 'description' => 'إنشاء وإدارة مجموعات تخطيط الطلبات وربط طلبات الشراء المعتمدة'],
            ['name' => 'purchase_requests.view_control_reports', 'display_name' => 'عرض تقارير اعتماد المشتريات', 'module' => 'purchase_requests', 'description' => 'عرض وتصدير تقارير الرقابة على اعتماد طلبات الشراء'],

            ['name' => 'rfq.view', 'display_name' => 'عرض طلبات عروض الأسعار', 'module' => 'rfq', 'description' => 'عرض قائمة وتفاصيل طلبات عروض الأسعار'],
            ['name' => 'rfq.create', 'display_name' => 'إنشاء طلب عروض أسعار', 'module' => 'rfq', 'description' => 'إنشاء مسودة طلب عروض أسعار من طلب شراء معتمد'],
            ['name' => 'rfq.update', 'display_name' => 'تعديل طلب عروض أسعار', 'module' => 'rfq', 'description' => 'تعديل مسودة طلب عروض الأسعار وأسطره'],
            ['name' => 'rfq.publish', 'display_name' => 'نشر طلب عروض أسعار', 'module' => 'rfq', 'description' => 'نشر طلب عروض الأسعار وربط طلب الشراء بدورة المشتريات (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'rfq.cancel', 'display_name' => 'إلغاء طلب عروض أسعار', 'module' => 'rfq', 'description' => 'إلغاء طلب عروض أسعار قبل الترسية (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'rfq.invite', 'display_name' => 'دعوة موردين لطلب عروض أسعار', 'module' => 'rfq', 'description' => 'دعوة موردين نشطين مؤهلين إلى طلب عروض أسعار منشور'],
            ['name' => 'rfq.record_offer', 'display_name' => 'تسجيل عروض الموردين', 'module' => 'rfq', 'description' => 'إنشاء وتعديل وتقديم وسحب عروض الموردين على طلبات عروض الأسعار'],
            ['name' => 'rfq.select_supplier', 'display_name' => 'ترسية طلب عروض أسعار', 'module' => 'rfq', 'description' => 'اختيار المورد الفائز مع سبب الترسية (صلاحية حساسة — تُمنح صراحةً فقط)'],

            ['name' => 'purchase_orders.view', 'display_name' => 'عرض أوامر الشراء', 'module' => 'purchase_orders', 'description' => 'عرض قائمة وتفاصيل أوامر الشراء'],
            ['name' => 'purchase_orders.create', 'display_name' => 'إنشاء أمر شراء', 'module' => 'purchase_orders', 'description' => 'إنشاء مسودة أمر شراء من ترسية RFQ'],
            ['name' => 'purchase_orders.update', 'display_name' => 'تعديل أمر شراء', 'module' => 'purchase_orders', 'description' => 'تعديل مسودة أمر الشراء وربط العقد اختياريًا'],
            ['name' => 'purchase_orders.issue', 'display_name' => 'إصدار أمر شراء', 'module' => 'purchase_orders', 'description' => 'إصدار أمر الشراء للمورد (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_orders.cancel', 'display_name' => 'إلغاء أمر شراء', 'module' => 'purchase_orders', 'description' => 'إلغاء أمر شراء قبل أي استلام (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'purchase_orders.close', 'display_name' => 'إقفال أمر شراء', 'module' => 'purchase_orders', 'description' => 'إقفال دورة أمر الشراء أو الإقفال مع إلغاء المتبقي (صلاحية حساسة — تُمنح صراحةً فقط)'],

            ['name' => 'goods_receipts.view', 'display_name' => 'عرض سندات الاستلام', 'module' => 'goods_receipts', 'description' => 'عرض قائمة وتفاصيل سندات استلام المشتريات'],
            ['name' => 'goods_receipts.create', 'display_name' => 'إنشاء سند استلام', 'module' => 'goods_receipts', 'description' => 'إنشاء مسودة سند استلام مقابل أمر شراء صادر'],
            ['name' => 'goods_receipts.post', 'display_name' => 'ترحيل سند استلام', 'module' => 'goods_receipts', 'description' => 'ترحيل سند الاستلام وتحديث الكميات وترحيل المخزون (صلاحية حساسة — تُمنح صراحةً فقط)'],

            ['name' => 'geo_places.view', 'display_name' => 'عرض الأماكن الجغرافية', 'module' => 'geo_places', 'description' => 'قراءة دليل الأماكن الجغرافية الأساسي'],

            ['name' => 'season_projects.view', 'display_name' => 'عرض مشاريع الموسم', 'module' => 'season_projects', 'description' => 'عرض قائمة وتفاصيل مشاريع الموسم'],
            ['name' => 'season_projects.create', 'display_name' => 'إنشاء مشروع موسم', 'module' => 'season_projects', 'description' => 'إنشاء مسودة مشروع موسم'],
            ['name' => 'season_projects.update', 'display_name' => 'تعديل مشروع موسم', 'module' => 'season_projects', 'description' => 'تعديل بيانات المشروع وحذف المسودات'],
            ['name' => 'season_projects.activate', 'display_name' => 'تفعيل مشروع موسم', 'module' => 'season_projects', 'description' => 'تفعيل مسودة مشروع الموسم'],
            ['name' => 'season_projects.complete', 'display_name' => 'إكمال مشروع موسم', 'module' => 'season_projects', 'description' => 'إكمال مشروع نشط (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'season_projects.cancel', 'display_name' => 'إلغاء مشروع موسم', 'module' => 'season_projects', 'description' => 'إلغاء مشروع موسم (صلاحية حساسة — تُمنح صراحةً فقط)'],
            ['name' => 'season_projects.manage_phases', 'display_name' => 'إدارة مراحل مشروع الموسم', 'module' => 'season_projects', 'description' => 'إدارة مراحل المشروع'],
            ['name' => 'season_projects.manage_budget', 'display_name' => 'إدارة ميزانية مشروع الموسم', 'module' => 'season_projects', 'description' => 'تعيين ميزانية المشروع (E-Q13 — صريحة؛ ليست على قوالب تشغيلية عامة)'],
            ['name' => 'season_projects.link_po', 'display_name' => 'ربط أوامر شراء بمشروع الموسم', 'module' => 'season_projects', 'description' => 'ربط وفك ربط أوامر الشراء (E-Q13 — صريحة؛ ليست على قوالب تشغيلية عامة)'],
            ['name' => 'season_projects.reassign_owner', 'display_name' => 'إعادة تعيين مالك مشروع الموسم', 'module' => 'season_projects', 'description' => 'تغيير مالك المشروع النشط'],
            ['name' => 'season_projects.approve_progress_baseline', 'display_name' => 'اعتماد خط أساس تقدم المشروع', 'module' => 'season_projects', 'description' => 'اعتماد نسخ خط أساس التقدم المخطط (صلاحية حساسة — تُمنح صراحةً فقط؛ S10 U02)'],

            ['name' => 'audit_logs.view', 'display_name' => 'عرض سجل التدقيق', 'module' => 'audit_logs', 'description' => 'عرض سجلات تدقيق المنشأة'],

            ['name' => 'dashboard.view', 'display_name' => 'عرض لوحة التحكم', 'module' => 'dashboard', 'description' => 'الوصول إلى الصفحة الرئيسية بعد تسجيل الدخول'],
            ['name' => 'operational_kpis.view', 'display_name' => 'عرض المؤشرات التشغيلية', 'module' => 'operational_kpis', 'description' => 'الوصول إلى صفحة المؤشرات التشغيلية للموسم؛ تُعرض بطاقات كل مجال وفق صلاحية عرض ذلك المجال'],
            ['name' => 'executive_dashboard.view', 'display_name' => 'عرض لوحة التحكم التنفيذية', 'module' => 'executive_dashboard', 'description' => 'الوصول إلى لوحة التحكم التنفيذية؛ يتطلب أيضًا operational_kpis.view على مستوى الصفحة'],
            ['name' => 'executive_alerts.view', 'display_name' => 'عرض التنبيهات التنفيذية', 'module' => 'executive_alerts', 'description' => 'عرض تنبيهات لوحة التحكم التنفيذية (مسجّلة؛ لا واجهة في الشريحة الأولى)'],
            ['name' => 'executive_reports.view', 'display_name' => 'عرض التقارير التنفيذية', 'module' => 'executive_reports', 'description' => 'عرض وتصدير التقارير التنفيذية (مسجّلة؛ لا واجهة في الشريحة الأولى)'],
            ['name' => 'gps.map.view', 'display_name' => 'عرض خريطة المواقع', 'module' => 'gps', 'description' => 'عرض قسم الخريطة في اللوحة التنفيذية؛ بدون إحداثيات حية حتى بوابة التكامل'],
            ['name' => 'gps.providers.view', 'display_name' => 'عرض مزودي GPS', 'module' => 'gps', 'description' => 'عرض إعدادات مزودي GPS دون كشف الأسرار'],
            ['name' => 'gps.providers.manage', 'display_name' => 'إدارة مزودي GPS', 'module' => 'gps', 'description' => 'إضافة وتعديل وتمكين مزودي GPS واختبار الاتصال'],
            ['name' => 'gps.devices.manage', 'display_name' => 'إدارة أجهزة GPS', 'module' => 'gps', 'description' => 'ربط وفك وربط أجهزة GPS بالمركبات'],
            ['name' => 'tenant_settings.view', 'display_name' => 'عرض إعدادات المنشأة', 'module' => 'tenant_settings', 'description' => 'عرض إعدادات المنشأة'],
            ['name' => 'tenant_settings.update', 'display_name' => 'تحديث إعدادات المنشأة', 'module' => 'tenant_settings', 'description' => 'تحديث إعدادات المنشأة'],
            ['name' => 'phase3.features.view', 'display_name' => 'عرض أعلام تفعيل المرحلة الثالثة', 'module' => 'phase3_features', 'description' => 'عرض أعلام تفعيل وحدات المرحلة الثالثة'],
            ['name' => 'phase3.features.manage', 'display_name' => 'إدارة أعلام تفعيل المرحلة الثالثة', 'module' => 'phase3_features', 'description' => 'تمكين أو تعطيل أعلام المرحلة الثالثة دون تجاوز الصلاحيات'],
        ];
    }

    /**
     * Platform-only permissions (grantable via platform_roles only).
     * `platform_tenants.access_data` is catalogued for exceptional access but
     * has no MVP endpoints and is excluded from the default platform_super_admin role.
     *
     * @return list<array{name: string, display_name: string, module: string, description: string|null}>
     */
    public static function platformDefinitions(): array
    {
        return [
            ['name' => 'platform_tenants.view', 'display_name' => 'عرض سجل المنشآت', 'module' => 'platform_tenants', 'description' => 'عرض قائمة المنشآت وتفاصيلها في لوحة المنصة'],
            ['name' => 'platform_tenants.create', 'display_name' => 'إنشاء منشأة', 'module' => 'platform_tenants', 'description' => 'إنشاء منشأة جديدة مع مالكها'],
            ['name' => 'platform_tenants.update', 'display_name' => 'تحديث منشأة', 'module' => 'platform_tenants', 'description' => 'تحديث بيانات المنشأة التشغيلية (دون تغيير الرمز)'],
            ['name' => 'platform_tenants.activate', 'display_name' => 'تفعيل منشأة', 'module' => 'platform_tenants', 'description' => 'تفعيل منشأة معلّقة أو معلقة'],
            ['name' => 'platform_tenants.suspend', 'display_name' => 'تعليق منشأة', 'module' => 'platform_tenants', 'description' => 'تعليق منشأة نشطة مع سبب'],
            ['name' => 'platform_tenants.archive', 'display_name' => 'أرشفة منشأة', 'module' => 'platform_tenants', 'description' => 'أرشفة منشأة بشكل نهائي مع سبب'],
            ['name' => 'platform_tenants.access_data', 'display_name' => 'وصول استثنائي لبيانات المنشأة', 'module' => 'platform_tenants', 'description' => 'وصول قراءة استثنائي إلى بيانات منشأة عبر runAsTenant (بدون نقاط نهاية في MVP)'],
        ];
    }

    /**
     * Full catalog for synchronizer (tenant + platform).
     *
     * @return list<array{name: string, display_name: string, module: string, description: string|null}>
     */
    public static function allDefinitions(): array
    {
        return array_merge(self::definitions(), self::platformDefinitions());
    }

    /**
     * Tenant permission names only — used by default tenant role templates.
     *
     * @return list<string>
     */
    public static function allNames(): array
    {
        return array_column(self::definitions(), 'name');
    }

    /**
     * @return list<string>
     */
    public static function allPlatformNames(): array
    {
        return array_column(self::platformDefinitions(), 'name');
    }

    /**
     * Default platform_super_admin grants (excludes access_data).
     *
     * @return list<string>
     */
    public static function defaultPlatformSuperAdminPermissions(): array
    {
        return array_values(array_filter(
            self::allPlatformNames(),
            fn (string $name): bool => $name !== 'platform_tenants.access_data',
        ));
    }

    /**
     * Default system role templates → permission names.
     *
     * @return array<string, array{name: string, description: string|null, permissions: list<string>|'*'}>
     */
    public static function roleTemplates(): array
    {
        // Sensitive permissions are explicit-assignment only (never templated, incl. Tenant Owner).
        $sensitiveExplicitOnly = self::sensitiveExplicitOnlyPermissions();

        // S10 page/feature perms: catalogued but not auto-granted to any role template (Owner A0 rule).
        $s10ExplicitAssignmentOnly = [
            'executive_dashboard.view',
            'executive_alerts.view',
            'executive_reports.view',
            'gps.map.view',
            'gps.providers.view',
            'gps.providers.manage',
            'gps.devices.manage',
        ];

        $all = array_values(array_filter(
            self::allNames(),
            static fn (string $name): bool => ! str_starts_with($name, 'accommodation.')
                && ! self::isPlatformPermission($name)
                && ! in_array($name, $sensitiveExplicitOnly, true)
                && ! in_array($name, $s10ExplicitAssignmentOnly, true),
        ));

        return [
            'tenant_owner' => [
                'name' => 'مالك المنشأة',
                'description' => 'أعلى صلاحية داخل المنشأة',
                'permissions' => $all,
            ],
            'general_manager' => [
                'name' => 'المدير العام',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'operational_kpis.view',
                    'users.view',
                    'roles.view',
                    'permissions.view',
                    'tenant_settings.view',
                    'audit_logs.view',
                    'organization_units.view',
                    'organization_units.create',
                    'organization_units.update',
                    'organization_units.delete',
                    'employees.view',
                    'employees.create',
                    'employees.update',
                    'employees.deactivate',
                    'employees.assign_supervisor',
                    'positions.view',
                    'positions.create',
                    'positions.update',
                    'positions.delete',
                    'contracts.view',
                    'contracts.create',
                    'contracts.update',
                    'contracts.review',
                    'contracts.approve',
                    'contracts.sign',
                    'contracts.execute',
                    'contracts.close',
                    'contracts.renew',
                    'contracts.cancel',
                    'contracts.delete',
                    'suppliers.view',
                    'suppliers.create',
                    'suppliers.update',
                    'suppliers.transition',
                    'suppliers.delete',
                    'suppliers.manage_documents',
                    'suppliers.manage_eligibility_config',
                    'supplier_evaluations.view',
                    'supplier_evaluations.prepare',
                    'supplier_evaluations.manage_criteria',
                    'purchase_requests.view',
                    'purchase_requests.create',
                    'purchase_requests.update',
                    'purchase_requests.submit',
                    'purchase_requests.cancel',
                    'purchase_requests.verify_priority',
                    'purchase_requests.consolidate_planning',
                    'purchase_requests.view_control_reports',
                    'rfq.view',
                    'rfq.create',
                    'rfq.update',
                    'rfq.invite',
                    'rfq.record_offer',
                    'purchase_orders.view',
                    'purchase_orders.create',
                    'purchase_orders.update',
                    'goods_receipts.view',
                    'goods_receipts.create',
                    'geo_places.view',
                    'meetings.view',
                    'meetings.create',
                    'meetings.update',
                    'meetings.cancel',
                    'meetings.manage_attendees',
                    'meetings.manage_minutes',
                    'decisions.view',
                    'decisions.create',
                    'decisions.update',
                    'decisions.approve',
                    'decisions.close',
                    'decisions.delete',
                    'tasks.view',
                    'tasks.create',
                    'tasks.update',
                    'tasks.assign',
                    'tasks.change_status',
                    'tasks.complete',
                    'tasks.delete',
                    'documents.view',
                    'documents.upload',
                    'documents.download',
                    'documents.update',
                    'documents.archive',
                    'documents.delete',
                    'documents.manage_categories',
                    'warehouses.view',
                    'warehouses.create',
                    'warehouses.update',
                    'warehouses.delete',
                    'inventory.view',
                    'inventory.manage_items',
                    'inventory.add',
                    'inventory.issue',
                    'inventory.return',
                    'inventory.transfer',
                    'inventory.adjust',
                    'assets.view',
                    'assets.create',
                    'assets.update',
                    'assets.delete',
                    'assets.assign',
                    'assets.return',
                    'assets.retire',
                    'season_templates.view',
                    'season_templates.manage',
                    'season_copy.preview',
                    'season_copy.execute',
                    'season_copy.history',
                    'season_reminders.view',
                    'season_reminders.manage',
                ],
            ],
            'department_manager' => [
                'name' => 'مدير الإدارة',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'users.view',
                    'organization_units.view',
                    'employees.view',
                    'employees.update',
                    'employees.assign_supervisor',
                    'positions.view',
                    'contracts.view',
                    'contracts.create',
                    'contracts.update',
                    'contracts.review',
                    'suppliers.view',
                    'suppliers.create',
                    'suppliers.update',
                    'suppliers.transition',
                    'supplier_evaluations.view',
                    'geo_places.view',
                    'meetings.view',
                    'meetings.create',
                    'meetings.update',
                    'meetings.manage_attendees',
                    'meetings.manage_minutes',
                    'decisions.view',
                    'decisions.create',
                    'decisions.update',
                    'decisions.delete',
                    'tasks.view',
                    'tasks.create',
                    'tasks.update',
                    'tasks.assign',
                    'tasks.change_status',
                    'tasks.complete',
                    'tasks.delete',
                    'documents.view',
                    'documents.upload',
                    'documents.download',
                    'documents.update',
                    'documents.archive',
                    'documents.manage_categories',
                    'warehouses.view',
                    'warehouses.create',
                    'warehouses.update',
                    'inventory.view',
                    'inventory.manage_items',
                    'inventory.add',
                    'inventory.issue',
                    'inventory.return',
                    'inventory.transfer',
                    'assets.view',
                    'assets.create',
                    'assets.update',
                    'assets.assign',
                    'assets.return',
                ],
            ],
            'supervisor' => [
                'name' => 'المشرف',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'employees.view',
                    'tasks.view',
                    'documents.view',
                    'documents.download',
                    'warehouses.view',
                    'inventory.view',
                    'assets.view',
                    'season_templates.view',
                ],
            ],
            'employee' => [
                'name' => 'الموظف',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'tasks.view',
                    'documents.view',
                    'documents.download',
                    'assets.view',
                ],
            ],
            'auditor' => [
                'name' => 'المراجع / المدقق',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'audit_logs.view',
                    'users.view',
                    'roles.view',
                    'permissions.view',
                    'employees.view',
                    'positions.view',
                    'contracts.view',
                    'suppliers.view',
                    'supplier_evaluations.view',
                    'purchase_requests.view',
                    'purchase_requests.view_control_reports',
                    'rfq.view',
                    'purchase_orders.view',
                    'goods_receipts.view',
                    'geo_places.view',
                    'meetings.view',
                    'decisions.view',
                    'tasks.view',
                    'documents.view',
                    'documents.download',
                    'warehouses.view',
                    'inventory.view',
                    'assets.view',
                ],
            ],
            'procurement_officer' => [
                'name' => 'ضابط المشتريات',
                'description' => null,
                'permissions' => [
                    'dashboard.view',
                    'suppliers.view',
                    'suppliers.create',
                    'suppliers.update',
                    'suppliers.transition',
                    'suppliers.manage_documents',
                    'suppliers.manage_eligibility_config',
                    'supplier_evaluations.view',
                    'supplier_evaluations.prepare',
                    'purchase_requests.view',
                    'purchase_requests.consolidate_planning',
                    'purchase_requests.verify_priority',
                    'rfq.view',
                    'rfq.create',
                    'rfq.update',
                    'rfq.invite',
                    'rfq.record_offer',
                    'purchase_orders.view',
                    'purchase_orders.create',
                    'purchase_orders.update',
                    'goods_receipts.view',
                    'goods_receipts.create',
                    'geo_places.view',
                ],
            ],
            'read_only' => [
                'name' => 'مستخدم اطلاع فقط',
                'description' => null,
                'permissions' => ['dashboard.view'],
            ],
        ];
    }

    /**
     * Sensitive permissions that must never be seeded into default role templates
     * (S04 II-A control C6). Granted only by explicit role assignment.
     *
     * @return list<string>
     */
    public static function sensitiveExplicitOnlyPermissions(): array
    {
        return [
            'suppliers.approve_eligibility_config',
            'suppliers.view_banking',
            'suppliers.manage_banking',
            'suppliers.verify_banking',
            'supplier_evaluations.approve_criteria',
            'supplier_evaluations.approve',
            'supplier_evaluations.handle_appeal',
            'purchase_requests.financial_review',
            'purchase_requests.approve',
            'purchase_requests.reject',
            'purchase_requests.return',
            'purchase_requests.cancel_approved',
            'purchase_requests.manage_approval_config',
            'purchase_requests.manage_delegations',
            'rfq.publish',
            'rfq.cancel',
            'rfq.select_supplier',
            'purchase_orders.issue',
            'purchase_orders.cancel',
            'purchase_orders.close',
            'goods_receipts.post',
            // S06 — complete/cancel remain explicit-only.
            // F-Q03 = A: manage_budget + link_po granted to tenant_owner via non-sensitive catalog path.
            'season_projects.complete',
            'season_projects.cancel',
            // S10 U02 — baseline approval never auto-granted.
            'season_projects.approve_progress_baseline',
            // S07 — sensitive explicit-only.
            'risks.approve_assessment',
            'complaints.close',
            'complaints.reopen',
        ];
    }

    public static function isPlatformPermission(string $name): bool
    {
        return str_starts_with($name, 'platform_tenants.');
    }

    /**
     * High-risk permissions for UI warnings.
     *
     * @return list<string>
     */
    public static function highRiskPermissions(): array
    {
        return [
            'users.assign_roles',
            'roles.assign_permissions',
            'users.disable',
            'tenant_settings.update',
            'inventory.adjust',
            'assets.retire',
            'seasons.delete',
            'seasons.close',
            'seasons.reopen',
            'pilgrims.delete',
            'season_pilgrims.cancel',
            'season_pilgrims.delete',
            'season_pilgrims.correct_snapshot',
            'season_programs.delete',
            'transportation.override_entitlement',
            'transportation.correct_history',
            'suppliers.approve_eligibility_config',
            'suppliers.view_banking',
            'suppliers.manage_banking',
            'suppliers.verify_banking',
            'supplier_evaluations.approve_criteria',
            'supplier_evaluations.approve',
            'supplier_evaluations.handle_appeal',
            'purchase_requests.financial_review',
            'purchase_requests.approve',
            'purchase_requests.reject',
            'purchase_requests.return',
            'purchase_requests.cancel_approved',
            'purchase_requests.manage_approval_config',
            'purchase_requests.manage_delegations',
            'rfq.publish',
            'rfq.cancel',
            'rfq.select_supplier',
            'purchase_orders.issue',
            'purchase_orders.cancel',
            'purchase_orders.close',
            'goods_receipts.post',
        ];
    }
}
