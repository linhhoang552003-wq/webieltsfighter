<?php 
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
?>

<div class="container-fluid px-4 pb-5" style="background-color: #f8f9fc; min-height: 100vh; padding-top: 24px;">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 font-weight-bold text-gray-900">
                <i class="fas fa-file-alt text-primary mr-2"></i>Danh mục Loại Hình Đề Thi
            </h1>
            <p class="text-muted small mb-0">Cấu trúc phân loại, hình thức tổ chức thi và mục đích đánh giá năng lực học viên</p>
        </div>
        <span class="badge badge-soft-primary px-3 py-2 font-weight-bold" style="border-radius: 20px;">Dữ liệu hệ thống</span>
    </div>

    <div class="card custom-card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="25%">Loại đề thi</th>
                            <th width="45%">Mô tả mục đích hình thức</th>
                            <th width="15%" class="text-center">Kỹ năng áp dụng</th>
                            <th width="15%" class="text-center">Trạng thái hệ thống</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-weight-bold text-gray-900">
                                <div class="icon-shape"><i class="fas fa-laptop-code text-primary"></i></div>
                                Luyện tập tự do
                            </td>
                            <td class="text-muted small">Dành cho học viên tự ôn luyện tại nhà, không giới hạn lượt làm bài, hệ thống hỗ trợ hiển thị đáp án giải thích ngay sau khi hoàn thành.</td>
                            <td class="text-center">
                                <span class="badge badge-soft-info px-3 py-2 font-weight-bold" style="border-radius: 8px;">Mô-đun đơn lẻ</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-success px-3 py-2 font-weight-bold" style="border-radius: 8px;">
                                    <i class="fas fa-check-circle mr-1"></i>Sẵn sàng
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-900">
                                <div class="icon-shape"><i class="fas fa-calendar-check text-warning"></i></div>
                                Kiểm tra giữa kỳ
                            </td>
                            <td class="text-muted small">Đánh giá năng lực học viên sau nửa lộ trình nhằm theo sát tiến độ băng điểm (Band Score) và điều chỉnh phương pháp kịp thời.</td>
                            <td class="text-center">
                                <span class="badge badge-soft-dark px-3 py-2 font-weight-bold" style="border-radius: 8px;">Combo kỹ năng</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-success px-3 py-2 font-weight-bold" style="border-radius: 8px;">
                                    <i class="fas fa-check-circle mr-1"></i>Sẵn sàng
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold text-gray-900">
                                <div class="icon-shape"><i class="fas fa-award text-danger"></i></div>
                                Kiểm tra cuối kỳ
                            </td>
                            <td class="text-muted small">Bài thi khảo sát nghiêm ngặt cuối khóa nhằm quyết định chuẩn đầu ra và xét điều kiện chuyển cấp độ lộ trình học viên.</td>
                            <td class="text-center">
                                <span class="badge badge-soft-danger px-3 py-2 font-weight-bold" style="border-radius: 8px;">Full 4 Kỹ năng</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-success px-3 py-2 font-weight-bold" style="border-radius: 8px;">
                                    <i class="fas fa-check-circle mr-1"></i>Sẵn sàng
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>