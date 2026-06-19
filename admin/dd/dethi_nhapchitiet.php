<?php 
// 1. Kết nối database và include header
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

// Đồng bộ biến kết nối nếu file connect.php đặt tên khác
if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// Lấy ID đề thi từ URL
$dethi_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// BỔ SUNG ĐÃ FIX LỖI: Lấy sub_skill từ URL (Dành cho FullTest để định tuyến đúng form)
$sub_skill = isset($_GET['sub_skill']) ? mysqli_real_escape_string($conn, $_GET['sub_skill']) : '';

// Kiểm tra đề thi có tồn tại không và lấy thông tin kỹ năng
$sql_check = "SELECT * FROM dethi WHERE id = $dethi_id";
$res_check = mysqli_query($conn, $sql_check);
$dethi = mysqli_fetch_assoc($res_check);

if (!$dethi) {
    die("<div class='alert alert-danger m-4 shadow-sm border-0' style='border-radius: 8px;'><i class='fas fa-exclamation-triangle mr-2'></i> Đề thi không tồn tại!</div>");
}

// Cập nhật lại kỹ năng thực tế sau khi đổi
$ky_nang = $dethi['ky_nang'];

// Xác định Form hiển thị (Audio hay Văn bản) dựa theo kỹ năng / tab hiện tại
$active_form = 'none';
$form_title = '';
$form_icon = '';

if ($ky_nang == 'Listening' || ($ky_nang == 'FullTest' && $sub_skill == 'Listening')) {
    $active_form = 'audio';
    $form_title = 'Thêm Phần Nghe (Audio Part)';
    $form_icon = 'fa-headphones';
} elseif ($ky_nang == 'Reading' || ($ky_nang == 'FullTest' && $sub_skill == 'Reading')) {
    $active_form = 'text';
    $form_title = 'Thêm Đoạn Văn (Reading Passage)';
    $form_icon = 'fa-book-open';
} elseif ($ky_nang == 'FullTest' && ($sub_skill == 'Writing' || $sub_skill == 'Speaking')) {
    $active_form = 'text';
    $form_title = 'Thêm Đề Bài (' . $sub_skill . ' Task)';
    $form_icon = ($sub_skill == 'Writing') ? 'fa-pen-nib' : 'fa-microphone';
}

// Lấy tên kỹ năng từ bảng danhmuc_chinh để hiển thị trực quan lên Form
$skill_display_name = ($ky_nang == 'FullTest') ? $sub_skill : $ky_nang;
$sql_dm_info = "SELECT ten_danhmuc FROM danhmuc_chinh WHERE ten_danhmuc LIKE '$skill_display_name' LIMIT 1";
$res_dm_info = mysqli_query($conn, $sql_dm_info);
$dm_info_row = mysqli_fetch_assoc($res_dm_info);
$text_label_danhmuc = $dm_info_row ? $dm_info_row['ten_danhmuc'] : $skill_display_name;

