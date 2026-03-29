<?php
// 设置CORS头
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// 获取POST数据
$data = json_decode(file_get_contents("php://input"));

// 验证数据
if (
    !empty($data->name) &&
    !empty($data->email) &&
    !empty($data->message)
) {
    // 这里可以添加数据库操作或邮件发送逻辑
    // 目前我们只简单返回成功响应
    
    // 记录到日志文件（可选）
    $log_message = date('Y-m-d H:i:s') . " - Name: {$data->name}, Email: {$data->email}, Message: {$data->message}\n";
    file_put_contents('contact_log.txt', $log_message, FILE_APPEND);
    
    // 返回成功响应
    http_response_code(200);
    echo json_encode(array(
        "success" => true,
        "message" => "Message received successfully."
    ));
} else {
    // 数据不完整
    http_response_code(400);
    echo json_encode(array(
        "success" => false,
        "message" => "Incomplete data."
    ));
}
?>