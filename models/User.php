<?php

//  نموذج المستخدم
class User {
    private $id; // معرف المستخدم
    private $name; // اسم المستخدم
    private $email; // بريد المستخدم الإلكتروني
    private $phone; // هاتف المستخدم
    private $role; // دور المستخدم
    private $createdAt;  // تاريخ الإنشاء
    private $updatedAt;  // تاريخ التحديث
    
    // المُنشئ
    public function __construct($name = '', $email = '', $phone = '', $role = 'user') {// القيم الافتراضية
        $this->name = $name;// تعيين الاسم
        $this->email = $email;// تعيين البريد الإلكتروني
        $this->phone = $phone;// تعيين الهاتف
        $this->role = $role;// تعيين الدور
    }
    
    // محددات الوصول
    public function getId() { return $this->id; } // معرف المستخدم
    public function getName() { return $this->name; }// اسم المستخدم
    public function getEmail() { return $this->email; } // بريد المستخدم الإلكتروني
    public function getPhone() { return $this->phone; } // هاتف المستخدم
    public function getRole() { return $this->role; } // دور المستخدم
    public function getCreatedAt() { return $this->createdAt; } // تاريخ الإنشاء
    public function getUpdatedAt() { return $this->updatedAt; } // تاريخ التحديث
    
    // محددات التعيين
    public function setName($name) { $this->name = $name; }// اسم المستخدم
    public function setEmail($email) { $this->email = $email; } // بريد المستخدم الإلكتروني
    public function setPhone($phone) { $this->phone = $phone; } // هاتف المستخدم
    public function setRole($role) { $this->role = $role; } // دور المستخدم
    
    // تحويل إلى مصفوفة
    public function toArray() {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt
        ];
    }
    
    // إنشاء كائن مستخدم من مصفوفة
    public static function fromArray($data) {
        $user = new self();// إنشاء كائن مستخدم جديد
        $user->id = $data['id'] ?? null;// تعيين المعرف
        $user->name = $data['name'] ?? '';// تعيين الاسم
        $user->email = $data['email'] ?? '';// تعيين البريد الإلكتروني
        $user->phone = $data['phone'] ?? '';// تعيين الهاتف
        $user->role = $data['role'] ?? 'user';// تعيين الدور
        $user->createdAt = $data['created_at'] ?? null;// تعيين تاريخ الإنشاء
        $user->updatedAt = $data['updated_at'] ?? null;// تعيين تاريخ التحديث
        
        return $user;// إرجاع كائن المستخدم
    }
    
    // التحقق من الصحة
    public function validate() {
        $errors = [];// مصفوفة الأخطاء
        
        // التحقق من الاسم
        if (empty($this->name)) {
            $errors[] = "الاسم مطلوب";
        }
        
        // التحقق من البريد الإلكتروني
        if (empty($this->email)) {
            $errors[] = "البريد الإلكتروني مطلوب";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "البريد الإلكتروني غير صحيح";
        }
        // التحقق من رقم الهاتف (اختياري)
        if (!empty($this->phone) && !preg_match('/^[0-9]{10,15}$/', $this->phone)) {
            $errors[] = "رقم الهاتف غير صحيح";
        }
        
        return $errors;// إرجاع مصفوفة الأخطاء
    }
}
?>