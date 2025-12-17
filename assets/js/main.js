/**
 * ملف JavaScript مخصص
 * نظام إدارة الحضور والانصراف الإلكتروني
 */

// دالة لعرض الرسالة المؤقتة
function showMessage(type, message, duration = 3000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed bottom-0 end-0 m-3`;
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, duration);
}

// دالة للتحقق من صحة النموذج
function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// دالة لتأكيد الحذف
function confirmDelete(message = 'هل أنت متأكد من حذف هذا العنصر؟') {
    return confirm(message);
}

// دالة للتحقق من تطابق كلمات المرور
function checkPasswordMatch(password, confirmPassword, elementId) {
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    if (password === confirmPassword && password !== '') {
        element.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i> <small>متطابقة</small>';
        element.style.color = 'green';
    } else if (confirmPassword !== '') {
        element.innerHTML = '<i class="bi bi-x-circle-fill text-danger"></i> <small>غير متطابقة</small>';
        element.style.color = 'red';
    } else {
        element.innerHTML = '';
    }
}

// دالة لعرض الصورة المختارة
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// دالة لإعادة توجيه الصفحة
function redirectTo(url, delay = 0) {
    if (delay > 0) {
        setTimeout(() => {
            window.location.href = url;
        }, delay);
    } else {
        window.location.href = url;
    }
}

// دالة لعرض الرسالة المؤقتة
function showToast(type, message, duration = 3000) {
    const toastContainer = document.createElement('div');
    toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    toastContainer.innerHTML = `
        <div class="toast align-items-center text-white bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    document.body.appendChild(toastContainer);
    
    const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'), {
        autohide: true,
        delay: duration
    });
    
    toast.show();
    
    setTimeout(() => {
        toastContainer.remove();
    }, duration);
}

// دالة للتحقق من صلاحية كلمة المرور
function validatePassword(password) {
    const minLength = 6;
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumbers = /[0-9]/.test(password);
    const hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    
    const strength = {
        score: 0,
        message: ''
    };
    
    if (password.length >= minLength) strength.score++;
    if (hasUpperCase) strength.score++;
    if (hasLowerCase) strength.score++;
    if (hasNumbers) strength.score++;
    if (hasSpecialChars) strength.score++;
    
    if (strength.score === 5) {
        strength.message = 'قوية جداً';
    } else if (strength.score >= 3) {
        strength.message = 'قوية';
    } else if (strength.score >= 2) {
        strength.message = 'متوسطة';
    } else {
        strength.message = 'ضعيفة';
    }
    
    return strength;
}

// دالة لعرض تقدم كلمة المرور
function showPasswordStrength(password, elementId) {
    const strength = validatePassword(password);
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    element.innerHTML = `
        <div class="progress" style="height: 8px;">
            <div class="progress-bar" role="progressbar" style="width: ${strength.score * 20}%;"></div>
        </div>
        <small class="text-${strength.score === 5 ? 'success' : strength.score >= 3 ? 'warning' : 'danger'} mt-2">
            قوة كلمة المرور: ${strength.message}
        </small>
    `;
}

// دالة لإظهار الرسالة المؤقتة
function showTemporaryMessage(message, type = 'success', duration = 3000) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
    messageDiv.style.zIndex = '9999';
    messageDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(messageDiv);
    
    setTimeout(() => {
        messageDiv.remove();
    }, duration);
}

// دالة للتحقق من صلاحية رقم الموظف
function isValidEmployeeId(employeeId) {
    const regex = /^EMP\d{3,}$/;
    return regex.test(employeeId);
}

// دالة للتحقق من صلاحية رقم القسم
function isValidDepartmentId(departmentId) {
    return departmentId > 0;
}

// دالة للتحقق من صلاحية التاريخ
function isValidDate(dateString) {
    const date = new Date(dateString);
    return date instanceof Date && !isNaN(date);
}

// دالة للتحقق من صلاحية الوقت
function isValidTime(timeString) {
    const regex = /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/;
    return regex.test(timeString);
}

// دالة للتحقق من صلاحية البريد الإلكتروني
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// دالة للتحقق من صلاحية رقم الهاتف
function isValidPhone(phone) {
    const regex = /^05[0-9]{8}$/;
    return regex.test(phone);
}

// دالة لحساب عدد الأيام
function calculateDays(startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays + 1;
}

// دالة لتنسيق التاريخ
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('ar-SA', options);
}

// دالة للتحقق من تاريخ البداية والانتهاء
function validateDateRange(startDate, endDate) {
    const start = new Date(startDate);
    const end = new Date(endDate);
    
    if (end < start) {
        return false;
    }
    
    return true;
}

// دالة لعرض الرسالة المؤقتة مع زر إعادة توجيه
function showRedirectMessage(message, url, duration = 3000) {
    showTemporaryMessage(message, 'success', duration);
    setTimeout(() => {
        window.location.href = url;
    }, duration);
}

// دالة لعرض الرسالة المؤقتة مع زر إعادة تحميل الصفحة
function showReloadMessage(message, duration = 3000) {
    showTemporaryMessage(message, 'success', duration);
    setTimeout(() => {
        location.reload();
    }, duration);
}

// دالة لتحميل البيانات باستخدام AJAX
async function loadData(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    };
    
    if (data) {
        options.body = JSON.stringify(data);
    }
    
    const response = await fetch(url, options);
    return await response.json();
}

// دالة لعرض الرسالة المؤقتة
function showLoading(message = 'جاري التحميل...') {
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading-overlay';
    loadingDiv.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    loadingDiv.innerHTML = `
        <div style="background: white; padding: 30px; border-radius: 10px; text-align: center;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
            <p style="margin-top: 20px; font-weight: 500;">${message}</p>
        </div>
    `;
    document.body.appendChild(loadingDiv);
}

// دالة لإخفاء الرسالة
function hideLoading() {
    const loadingDiv = document.getElementById('loading-overlay');
    if (loadingDiv) {
        loadingDiv.remove();
    }
}

// دالة لتحميل البيانات مع عرض الرسالة
async function loadDataWithLoading(url, message = 'جاري التحميل...') {
    showLoading(message);
    try {
        const data = await loadData(url);
        hideLoading();
        return data;
    } catch (error) {
        hideLoading();
        showToast('danger', 'حدث خطأ أثناء تحميل البيانات');
        throw error;
    }
}

// دالة لحفظ البيانات مع عرض الرسالة
async function saveDataWithLoading(url, data, message = 'جاري الحفظ...') {
    showLoading(message);
    try {
        const result = await loadData(url, 'POST', data);
        hideLoading();
        return result;
    } catch (error) {
        hideLoading();
        showToast('danger', 'حدث خطأ أثناء حفظ البيانات');
        throw error;
    }
}

// دالة لحذف البيانات مع عرض الرسالة
async function deleteDataWithLoading(url, message = 'جاري الحذف...') {
    if (!confirmDelete()) {
        return false;
    }
    
    showLoading(message);
    try {
        const result = await loadData(url, 'DELETE');
        hideLoading();
        return result;
    } catch (error) {
        hideLoading();
        showToast('danger', 'حدث خطأ أثناء الحذف');
        throw error;
    }
}
