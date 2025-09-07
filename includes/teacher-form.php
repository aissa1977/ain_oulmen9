<div id="teacherForm" class="form-container">
    <div class="form-header">
        <h2>📝 نموذج بيانات الأساتذة الشخصية</h2>
        <p>الرجاء ملء جميع الحقول المطلوبة بدقة للحفاظ على سجلات محدثة ودقيقة</p>
    </div>
    
    <form id="dataForm">
        <input type="hidden" name="form_type" value="teacher">
        
        <div class="form-grid">
            <div class="form-group">
                <label>اللقب <span class="required">*</span></label>
                <input type="text" id="lastName" name="lastName" required>
            </div>
            <div class="form-group">
                <label>الاسم <span class="required">*</span></label>
                <input type="text" id="firstName" name="firstName" required>
            </div>
            <div class="form-group">
                <label>تاريخ الميلاد <span class="required">*</span></label>
                <input type="date" id="birthDate" name="birthDate" required>
            </div>
            <div class="form-group">
                <label>مكان الميلاد <span class="required">*</span></label>
                <input type="text" id="birthPlace" name="birthPlace" required>
            </div>
            <div class="form-group">
                <label>الحالة العائلية <span class="required">*</span></label>
                <select id="maritalStatus" name="maritalStatus" required>
                    <option value="">اختر الحالة العائلية</option>
                    <option value="أعزب">أعزب</option>
                    <option value="متزوج">متزوج</option>
                    <option value="مطلق">مطلق</option>
                    <option value="أرمل">أرمل</option>
                </select>
            </div>
            <div class="form-group">
                <label>عدد الأولاد</label>
                <input type="number" id="childrenCount" name="childrenCount" min="0" value="0">
            </div>
            <div class="form-group">
                <label>المؤهل العلمي <span class="required">*</span></label>
                <input type="text" id="qualification" name="qualification" required>
            </div>
            <div class="form-group">
                <label>الصفة <span class="required">*</span></label>
                <input type="text" id="position" name="position" required>
            </div>
            <div class="form-group">
                <label>تاريخ الانخراط في السلك <span class="required">*</span></label>
                <input type="date" id="employmentDate" name="employmentDate" required>
            </div>
            <div class="form-group">
                <label>تاريخ آخر تفتيش</label>
                <input type="date" id="lastInspection" name="lastInspection">
            </div>
            <div class="form-group">
                <label>النقطة (من 20)</label>
                <input type="number" id="score" name="score" step="0.01" min="0" max="20">
            </div>
            <div class="form-group">
                <label>الدرجة</label>
                <input type="text" id="grade" name="grade">
            </div>
            <div class="form-group">
                <label>تاريخ الدرجة</label>
                <input type="date" id="gradeDate" name="gradeDate">
            </div>
            <div class="form-group">
                <label>الفوج المسند <span class="required">*</span></label>
                <input type="text" id="assignedGroup" name="assignedGroup" required>
            </div>
            <div class="form-group">
                <label>رقم الهاتف <span class="required">*</span></label>
                <input type="tel" id="phoneNumber" name="phoneNumber" required value="0771885953">
            </div>
            <div class="form-group">
                <label>المدرسة الحالية</label>
                <input type="text" id="currentSchool" name="currentSchool">
            </div>
            <div class="form-group">
                <label>المدرسة السابقة</label>
                <input type="text" id="previousSchool" name="previousSchool">
            </div>
            <div class="form-group">
                <label>المقاطعة السابقة</label>
                <input type="text" id="previousDistrict" name="previousDistrict">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-success btn-large">
                <i class="fas fa-save"></i> حفظ البيانات
            </button>
            <button type="button" class="btn btn-primary btn-large" onclick="printForm()">
                <i class="fas fa-print"></i> طباعة النموذج
            </button>
            <button type="button" class="btn btn-secondary btn-large" onclick="showMainPage()">
                <i class="fas fa-times"></i> إلغاء
            </button>
        </div>
    </form>
</div>

<script>
// معالجة نموذج الأساتذة
document.getElementById('dataForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<div class="loading"></div> جاري الحفظ...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('process.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            document.getElementById('successModal').style.display = 'flex';
            e.target.reset();
        } else {
            alert(result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('حدث خطأ أثناء الاتصال بالخادم');
    }
    
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
});

// دالة الطباعة
function printForm() {
    window.print();
}
</script>