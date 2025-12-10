<?php
// views/create.php
$errors = $errors ?? [];// تهيئة مصفوفة الأخطاء
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة مستخدم جديد</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
               background: #f8f9fa; padding: 50px; }
        .form-container { max-width: 600px; margin: auto; background: white; 
                         padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h1 { color: #007bff; margin-bottom: 30px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #495057; font-weight: 500; }
        input, select { width: 100%; padding: 12px; border: 2px solid #ced4da; 
                       border-radius: 6px; font-size: 16px; }
        input:focus, select:focus { border-color: #007bff; outline: none; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
        .btn { padding: 12px 30px; border: none; border-radius: 6px; 
               cursor: pointer; font-size: 16px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .form-actions { display: flex; gap: 10px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>➕ إضافة مستخدم جديد</h1>
        
        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; 
                        border-radius: 6px; margin-bottom: 20px;">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="index.php?action=create" method="POST">
            <div class="form-group">
                <label for="name">الاسم الكامل *</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo $_POST['name'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">البريد الإلكتروني *</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo $_POST['email'] ?? ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo $_POST['phone'] ?? ''; ?>" 
                       placeholder="مثال: 0512345678">
            </div>
            
            <div class="form-group">
                <label for="role">الدور</label>
                <select id="role" name="role">
                    <option value="user" <?php echo ($_POST['role'] ?? 'user') == 'user' ? 'selected' : ''; ?>>مستخدم</option>
                    <option value="admin" <?php echo ($_POST['role'] ?? '') == 'admin' ? 'selected' : ''; ?>>مدير</option>
                    <option value="editor" <?php echo ($_POST['role'] ?? '') == 'editor' ? 'selected' : ''; ?>>محرر</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 حفظ</button>
                <a href="index.php?action=index" class="btn btn-secondary">↩️ رجوع</a>
            </div>
        </form>
    </div>
</body>
</html>