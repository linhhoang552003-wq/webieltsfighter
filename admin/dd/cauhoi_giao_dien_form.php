<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold"><i class="fas fa-edit mr-1"></i> Khu vực soạn thảo</h6>
        <span class="badge badge-warning text-dark font-weight-bold px-3 py-2 shadow-sm text-uppercase">
            <?= htmlspecialchars($ky_nang) ?>
        </span>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group mb-3">
                <label class="font-weight-bold text-info small">Dạng câu hỏi muốn tạo:</label>
                <select name="loai_cau_hoi" id="loai_cau_hoi" class="form-control font-weight-bold" onchange="toggleFormType()">
                    <?php if ($is_listening || $is_reading): ?>
                        <option value="fill_in">Điền từ (Fill in the blanks)</option>
                        <option value="multiple_choice">Trắc nghiệm (A, B, C, D)</option>
                    <?php endif; ?>
                    <?php if ($is_reading): ?>
                        <option value="true_false">True / False / Not Given</option>
                    <?php endif; ?>
                    <?php if ($is_writing): ?>
                        <option value="essay" selected>Tự luận (Writing Task)</option>
                    <?php endif; ?>
                    <?php if ($is_speaking): ?>
                        <option value="speaking" selected>Thi Nói (Speaking Task)</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group mb-4">
                <label class="font-weight-bold text-dark small"><i class="fas fa-file-alt text-success mr-1"></i> 1. Nội dung / Đoạn hướng dẫn tổng (Hiển thị tách biệt phía trên):</label>
                <textarea name="noi_dung_cau_hoi" id="noi_dung_cau_hoi" class="form-control" rows="6"></textarea>
            </div>

            <hr class="my-3">

            <div id="khu-vuc-tu-luan" style="display: <?= ($is_writing || $is_speaking) ? 'block' : 'none'; ?>;">
                <div class="row mb-2">
                    <div class="col-4">
                        <label class="font-weight-bold small">Thứ tự câu:</label>
                        <input type="number" name="thu_tu_single" id="thu_tu_single" class="form-control text-center font-weight-bold text-danger" value="<?= $next_order ?>">
                    </div>
                    <div class="col-8">
                        <label class="font-weight-bold small">Nội dung câu riêng biệt:</label>
                        <input type="text" name="tieu_de_cau_hoi_single" class="form-control" placeholder="Nhập câu hỏi...">
                    </div>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold small" id="label_dap_an_single">Bài viết mẫu / Hướng dẫn đáp án:</label>
                    <textarea name="dap_an_dung_single" class="form-control" rows="3" placeholder="Nhập bài mẫu gợi ý..."></textarea>
                </div>
            </div>

            <div id="khu-vuc-trac-nghiem" style="display: <?= ($is_listening || $is_reading) ? 'block' : 'none'; ?>;">
                <div id="danh-sach-dap-an">
                    <div class="row mb-2 mt-2 align-items-start border-bottom pb-3 hang-cau-hoi">
                        <div class="col-2 px-1">
                            <label class="small font-weight-bold mb-0 text-center d-block">Câu</label>
                            <input type="number" name="thu_tu_arr[]" class="form-control px-1 text-center font-weight-bold text-danger" value="<?= $next_order ?>">
                        </div>
                        <div class="col-5 px-1">
                            <label class="small font-weight-bold mb-0">Nội dung câu hỏi</label>
                            <input type="text" name="tieu_de_cau_hoi_arr[]" class="form-control" placeholder="Ví dụ: The emphasis is on...">
                        </div>
                        <div class="col-5 px-1">
                            <label class="small font-weight-bold mb-0">Đáp án chính / phụ</label>
                            <div id="vung_chua_dap_an_0">
                                <div class="d-flex align-items-center mb-1 group-input-dap-an">
                                    <input type="text" name="dap_an_dung_arr[0][]" class="form-control input-dap-an form-control-sm" placeholder="Đáp án..." required>
                                    <button type="button" class="btn btn-sm btn-success ml-1 px-2" onclick="themOAnPhu(0, 'Đáp án...')" title="Thêm đáp án đúng thay thế">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-xs btn-outline-primary mt-2 mb-3 font-weight-bold" onclick="themODapAn()">
                    <i class="fas fa-plus mr-1"></i> Thêm ô câu hỏi tiếp theo
                </button>
            </div>

            <button type="submit" name="btnSaveQuestion" class="btn btn-primary btn-block font-weight-bold py-2 shadow-sm">
                <i class="fas fa-save mr-1"></i> Lưu Dữ Liệu Câu Hỏi
            </button>
        </form>
    </div>
</div>