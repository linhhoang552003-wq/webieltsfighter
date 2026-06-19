<div class="card shadow mb-4">
    <div class="card-header py-3 bg-dark text-white">
        <h6 class="m-0 font-weight-bold"><i class="fas fa-list-ol mr-1"></i> Danh sách câu hỏi trong phân đoạn</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light text-center text-dark font-weight-bold small">
                    <tr>
                        <th width="50">Câu</th>
                        <th width="90">Dạng bài</th>
                        <th>Cấu trúc hiển thị chi tiết câu hỏi</th>
                        <th width="100">Đáp án</th>
                        <th width="50">Hành động</th> </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql_q = "SELECT * FROM cau_hoi WHERE bai_doc_id = $passage_id ORDER BY thu_tu ASC";
                    $res_q = mysqli_query($conn, $sql_q);
                    if (mysqli_num_rows($res_q) > 0) {
                        while($row = mysqli_fetch_assoc($res_q)) {
                            $badges_dang_bai = "";
                            switch($row['loai_cau_hoi']) {
                                case 'multiple_choice': $badges_dang_bai = "<span class='badge badge-info p-1 style-badge'>Trắc nghiệm</span>"; break;
                                case 'fill_in': $badges_dang_bai = "<span class='badge badge-warning p-1 text-dark style-badge'>Điền từ</span>"; break;
                                case 'true_false': $badges_dang_bai = "<span class='badge badge-primary p-1 style-badge'>True/False</span>"; break;
                                case 'speaking': $badges_dang_bai = "<span class='badge badge-success p-1 style-badge'>Nói</span>"; break;
                                case 'essay': $badges_dang_bai = "<span class='badge badge-secondary p-1 style-badge'>Viết luận</span>"; break;
                                default: $badges_dang_bai = "<span class='badge badge-dark p-1 style-badge'>".$row['loai_cau_hoi']."</span>";
                            }
                            
                            // Giả lập hoặc bọc chuỗi đáp án hiện tại thành cấu trúc JSON hợp lệ để truyền cho JS
                            // Nếu cột `dap_an_dung` trong DB của bạn chỉ lưu text thuần (Ví dụ: "no obligation"), 
                            // đoạn này sẽ đóng gói thành JSON: [{"order":1,"title":"","answers":["no obligation"]}]
                            $current_ans_text = $row['dap_an_dung'];
                            $fake_json_ans = json_encode([
                                [
                                    "order" => $row['thu_tu'],
                                    "title" => "",
                                    "answers" => [$current_ans_text]
                                ]
                            ], JSON_UNESCAPED_UNICODE);

                            echo "<tr>";
                            echo "<td class='text-center font-weight-bold text-danger'>{$row['thu_tu']}</td>";
                            echo "<td class='text-center'>{$badges_dang_bai}</td>"; 
                            echo "<td class='img-response-table'><div class='box-review-noi-dung'>".$row['noi_dung_cau_hoi']."</div></td>";
                            echo "<td><strong class='text-success small-ans'>".htmlspecialchars($row['dap_an_dung'])."</strong></td>";
                            
                            // CỘT XỬ LÝ CHỨA NÚT SỬA NGAY TRÊN NÚT XÓA
                            echo "<td class='text-center align-middle'>";
                            
                            // 1. Nút Sửa (Gọi hàm kíchHoạtSửaCâuHỏi của file chính)
                            echo "  <button type='button' class='btn btn-primary btn-sm rounded-circle p-1 mb-2' 
                                            title='Sửa câu hỏi này' 
                                            onclick='kíchHoạtSửaCâuHỏi(this)'
                                            data-id='{$row['id']}'
                                            data-loai='{$row['loai_cau_hoi']}'
                                            data-thutu='{$row['thu_tu']}'
                                            data-noidung='".htmlspecialchars($row['noi_dung_cau_hoi'], ENT_QUOTES, 'UTF-8')."'
                                            data-dapan='".htmlspecialchars($fake_json_ans, ENT_QUOTES, 'UTF-8')."'>
                                        <i class='fas fa-pencil-alt' style='font-size: 0.7rem;'></i>
                                    </button>";
                            echo "  <br>";
                            
                            // 2. Nút Xóa cũ của bạn
                            echo "  <a href='cauhoi_delete.php?id={$row['id']}&passage_id=$passage_id' class='btn btn-danger btn-sm rounded-circle p-1' onclick='return confirm(\"Bạn chắc chắn muốn xóa?\")'>
                                        <i class='fas fa-trash-alt' style='font-size: 0.7rem;'></i>
                                    </a>";
                            
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-4'><i class='fas fa-folder-open fa-2x mb-2 d-block opacity-50'></i>Chưa có câu hỏi nào.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="text-right border-top pt-3 mt-3">
            <a href="dethi_nhapchitiet.php?id=<?= $passage['dethi_id'] ?>" class="btn btn-secondary btn-sm px-4 shadow-sm">
                <i class="fas fa-undo-alt mr-1"></i> Quay lại cấu trúc đề thi
            </a>
        </div>
    </div>
</div>