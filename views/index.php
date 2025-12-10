<?php
// views/index.php

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين</title>
    <style>
        * { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; 
                     padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; 
                  margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #007bff; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; 
               text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { padding: 15px; text-align: right; border-bottom: 1px solid #dee2e6; }
        .table th { background: #007bff; color: white; }
        .table tr:hover { background: #f8f9fa; }
        .search-box { padding: 10px; width: 300px; border: 2px solid #007bff; 
                      border-radius: 6px; font-size: 16px; }
        .role-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .admin { background: #dc3545; color: white; }
        .user { background: #28a745; color: white; }
        .editor { background: #ffc107; color: #212529; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 إدارة المستخدمين</h1>
            <a href="index.php?action=create" class="btn btn-primary">➕ إضافة مستخدم جديد</a>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']);
                ?>
            </div>
        <?php endif; ?>
        
        <form action="index.php?action=search" method="GET" style="margin-bottom: 20px;">
            <input type="hidden" name="action" value="search">
            <input type="text" name="q" class="search-box" placeholder="🔍 ابحث بالاسم أو البريد..." 
                   value="<?php echo $_GET['q'] ?? ''; ?>">
            <button type="submit" class="btn btn-primary">بحث</button>
            <a href="index.php?action=index" class="btn btn-warning">عرض الكل</a>
        </form>
        
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>الدور</th>
                    <th>تاريخ الإضافة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">
                            📭 لا يوجد مستخدمين مضافين بعد
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user->getId(); ?></td>
                        <td><?php echo htmlspecialchars($user->getName()); ?></td>
                        <td><?php echo htmlspecialchars($user->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($user->getPhone()); ?></td>
                        <td>
                            <span class="role-badge <?php echo $user->getRole(); ?>">
                                <?php echo $user->getRole(); ?>
                            </span>
                        </td>
                        <td><?php echo $user->getCreatedAt(); ?></td>
                        <td>
                            <a href="index.php?action=edit&id=<?php echo $user->getId(); ?>" 
                               class="btn btn-success">✏️ تعديل</a>
                            <a href="index.php?action=delete&id=<?php echo $user->getId(); ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑️ حذف</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div style="text-align: center; margin-top: 30px; color: #666;">
            <p>عدد المستخدمين: <strong><?php echo count($users); ?></strong></p>
            <p>💾 البيانات مخزنة في ملف JSON</p>
        </div>
    </div>
</body>
</html>