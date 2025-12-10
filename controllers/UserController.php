<?php

// controllers/UserController.php
class UserController {
    private $db;// كائن قاعدة البيانات
    
    public function __construct() {// المُنشئ
        $this->db = new JsonDB();// تهيئة كائن قاعدة البيانات
    }
    
    // عرض جميع المستخدمين
    public function index() {
        $usersData = $this->db->readAll();// جلب جميع بيانات المستخدمين
        $users = [];// مصفوفة المستخدمين
        
        foreach ($usersData as $data) {// تحويل كل مصفوفة بيانات إلى كائن مستخدم
            $users[] = User::fromArray($data);// إضافة كائن المستخدم إلى المصفوفة
        }
        
        include 'views/index.php';// تضمين عرض المستخدمين
    }
    
    // عرض نموذج الإضافة
    public function createForm() {
        include 'views/create.php';// تضمين عرض نموذج الإضافة
    }
    
    // معالجة الإضافة
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {// التحقق من أن الطلب هو POST
            $user = new User(// إنشاء كائن مستخدم جديد
                $_POST['name'],// الاسم
                $_POST['email'],// البريد الإلكتروني
                $_POST['phone'],// الهاتف
                $_POST['role']// الدور
            );
            
            $errors = $user->validate();// التحقق من صحة البيانات
            
            if (empty($errors)) {// إذا لم تكن هناك أخطاء
                $id = $this->db->create($user->toArray());// إضافة المستخدم إلى قاعدة البيانات
                
                session_start();// بدء الجلسة
                $_SESSION['message'] = "تم إضافة المستخدم بنجاح!";// تعيين رسالة النجاح
                header('Location: index.php?action=index');// إعادة التوجيه إلى صفحة المستخدمين
                exit;// إنهاء التنفيذ
            }
            
            include 'views/create.php';// تضمين عرض نموذج الإضافة مع الأخطاء
        }
    }
    
    // عرض نموذج التعديل
    public function editForm($id) {
        $data = $this->db->find($id);// جلب بيانات المستخدم حسب المعرف
        
        if (!$data) {// إذا لم يتم العثور على المستخدم
            header('Location: index.php?action=index');// إعادة التوجيه إلى صفحة المستخدمين
            exit;// إنهاء التنفيذ
        }
        
        $user = User::fromArray($data);// تحويل مصفوفة البيانات إلى كائن مستخدم
        include 'views/edit.php';// تضمين عرض نموذج التعديل
    }
    
    // معالجة التعديل
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User(// إنشاء كائن مستخدم جديد
                $_POST['name'],// الاسم
                $_POST['email'],// البريد الإلكتروني
                $_POST['phone'],// الهاتف
                $_POST['role']// الدور
            );
            
            $errors = $user->validate();// التحقق من صحة البيانات
            
            if (empty($errors)) {// إذا لم تكن هناك أخطاء
                $this->db->update($id, $user->toArray());// تحديث المستخدم في قاعدة البيانات
                
                session_start();// بدء الجلسة
                $_SESSION['message'] = "تم تعديل المستخدم بنجاح!";// تعيين رسالة النجاح
                header('Location: index.php?action=index');// إعادة التوجيه إلى صفحة المستخدمين
                exit;// إنهاء التنفيذ
            }
            
            $userData = $this->db->find($id);// جلب بيانات المستخدم الأصلي
            $user = User::fromArray($userData);// إعادة تحميل بيانات المستخدم الأصلي
            include 'views/edit.php';// تضمين عرض نموذج التعديل مع الأخطاء
        }
    }
    
    // حذف مستخدم
    public function delete($id) {
        $this->db->delete($id);// حذف المستخدم من قاعدة البيانات
        
        session_start();// بدء الجلسة
        $_SESSION['message'] = "تم حذف المستخدم بنجاح!";// تعيين رسالة النجاح
        header('Location: index.php?action=index');// إعادة التوجيه إلى صفحة المستخدمين
        exit;// إنهاء التنفيذ
    }
    
    // البحث
    public function search() {// البحث
        if (isset($_GET['q'])) {// التحقق من وجود استعلام البحث
            $results = $this->db->search($_GET['q']);// البحث في قاعدة البيانات
            $users = [];// مصفوفة المستخدمين
            
            foreach ($results as $data) {// تحويل كل مصفوفة بيانات إلى كائن مستخدم
                $users[] = User::fromArray($data);// إضافة كائن المستخدم إلى المصفوفة
            }
            
            include 'views/index.php';// تضمين عرض المستخدمين مع نتائج البحث
        } else {// إذا لم يكن هناك استعلام بحث
            $this->index();// عرض جميع المستخدمين
        }
    }
}

?>