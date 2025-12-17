/*
 * ملف JavaScript مخصص لنظام إدارة الحضور والإجازات
 *
 * يمكن إضافة وظائف JavaScript هنا، مثل التحقق من النماذج أو التفاعلات الديناميكية.
 */

document.addEventListener('DOMContentLoaded', function() {
    // مثال: إخفاء رسائل التنبيه بعد 5 ثوانٍ
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            new bootstrap.Alert(alert).close();
        }, 5000);
    });
});
