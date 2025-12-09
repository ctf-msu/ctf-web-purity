<?php
// ตั้งค่า Header บอกว่าเป็น JSON API
header('Content-Type: application/json');

// อ่านค่าที่ส่งมาแบบ Raw Body (สำหรับ JSON)
$json_input = file_get_contents('php://input');
$input = json_decode($json_input, true);

// ตรวจสอบเงื่อนไขตามที่คุณต้องการ
if (isset($input['getapi']) && $input['getapi'] === 'https://github.com/ctf-msu') {
    
    // จำลองการสร้าง Token (นี่คือ Flag ที่คุณต้องดักจับ)
    $flag = "tses_flag"; 
    
    // ส่งข้อมูลลับกลับไป (Response)
    echo json_encode([
        'status' => 'success',
        'flag' => $flag,
        'message' => 'ยินดีด้วย! คุณดักจับข้อมูลขากลับได้สำเร็จ'
    ]);

} else {
    // กรณีส่งผิด
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Hohohohohohohohohohoho ไม่ใช้ตรงนี้'
    ]);
}
?>