<?php if ($info): ?>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="m-0 font-weight-bold"><i class="fas fa-file-signature text-warning"></i> Nội dung bài làm (Writing & Speaking)</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-secondary py-2 small">
                        <strong>Học viên:</strong> <span class="text-primary font-weight-bold"><?= htmlspecialchars($ten_hoc_vien_hien_thi) ?></span> | #<?= $info['id'] ?>
                    </div>
                    <hr>
                    <div style="max-height: 650px; overflow-y: auto; padding-right: 5px;">
                        <?php 
                        mysqli_data_seek($res_ct, 0);
                        while($row_ct = mysqli_fetch_assoc($res_ct)): 
                        ?>
                            <div class="p-3 border rounded bg-light mb-3">
                                <span class="badge badge-dark">Câu hỏi</span>
                                <div class="mt-2 text-dark font-italic" style="line-height: 1.6;">
                                    <?= !empty($row_ct['bai_lam_text']) ? nl2br(htmlspecialchars($row_ct['bai_lam_text'])) : '[File âm thanh nói dưới nền]' ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header ai-btn-gradient py-3" style="background: linear-gradient(45deg, #28a745, #17a2b8);">
                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-robot"></i> Trợ lý khảo thí AI</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-2">Hệ thống tự động quét bốc tách dữ liệu văn bản bài làm bên cạnh gửi lên AI để chấm điểm tự động.</p>
                    
                    <button type="button" class="btn btn-success btn-block font-weight-bold shadow-sm py-2" id="btn_run_ai" onclick="requestAiAssistance()">
                        <i class="fas fa-magic"></i> AI CHẤM THỬ BÀI NÀY
                    </button>

                    <div class="mt-3 <?= !empty($info['ai_cham']) ? '' : 'd-none' ?>" id="ai_result_container">
                        <label class="font-weight-bold text-success small mb-1"><i class="fas fa-brain"></i> Đánh giá chi tiết từ AI:</label>
                        <div class="ai-response-box p-3 border rounded text-dark text-justify font-monospace" id="ai_response_area" style="background: #fdfbff; max-height: 350px; overflow-y: auto;">
                            <?= isset($info['ai_cham']) ? nl2br($info['ai_cham']) : '' ?>
                        </div>
                        
                        <div class="row mt-2 no-gutters">
                            <div class="col-8 pr-1">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-block font-weight-bold" onclick="copyToFeedbackForm()">
                                    <i class="fas fa-copy"></i> Sao chép vào Nhận xét
                                </button>
                            </div>
                            <div class="col-4 pl-1">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-block font-weight-bold" id="btn_delete_ai" onclick="deleteAiResult()">
                                    <i class="fas fa-trash-alt"></i> Xóa AI
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow border-left-primary">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-comment-alt"></i> Form kết luận nhận xét chính thức</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <textarea class="d-none" id="ai_cham_input" name="ai_cham"><?= isset($info['ai_cham']) ? htmlspecialchars($info['ai_cham']) : '' ?></textarea>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Nội dung nhận xét chính thức:</label>
                            <textarea class="form-control" id="nhan_xet" name="nhan_xet" rows="14" 
                                      placeholder="Giáo viên viết đánh giá về Từ vựng, Ngữ pháp, Cách phát âm..." 
                                      style="resize: both; overflow: auto; min-height: 250px; min-width: 100%; font-size: 14.5px; line-height: 1.6;"
                                      required><?= isset($info['nhan_xet']) ? htmlspecialchars($info['nhan_xet']) : '' ?></textarea>
                        </div>

                        <div class="row no-gutters">
                            <div class="col-8 pr-1">
                                <button type="submit" name="btn_luu_nhan_xet" class="btn btn-success btn-block font-weight-bold shadow py-2.5">
                                    <i class="fas fa-save"></i> LƯU NHẬN XÉT CHÍNH THỨC
                                </button>
                            </div>
                            <div class="col-4 pl-1">
                                <button type="button" class="btn btn-danger btn-block font-weight-bold shadow py-2.5" onclick="clearTeacherFeedback()">
                                    <i class="fas fa-eraser"></i> XÓA TRẮNG
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>