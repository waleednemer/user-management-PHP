<?php
// views/edit.php
$errors = $errors ?? [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المستخدم</title>
    <!-- نفس الـ style الموجود في create.php -->
</head>
<body>
    <div class="form-container">
        <h1>✏️ تعديل المستخدم</h1>
        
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
        
        <form action="index.php?action=update&id=<?php echo $user->getId(); ?>" method="POST">
            <div class="form-group">
                <label for="name">الاسم الكامل *</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($user->getName()); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">البريد الإلكتروني *</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user->getEmail()); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo htmlspecialchars($user->getPhone()); ?>">
            </div>
            
            <div class="form-group">
                <label for="role">الدور</label>
                <select id="role" name="role">
                    <option value="user" <?php echo $user->getRole() == 'user' ? 'selected' : ''; ?>>مستخدم</option>
                    <option value="admin" <?php echo $user->getRole() == 'admin' ? 'selected' : ''; ?>>مدير</option>
                    <option value="editor" <?php echo $user->getRole() == 'editor' ? 'selected' : ''; ?>>محرر</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 تحديث</button>
                <a href="index.php?action=index" class="btn btn-secondary">↩️ رجوع</a>
            </div>
        </form>
    </div>
</body>
</html>