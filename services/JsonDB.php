<?php
// services/JsonDB.php



class JsonDB {
    private $filePath;// مسار ملف قاعدة البيانات
    
    public function __construct($filename = 'users.json') {// المُنشئ
        $this->filePath = __DIR__ . '/../data/' . $filename;// تعيين مسار الملف
        $this->ensureFileExists();// التأكد من وجود الملف
    }
    
    private function ensureFileExists() {// التأكد من وجود الملف
        if (!file_exists($this->filePath)) {// إذا لم يكن الملف موجودًا
            file_put_contents($this->filePath, json_encode([]));// إنشاء ملف جديد بمحتوى فارغ
        }
    }
    
    public function readAll() {// قراءة جميع البيانات
        $content = file_get_contents($this->filePath);// جلب محتوى الملف
        return json_decode($content, true) ?: [];// فك ترميز JSON وإرجاع المصفوفة
    }
    
    public function writeAll($data) {// كتابة جميع البيانات
        file_put_contents($this->filePath, json_encode($data, JSON_PRETTY_PRINT));// حفظ البيانات في الملف
    }
    
    public function find($id) {
        $data = $this->readAll();// قراءة جميع البيانات
        foreach ($data as $item) {// البحث عن العنصر بالمعرف
            if ($item['id'] == $id) {// إذا تم العثور عليه
                return $item;// إرجاع العنصر
            }
        }
        return null;// إرجاع null إذا لم يتم العثور عليه
    }
    
    public function create($item) {
        $data = $this->readAll();
        $item['id'] = $this->generateId($data);
        $item['created_at'] = date('Y-m-d H:i:s');
        $item['updated_at'] = date('Y-m-d H:i:s');
        
        $data[] = $item;
        $this->writeAll($data);
        
        return $item['id'];
    }
    
    public function update($id, $newData) {
        $data = $this->readAll();
        $updated = false;
        
        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $newData['id'] = $id;
                $newData['updated_at'] = date('Y-m-d H:i:s');
                $newData['created_at'] = $item['created_at'];
                $item = array_merge($item, $newData);
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            $this->writeAll($data);
        }
        
        return $updated;
    }
    
    public function delete($id) {
        $data = $this->readAll();
        $newData = array_filter($data, function($item) use ($id) {
            return $item['id'] != $id;
        });
        
        if (count($newData) < count($data)) {
            $this->writeAll(array_values($newData));
            return true;
        }
        
        return false;
    }
    
    private function generateId($data) {
        if (empty($data)) {
            return 1;
        }
        
        $ids = array_column($data, 'id');
        return max($ids) + 1;
    }
    
    public function search($keyword) {
        $data = $this->readAll();
        $results = [];
        
        foreach ($data as $item) {
            if (stripos($item['name'], $keyword) !== false || 
                stripos($item['email'], $keyword) !== false) {
                $results[] = $item;
            }
        }
        
        return $results;
    }
}

?>