// Xử lý thêm Nội dung (Passage hoặc Audio)
if (isset($_POST['btnSavePassage'])) {
    $tieu_de_bai_doc = mysqli_real_escape_string($conn, $_POST['tieu_de_bai_doc']);
    $noi_dung_text = mysqli_real_escape_string($conn, $_POST['noi_dung_text']);
    $sub_skill_post = isset($_POST['sub_skill_hidden']) ? mysqli_real_escape_string($conn, $_POST['sub_skill_hidden']) : 'Listening';
    $file_audio = "";

    // Tìm ID danh mục tương ứng từ bảng danhmuc_chinh dựa trên kỹ năng hiện tại
    $current_skill_name = ($ky_nang == 'FullTest') ? $sub_skill_post : $ky_nang;
    $sql_find_dm = "SELECT id FROM danhmuc_chinh WHERE ten_danhmuc LIKE '$current_skill_name' LIMIT 1";
    $res_find_dm = mysqli_query($conn, $sql_find_dm);
    $dm_row = mysqli_fetch_assoc($res_find_dm);
    $loai_thanh_phan = $dm_row ? intval($dm_row['id']) : 0;

    // Xử lý upload file Audio (Chỉ khi kỹ năng là Listening hoặc đang ở Tab Listening của FullTest)
    $is_audio = ($ky_nang == 'Listening' || ($ky_nang == 'FullTest' && $sub_skill_post == 'Listening'));
    if ($is_audio && isset($_FILES['file_audio']) && $_FILES['file_audio']['error'] == 0) {
        $target_dir = "C:/xampp/htdocs/Webluyenthi/uploads/audio/";
        
        if (!file_exists($target_dir)) { 
            mkdir($target_dir, 0777, true); 
        }
        
        $filename = time() . '_' . basename($_FILES["file_audio"]["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($_FILES["file_audio"]["tmp_name"], $target_file)) {
            $file_audio = "uploads/audio/" . $filename;
        } else {
            echo "<script>alert('CẢNH BÁO: Không thể lưu file vào ổ cứng. Hãy tự tạo thư mục uploads/audio trong thư mục Webluyenthi nhé!');</script>";
        }
    }
    
    // Thêm trường loai_thanh_phan vào câu lệnh INSERT
    $sql_ins = "INSERT INTO bai_doc_audio (dethi_id, tieu_de_bai_doc, noi_dung_text, file_audio, loai_thanh_phan) 
                VALUES ($dethi_id, '$tieu_de_bai_doc', '$noi_dung_text', '$file_audio', '$loai_thanh_phan')";
                
    if(mysqli_query($conn, $sql_ins)){
        $redirect_url = "?id=$dethi_id";
        if ($ky_nang == 'FullTest') {
            $redirect_url .= "&sub_skill=$sub_skill_post"; // Cố định giữ nguyên tab hiện tại sau khi lưu
        }
        echo "<script>alert('Thêm nội dung chi tiết thành công!'); window.location.href='$redirect_url';</script>";
    } else {
        echo "<div class='alert alert-danger m-4 shadow-sm border-0' style='border-radius: 8px; padding: 15px;'>Lỗi thêm nội dung: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container-fluid pb-5 text-dark">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <div class="w-100 mr-3">
            <h1 class="h3 mb-2 text-gray-800 font-weight-bold"><?= htmlspecialchars($dethi['tieu_de']) ?></h1>
        </div>
        <a href="dethi_quanly.php" class="btn btn-white shadow-sm border text-primary font-weight-bold px-4 py-2 mt-3 mt-sm-0 flex-shrink-0" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-2"></i> Trở về danh sách
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <?php if ($active_form == 'audio' || $active_form == 'text'): ?>
                <div class="card shadow border-0 h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header d-flex justify-content-between align-items-center py-3 text-white" style="background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas <?= $form_icon ?> mr-2"></i> <?= $form_title ?>
                        </h6>
                        <span class="badge badge-light text-success font-weight-bold px-2 py-1 shadow-sm small" style="border-radius: 4px;">
                            <i class="fas fa-check-circle mr-1"></i><?= htmlspecialchars($text_label_danhmuc) ?>
                        </span>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="sub_skill_hidden" value="<?= htmlspecialchars($sub_skill) ?>">
                            
                            <div class="form-group mb-4">
                                <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-heading mr-1 text-primary"></i> Tiêu đề chương/phần thi</label>
                                <?php 
                                    $placeholder = 'Ví dụ: Passage 1 / Bài đọc 1';
                                    if ($active_form == 'audio') $placeholder = 'Ví dụ: Part 1 / Section 1';
                                    if ($ky_nang == 'FullTest' && $sub_skill == 'Writing') $placeholder = 'Ví dụ: Writing Task 1';
                                    if ($ky_nang == 'FullTest' && $sub_skill == 'Speaking') $placeholder = 'Ví dụ: Speaking Part 1';
                                ?>
                                <input type="text" name="tieu_de_bai_doc" class="form-control" style="border-radius: 6px; padding: 0.6rem 1rem;" placeholder="<?= $placeholder ?>" required>
                            </div>

                            <?php if ($active_form == 'audio'): ?>
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-dark small text-uppercase"><i class="fas fa-music mr-1 text-danger"></i> Tải lên tệp âm thanh (.mp3)</label>
                                    <input type="file" name="file_audio" class="form-control-file p-2 bg-light border text-muted" style="border-radius: 6px;" accept="audio/*" required>
                                </div>
                            <?php endif; ?>

                            <div class="form-group mb-4">
                                <label class="font-weight-bold text-dark small text-uppercase">
                                    <i class="fas fa-align-<?= $active_form == 'audio' ? 'left' : 'justify' ?> mr-1 text-secondary"></i> 
                                    <?= $active_form == 'audio' ? 'Bản ghi lời thoại (Tapescript - Không bắt buộc)' : 'Nội dung chi tiết (Đoạn văn / Đề bài)' ?>
                                </label>
                                <textarea name="noi_dung_text" class="form-control" style="border-radius: 6px; padding: 0.75rem 1rem;" rows="<?= $active_form == 'audio' ? '6' : '11' ?>" 
                                          placeholder="<?= $active_form == 'audio' ? 'Dán nội dung tapescript tại đây để quản trị dễ theo dõi...' : 'Nhập nội dung bài đọc, câu chuyện hoặc các tiêu chí yêu cầu đề bài chi tiết vào đây...' ?>" 
                                          <?= $active_form == 'text' ? 'required' : '' ?>></textarea>
                            </div>

                            <button type="submit" name="btnSavePassage" class="btn btn-success btn-block font-weight-bold py-2 shadow-sm mt-4" style="border-radius: 8px;">
                                <i class="fas fa-save mr-2"></i>Lưu vào cấu trúc đề
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header py-3 text-white" style="background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-exclamation-circle mr-2"></i> Đặc thù kỹ năng</h6>
                    </div>
                    <div class="card-body p-5 text-center bg-white">
                        <img src="https://cdn-icons-png.flaticon.com/512/4207/4207253.png" alt="Note" style="width: 70px; opacity: 0.4;" class="mb-3">
                        <h5 class="font-weight-bold text-dark mb-2">Đề thi dạng phẳng: <?= htmlspecialchars($ky_nang) ?></h5>
                        <p class="text-muted small px-3">Kỹ năng này không chia nhỏ thành nhiều đoạn văn bản (Passage) hoặc tệp âm thanh phức tạp.</p>
                        <p class="mb-0 font-weight-bold text-primary small">👉 Bạn hãy quản lý trực tiếp câu hỏi/yêu cầu tại khung bên phải!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-7">
            <div class="card shadow border-0 h-100" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header py-3 text-white" style="background: linear-gradient(135deg, #5a5c69 0%, #373840 100%);">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-sitemap mr-2"></i> Khung cấu trúc đề thi hiện tại</h6>
                </div>
                <div class="card-body p-4 bg-light">
                    <?php
                    // XỬ LÝ ĐỀ ĐƠN (Writing / Speaking đơn lẻ không phân tách phần)
                    if ($ky_nang == 'Writing' || $ky_nang == 'Speaking') {
                        $sql_find_dm_single = "SELECT id FROM danhmuc_chinh WHERE ten_danhmuc LIKE '$ky_nang' LIMIT 1";
                        $res_find_dm_single = mysqli_query($conn, $sql_find_dm_single);
                        $dm_single_row = mysqli_fetch_assoc($res_find_dm_single);
                        $loai_thanh_phan = $dm_single_row ? intval($dm_single_row['id']) : 0;

                        $sql_check_p = "SELECT id FROM bai_doc_audio WHERE dethi_id = $dethi_id AND loai_thanh_phan = $loai_thanh_phan LIMIT 1";
                        $res_check_p = mysqli_query($conn, $sql_check_p);
                        
                        if (mysqli_num_rows($res_check_p) > 0) {
                            $p_row = mysqli_fetch_assoc($res_check_p);
                            $passage_id = $p_row['id'];
                        } else {
                            $tieu_de_mac_dinh = mysqli_real_escape_string($conn, "Nội dung yêu cầu của " . $ky_nang);
                            
                            // ĐÃ SỬA LỖI TẠI ĐÂY: Thay $loai_thphan_single thành $loai_thanh_phan
                            mysqli_query($conn, "INSERT INTO bai_doc_audio (dethi_id, tieu_de_bai_doc, noi_dung_text, file_audio, loai_thanh_phan) VALUES ($dethi_id, '$tieu_de_mac_dinh', '', '', '$loai_thanh_phan')");
                            $passage_id = mysqli_insert_id($conn);
                        }

                        $count_q_direct = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM cau_hoi WHERE bai_doc_id = $passage_id"));
                        $single_badge = ($ky_nang == 'Writing') ? 'badge-warning text-dark' : 'badge-danger';
                        $single_icon = ($ky_nang == 'Writing') ? 'fa-pen-nib' : 'fa-microphone';

                        echo "<div class='text-center py-5 bg-white shadow-sm border rounded-lg' style='border-style: dashed !important; border-width: 2px !important;'>";
                        echo "<h4 class='font-weight-bold text-dark mb-2'>Phần thi $ky_nang <span class='badge {$single_badge} ml-2 font-weight-bold small px-2 py-1' style='border-radius:4px;'><i class='fas {$single_icon} mr-1'></i> $ky_nang</span></h4>";
                        echo "<p class='text-muted small mb-4'>Số lượng tiêu chí/câu hỏi hiện tại: <span class='badge badge-primary px-3 py-1 font-weight-bold' style='border-radius:30px;'>$count_q_direct</span></p>";
                        echo "<a href='cauhoi_them.php?passage_id=$passage_id&sub_skill=$ky_nang' class='btn btn-primary font-weight-bold px-4 py-2 shadow-sm' style='border-radius: 8px;'><i class='fas fa-plus mr-2'></i> Quản lý Đề Bài / Câu Hỏi</a>";
                        echo "</div>";
                        
                    } else {
                        // XỬ LÝ CHO ĐỀ READING / LISTENING / FULLTEST (Cần phân tách phần/đoạn)
                        $sql_p = "SELECT b.*, d.ten_danhmuc 
                                  FROM bai_doc_audio b
                                  LEFT JOIN danhmuc_chinh d ON b.loai_thanh_phan = d.id
                                  WHERE b.dethi_id = $dethi_id";
                        
                        if ($ky_nang == 'FullTest') {
                            $sql_p .= " AND d.ten_danhmuc LIKE '$sub_skill'";
                        } else {
                            $sql_p .= " AND d.ten_danhmuc LIKE '$ky_nang'";
                        }
                        
                        $res_p = mysqli_query($conn, $sql_p);
                        
                        if ($res_p && mysqli_num_rows($res_p) > 0) {
                            while ($passage = mysqli_fetch_assoc($res_p)) {
                                $p_id = $passage['id'];
                                $count_q = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM cau_hoi WHERE bai_doc_id = $p_id"));
                                
                                $item_skill = !empty($passage['ten_danhmuc']) ? $passage['ten_danhmuc'] : $ky_nang;

                                switch ($item_skill) {
                                    case 'Listening': $badge_class = 'badge-info'; $icon_class = 'fa-headphones'; $border_color = '#36b9cc'; break;
                                    case 'Reading': $badge_class = 'badge-primary'; $icon_class = 'fa-book-open'; $border_color = '#4e73df'; break;
                                    case 'Writing': $badge_class = 'badge-warning text-dark'; $icon_class = 'fa-pen-nib'; $border_color = '#f6c23e'; break;
                                    case 'Speaking': $badge_class = 'badge-danger'; $icon_class = 'fa-microphone'; $border_color = '#e74a3b'; break;
                                    default: $badge_class = 'badge-secondary'; $icon_class = 'fa-tag'; $border_color = '#858796';
                                }
                        ?>
                                <div class='bg-white p-4 mb-3 border rounded shadow-sm' 
                                     style='border-left: 5px solid <?= $border_color ?> !important; transition: transform 0.2s, box-shadow 0.2s; border-radius: 8px;'
                                     onmouseover="this.style.transform='translateX(4px)'; this.style.boxShadow='0 0.5rem 1rem rgba(0,0,0,0.08)';"
                                     onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                                        <h5 class="mb-2 mb-sm-0 text-dark font-weight-bold h6">
                                            <i class="fas fa-chevron-circle-right text-primary mr-2"></i><?= htmlspecialchars($passage['tieu_de_bai_doc']) ?>
                                            <span class="badge <?= $badge_class ?> ml-1 small font-weight-bold px-2 py-1" style="border-radius: 4px;">
                                                <i class="fas <?= $icon_class ?> mr-1"></i> <?= $item_skill ?>
                                            </span>
                                        </h5>
                                        <span class='badge badge-success px-3 py-1 font-weight-bold small' style="border-radius: 20px;"><i class="fas fa-list-ol mr-1"></i> <?= $count_q ?> Câu hỏi</span>
                                    </div>
                                    
                                    <?php if (!empty($passage['file_audio'])): ?>
                                        <div class="mb-3 mt-3 p-2 bg-light border rounded">
                                            <audio controls class="w-100 d-block" style="height: 36px; outline: none;">
                                                <source src="../<?= htmlspecialchars($passage['file_audio']) ?>" type="audio/mpeg">
                                                Trình duyệt không hỗ trợ nghe trực tuyến.
                                            </audio>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="text-right mt-3">
                                        <a href="cauhoi_them.php?passage_id=<?= $passage['id'] ?>&sub_skill=<?= $item_skill ?>" class="btn btn-outline-primary btn-sm px-3 font-weight-bold" style="border-radius:6px;">
                                            <i class="fas fa-plus mr-1"></i> Soạn bộ câu hỏi
                                        </a>
                                    </div>
                                </div>
                        <?php 
                            }
                        } else {
                            $display_skill = ($ky_nang == 'FullTest' && !empty($sub_skill)) ? $sub_skill : $ky_nang;
                            echo "<div class='text-center py-5'><img src='https://cdn-icons-png.flaticon.com/512/7486/7486831.png' style='width: 80px; opacity: 0.25;' class='mb-3'><h5 class='text-muted font-weight-bold small'>Chưa có dữ liệu phần " . $display_skill . "</h5><p class='text-muted small'>Sử dụng biểu mẫu bên trái để nạp phần văn bản/audio đầu tiên.</p></div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>