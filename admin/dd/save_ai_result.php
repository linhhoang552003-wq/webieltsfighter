<?php
header('Content-Type: application/json; charset=utf-8');

// Nhúng tệp logic và tệp cấu hình kết nối Database ($conn) của bạn
require_once('chamdiem_xu_ly_logic.php'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bai_nop = isset($_POST['id_bai_nop']) ? intval($_POST['id_bai_nop']) : 0;
    $ai_feedback = isset($_POST['ai_feedback']) ? trim($_POST['ai_feedback']) : '';

    if ($id_bai_nop <= 0 || empty($ai_feedback)) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu đầu vào không hợp lệ hoặc thiếu mã số bài nộp.']);
        exit;
    }

    try {
        /**
         * THỰC HIỆN CẬP NHẬT KẾT QUẢ AI VÀO DATABASE
         * Hệ thống sẽ cập nhật kết quả đồng thời vào trường `ai_cham` và `nhan_xet` 
         * để hiển thị đồng bộ kết quả ngay lập tức lên màn hình học viên.
         * * Hãy chỉnh sửa tên bảng `ket_qua_bai_lam` dưới đây khớp với tên bảng thực tế của bạn.
         */
        $sql = "UPDATE `ket_qua_bai_lam` 
                SET `ai_cham` = ?, 
                    `nhan_xet` = ?, 
                    `ngay_cham_ai` = NOW() 
                WHERE `id` = ?";
        
        $stmt = $conn->prepare($sql);
        
        // Liên kết tham số (Gồm 2 chuỗi nhận xét feedback và 1 số nguyên ID bài nộp)
        $stmt->bind_param("ssi", $ai_feedback, $ai_feedback, $id_bai_nop);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Lưu kết quả học tập tự động thành công!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi thực thi lệnh cập nhật dữ liệu.']);
        }
        
        $stmt->close();

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi phát sinh hệ thống cơ sở dữ liệu: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Phương thức yêu cầu truy cập không hợp lệ.']);
}