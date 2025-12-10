<?php
// index.php
require_once 'services/JsonDB.php';// تضمين خدمة قاعدة البيانات
require_once 'models/User.php';// تضمين نموذج المستخدم
require_once 'controllers/UserController.php';// تضمين المتحكم في المستخدمين


// بدء الجلسة
session_start();

// إنشاء المتحكم
$controller = new UserController();

// تحديد الإجراء
$action = $_GET['action'] ?? 'index';

// تنفيذ الإجراء المناسب
switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->create();
        } else {
            $controller->createForm();
        }
        break;
    case 'edit':
        $id = $_GET['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update($id);
        } else {
            $controller->editForm($id);
        }
        break;
    case 'delete':
        $id = $_GET['id'] ?? 0;
        $controller->delete($id);
        break;
    case 'search':
        $controller->search();
        break;
    default:
        $controller->index();
        break;
}
?>