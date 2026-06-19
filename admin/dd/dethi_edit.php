<?php 
// 1. Kết nối database và include header
require('C:\xampp\htdocs\Webluyenthi\db\connect.php');
require('C:\xampp\htdocs\Webluyenthi\admin\include\header.php');

if (!isset($conn) && isset($connect)) { $conn = $connect; }
if (!isset($conn) && isset($db)) { $conn = $db; }

// Lấy ID đề thi từ URL
$dethi_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Kiểm tra đề thi có tồn tại không
$sql_check = "SELECT * FROM dethi WHERE id = $dethi_id";
$res_check = mysqli_query($conn, $sql_check);
$dethi = mysqli_fetch_assoc($res_check);

if (!$dethi) {
    die("<div class='alert alert-danger m-4 shadow-sm' style='border-radius: 10px; padding: 15px;'><i class='fas fa-exclamation-triangle mr-2'></i> Đề thi không tồn tại hoặc đã bị xóa!</div>");
}

$ky_nang = $dethi['ky_nang'];

// XỬ LÝ 1: Khi Admin bấm Cập nhật thông tin chung của đề thi
if (isset($_POST['btnUpdateDethi'])) {
    $tieu_de = mysqli_real_escape_string($conn, $_POST['tieu_de']);
    $ky_nang_new = mysqli_real_escape_string($conn, $_POST['ky_nang']);
    $loai_de_thi = mysqli_real_escape_string($conn, $_POST['loai_de_thi']); 
    $thoi_gian = intval($_POST['thoi_gian']);
    $danhmuc_chitiet_id = isset($_POST['danhmuc_chitiet_id']) && intval($_POST['danhmuc_chitiet_id']) > 0 ? intval($_POST['danhmuc_chitiet_id']) : "NULL";

    $ngay_thi = ($loai_de_thi == 'Luyện tập' || empty($_POST['ngay_thi'])) ? "NULL" : "'" . mysqli_real_escape_string($conn, $_POST['ngay_thi']) . "'";

    $sql_up = "UPDATE dethi SET 
                tieu_de = '$tieu_de', 
                ky_nang = '$ky_nang_new', 
                loai_de_thi = '$loai_de_thi', 
                thoi_gian = $thoi_gian, 
                ngay_thi = $ngay_thi,
                danhmuc_chitiet_id = $danhmuc_chitiet_id 
               WHERE id = $dethi_id";
               
    if (mysqli_query($conn, $sql_up)) {
        echo "<div class='alert alert-success m-4 shadow-sm' style='border-radius: 10px; border-left: 5px solid #1cc88a; padding: 15px;'><i class='fas fa-check-circle mr-2'></i> Cập nhật thông tin đề thi thành công! Đang tải lại...</div>";
        echo "<script>setTimeout(function(){ window.location.href='dethi_edit.php?id=$dethi_id'; }, 1000);</script>";
    } else {
        echo "<div class='alert alert-danger m-4 shadow-sm' style='border-radius: 10px; padding: 15px;'>Lỗi cập nhật: " . mysqli_error($conn) . "</div>";
    }
}

// XỬ LÝ 2: Khi Admin thêm một phần Bài đọc/Audio mới cho đề này
if (isset($_POST['btnSavePassage'])) {
    $tieu_de_bai_doc = mysqli_real_escape_string($conn, $_POST['tieu_de_bai_doc']);
    $noi_dung_text = mysqli_real_escape_string($conn, $_POST['noi_dung_text']);
    $file_audio = "";

    // ĐÃ FIX: Tìm ID danh mục để tránh lỗi khóa ngoại (Foreign Key)
    $sql_find_dm = "SELECT id FROM danhmuc_chinh WHERE ten_danhmuc LIKE '$ky_nang' LIMIT 1";
    $res_find_dm = mysqli_query($conn, $sql_find_dm);
    $dm_row = mysqli_fetch_assoc($res_find_dm);
    $loai_thanh_phan = $dm_row ? intval($dm_row['id']) : 0;

    // Cho phép upload file nhạc nếu là đề Listening HOẶC đề FullTest
    if (($ky_nang == 'Listening' || $ky_nang == 'FullTest') && isset($_FILES['file_audio']) && $_FILES['file_audio']['error'] == 0) {
        $target_dir = "C:/xampp/htdocs/Webluyenthi/uploads/audio/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        $filename = time() . '_' . basename($_FILES["file_audio"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["file_audio"]["tmp_name"], $target_file)) {
            $file_audio = "uploads/audio/" . $filename;
        }
    }
    
    // ĐÃ FIX: Thêm trường loai_thanh_phan vào câu lệnh INSERT
    $sql_ins = "INSERT INTO bai_doc_audio (dethi_id, tieu_de_bai_doc, noi_dung_text, file_audio, loai_thanh_phan) 
                VALUES ($dethi_id, '$tieu_de_bai_doc', '$noi_dung_text', '$file_audio', '$loai_thanh_phan')";
    if(mysqli_query($conn, $sql_ins)){
        echo "<script>alert('Thêm nội dung chi tiết thành công!'); window.location.href='dethi_edit.php?id=$dethi_id';</script>";
    } else {
        echo "<div class='alert alert-danger m-4 shadow-sm' style='border-radius: 10px; padding: 15px;'>Lỗi thêm nội dung: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container-fluid pb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Chỉnh sửa đề thi #<?= $dethi_id ?></h1>
            <span class="badge badge-primary px-3 py-2 text-uppercase rounded-pill shadow-sm"><i class="fas fa-edit mr-1"></i> <?= htmlspecialchars($dethi['tieu_de']) ?></span>
        </div>
        <a href="dethi_quanly.php" class="btn btn-light shadow-sm text-primary bg-white" style="border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600;">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>

    <div class="card study4-card mb-4">
        <div class="study4-header-warning">
            <h5 class="m-0 font-weight-bold text-white"><i class="fas fa-sliders-h mr-2"></i> Thông tin chung của đề thi</h5>
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="">
                <div class="row mb-4">
                    <div class="col-md-8 mb-4 mb-md-0">
                        <label class="custom-label"><i class="fas fa-heading mr-1 text-primary"></i> Tên đề thi</label>
                        <input type="text" name="tieu_de" class="form-control" value="<?= htmlspecialchars($dethi['tieu_de']) ?>" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="custom-label"><i class="fas fa-layer-group mr-1 text-success"></i> Kỹ năng</label>
                        <select name="ky_nang" id="ky_nang" class="form-control" onchange="updateSubCategory()" required>
                            <option value="FullTest" <?= $ky_nang == 'FullTest' ? 'selected' : '' ?>>FullTest (4 Kỹ năng)</option>
                            <option value="Listening" <?= $ky_nang == 'Listening' ? 'selected' : '' ?>>Listening</option>
                            <option value="Reading" <?= $ky_nang == 'Reading' ? 'selected' : '' ?>>Reading</option>
                            <option value="Writing" <?= $ky_nang == 'Writing' ? 'selected' : '' ?>>Writing</option>
                            <option value="Speaking" <?= $ky_nang == 'Speaking' ? 'selected' : '' ?>>Speaking</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <label class="custom-label"><i class="fas fa-tags mr-1 text-info"></i> Phân loại chi tiết</label>
                        <select name="danhmuc_chitiet_id" id="danhmuc_chitiet_id" class="form-control" required></select>
                    </div>

                    <div class="col-md-4 mb-4 mb-md-0">
                        <label class="custom-label"><i class="fas fa-bookmark mr-1 text-warning"></i> Mục đích thi</label>
                        <select name="loai_de_thi" id="loai_de_thi" class="form-control" onchange="toggleNgayThi()" required>
                            <option value="Luyện tập" <?= $dethi['loai_de_thi'] == 'Luyện tập' ? 'selected' : '' ?>>Luyện tập tự do</option>
                            <option value="Kiểm tra giữa kỳ" <?= $dethi['loai_de_thi'] == 'Kiểm tra giữa kỳ' ? 'selected' : '' ?>>Thi giữa kỳ</option>
                            <option value="Kiểm tra cuối kỳ" <?= $dethi['loai_de_thi'] == 'Kiểm tra cuối kỳ' ? 'selected' : '' ?>>Thi cuối kỳ</option>
                        </select>
                    </div>

                    <div class="col-md-4" id="ngay_thi_container">
                        <label class="custom-label"><i class="fas fa-calendar-alt mr-1 text-danger"></i> Ngày thi</label>
                        <input type="date" name="ngay_thi" id="ngay_thi" class="form-control" value="<?= $dethi['ngay_thi'] ?>">
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-md-4">
                        <label class="custom-label"><i class="fas fa-stopwatch mr-1 text-secondary"></i> Thời gian</label>
                        <div class="input-group">
                            <input type="number" name="thoi_gian" class="form-control" value="<?= $dethi['thoi_gian'] ?>" min="1" style="border-radius: 10px 0 0 10px;">
                            <div class="input-group-append"><span class="input-group-text bg-light border-0 font-weight-bold">Phút</span></div>
                        </div>
                    </div>
                </div>

                <hr class="mb-4" style="border-top: 2px dashed #e3e6f0;">
                <div class="text-right">
                    <button type="submit" name="btnUpdateDethi" class="btn btn-warning btn-study4 shadow-sm text-dark">
                        <i class="fas fa-save mr-2"></i> Lưu cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <?php if ($ky_nang == 'Reading' || $ky_nang == 'Listening' || $ky_nang == 'FullTest'): ?>
                <div class="card study4-card h-100">
                    <div class="study4-header-success">
                        <h6 class="m-0 font-weight-bold text-white">
                            <i class="fas fa-plus-circle mr-2"></i> Thêm nội dung phần thi
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            
                            <?php if ($ky_nang == 'FullTest'): ?>
                                <div class="form-group mb-4">
                                    <label class="custom-label text-info"><i class="fas fa-exchange-alt mr-1"></i> Dạng nội dung muốn thêm</label>
                                    <select class="form-control font-weight-bold text-primary" onchange="toggleFullTestMode(this.value)" style="background-color: #e8f4f8;">
                                        <option value="text">Văn bản (Reading / Writing / Speaking)</option>
                                        <option value="audio">Âm thanh (Listening)</option>
                                    </select>
                                </div>
                            <?php endif; ?>

                            <div class="form-group mb-4">
                                <label class="custom-label text-primary"><i class="fas fa-heading mr-1"></i> Tiêu đề phần thi</label>
                                <input type="text" name="tieu_de_bai_doc" class="form-control" 
                                       placeholder="VD: Listening Part 1 / Reading Passage 1 / Writing Task 1..." required>
                            </div>

                            <?php $show_audio = ($ky_nang == 'Listening') ? 'block' : 'none'; ?>
                            <div class="form-group mb-4" id="div_audio_upload" style="display: <?= $show_audio ?>;">
                                <label class="custom-label text-danger"><i class="fas fa-music mr-1"></i> Tải file âm thanh (.mp3)</label>
                                <input type="file" name="file_audio" id="input_file_audio" class="form-control-file bg-light" accept="audio/*" style="padding: 0.4rem 1.2rem !important;">
                            </div>

                            <div class="form-group mb-4" id="div_text_content">
                                <label class="custom-label text-secondary" id="label_text_content">
                                    <i class="fas fa-align-justify mr-1"></i> <?= $ky_nang == 'Listening' ? 'Tapescript (Lời thoại - Tuỳ chọn)' : 'Nội dung (Đoạn văn / Yêu cầu đề bài)' ?>
                                </label>
                                <textarea name="noi_dung_text" id="input_noi_dung_text" class="form-control" rows="8" placeholder="Dán văn bản bài đọc, lời thoại hoặc yêu cầu đề bài vào đây..." <?= $ky_nang == 'Reading' ? 'required' : '' ?>></textarea>
                            </div>

                            <button type="submit" name="btnSavePassage" class="btn btn-success btn-block btn-study4 shadow-sm mt-4">
                                <i class="fas fa-save mr-2"></i> Lưu nội dung này vào đề
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="card study4-card h-100">
                    <div class="study4-header-warning">
                        <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-exclamation-circle mr-2"></i> Đề Tự Luận Đơn Lẻ</h6>
                    </div>
                    <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/4207/4207253.png" alt="Note" style="width: 80px; opacity: 0.5;" class="mb-3 mx-auto">
                        <h5 class="font-weight-bold text-dark">Kỹ năng <?= htmlspecialchars($ky_nang) ?></h5>
                        <p class="text-muted">Không sử dụng các bài đọc/file âm thanh nền dài. Hãy thêm và quản lý trực tiếp yêu cầu đề bài ở khung cấu trúc bên phải.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-7">
            <div class="card study4-card h-100">
                <div class="study4-header-dark">
                    <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-sitemap mr-2"></i> Cấu trúc câu hỏi & đề bài hiện có</h6>
                </div>
                <div class="card-body p-4 bg-light">
                    <?php 
                    if ($ky_nang == 'Writing' || $ky_nang == 'Speaking') {
                        $sql_count_direct = "SELECT c.id FROM cau_hoi c 
                                             INNER JOIN bai_doc_audio b ON c.bai_doc_id = b.id 
                                             WHERE b.dethi_id = $dethi_id";
                        $count_q_direct = mysqli_num_rows(mysqli_query($conn, $sql_count_direct));
                        
                        echo "<div class='text-center py-5 bg-white shadow-sm' style='border-radius: 15px; border: 2px dashed #d1d3e2;'>";
                        echo "<h5 class='text-dark font-weight-bold mb-3'>TỔNG SỐ CÂU HỎI / ĐỀ BÀI: <span class='badge badge-danger px-3 py-2 ml-2'>$count_q_direct</span></h5>";
                        echo "<a href='cauhoi_them.php?dethi_id=$dethi_id' class='btn btn-primary btn-study4 shadow mt-3'><i class='fas fa-plus mr-2'></i> Thêm Đề bài chi tiết / Câu hỏi</a>";
                        echo "</div>";
                    } else {
                        $sql_p = "SELECT * FROM bai_doc_audio WHERE dethi_id = $dethi_id ORDER BY id ASC";
                        $res_p = mysqli_query($conn, $sql_p);
                        
                        if ($res_p && mysqli_num_rows($res_p) > 0) {
                            while ($passage = mysqli_fetch_assoc($res_p)) {
                                $p_id = $passage['id'];
                                $count_q = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM cau_hoi WHERE bai_doc_id = $p_id"));
                    ?>
                                <div class='passage-item bg-white p-4 mb-4 shadow-sm'>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-chevron-circle-right text-primary mr-2"></i><?= htmlspecialchars($passage['tieu_de_bai_doc']) ?></h5>
                                        <span class='badge badge-success px-3 py-2 rounded-pill'><i class="fas fa-list-ol mr-1"></i> Đã có <?= $count_q ?> câu</span>
                                    </div>
                                    
                                    <?php if(!empty($passage['file_audio'])): ?>
                                        <div class="mb-4 mt-3 p-3 bg-light rounded">
                                            <audio controls class="w-100" style="height: 40px; outline: none;">
                                                <source src="/Webluyenthi/<?= htmlspecialchars($passage['file_audio']) ?>" type="audio/mpeg">
                                            </audio>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="text-right mt-2">
                                        <a href='cauhoi_them.php?passage_id=<?= $p_id ?>' class='btn btn-outline-primary btn-study4 font-weight-bold' style="padding: 0.5rem 1.2rem;background:yellow; font-size: 0.95rem">
                                            <i class="fas fa-plus mr-1"></i> Soạn câu hỏi
                                        </a>
                                    </div>
                                </div>
                    <?php 
                            }
                        } else {
                            echo "<div class='text-center py-5'><img src='https://cdn-icons-png.flaticon.com/512/7486/7486831.png' style='width: 100px; opacity: 0.3;' class='mb-3'><h5 class='text-muted font-weight-bold'>Chưa cấu hình nội dung</h5><p class='text-muted'>Sử dụng biểu mẫu bên trái để thêm các phần thi (Nghe, Đọc, Viết...).</p></div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const currentSubCatId = "<?= isset($dethi['danhmuc_chitiet_id']) ? $dethi['danhmuc_chitiet_id'] : 0 ?>";

function toggleNgayThi() {
    const loaiDeThi = document.getElementById('loai_de_thi').value;
    const ngayThiContainer = document.getElementById('ngay_thi_container');
    const ngayThiInput = document.getElementById('ngay_thi');
    
    if (loaiDeThi === 'Luyện tập') { 
        ngayThiContainer.style.display = 'none'; 
        ngayThiInput.removeAttribute('required');
    } else { 
        ngayThiContainer.style.display = 'block'; 
        ngayThiInput.setAttribute('required', 'required');
    }
}

function toggleFullTestMode(mode) {
    const divAudio = document.getElementById('div_audio_upload');
    const labelText = document.getElementById('label_text_content');
    const inputText = document.getElementById('input_noi_dung_text');

    if (mode === 'audio') {
        divAudio.style.display = 'block';
        labelText.innerHTML = '<i class="fas fa-align-justify mr-1"></i> Tapescript (Lời thoại - Tuỳ chọn)';
        inputText.removeAttribute('required');
    } else {
        divAudio.style.display = 'none';
        document.getElementById('input_file_audio').value = ''; 
        labelText.innerHTML = '<i class="fas fa-align-justify mr-1"></i> Nội dung (Đoạn văn / Yêu cầu đề bài)';
        inputText.setAttribute('required', 'required');
    }
}

function updateSubCategory() {
    const skill = document.getElementById('ky_nang').value;
    const subCatSelect = document.getElementById('danhmuc_chitiet_id');
    
    subCatSelect.innerHTML = '<option value="">-- Chọn phân loại con --</option>';
    
    const data = {
        'FullTest': [{ id: 1, name: 'Đề Reading & Listening' }, { id: 2, name: 'Đề 4 kỹ năng' }],
        'Reading': [{ id: 3, name: 'Full đề Reading' }, { id: 4, name: 'Passage 1' }, { id: 5, name: 'Passage 2' }, { id: 6, name: 'Passage 3' }],
        'Listening': [{ id: 7, name: 'Full đề Listening' }, { id: 8, name: 'Part 1' }, { id: 9, name: 'Part 2' }, { id: 10, name: 'Part 3' }, { id: 11, name: 'Part 4' }],
        'Writing': [{ id: 12, name: 'Full đề Writing' }, { id: 13, name: 'Task 1' }, { id: 14, name: 'Task 2' }],
        'Speaking': [{ id: 15, name: 'Full đề Speaking' }, { id: 16, name: 'Part 1' }, { id: 17, name: 'Part 2' }, { id: 18, name: 'Part 3' }]
    };

    if (skill && data[skill]) {
        data[skill].forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            if(item.id == currentSubCatId) {
                option.selected = true;
            }
            subCatSelect.appendChild(option);
        });
    } else {
        subCatSelect.innerHTML = '<option value="">-- Không cần phân loại --</option>';
    }
}

window.onload = function() {
    toggleNgayThi();
    updateSubCategory();
};
</script>

<?php require('C:\xampp\htdocs\Webluyenthi\admin\include\footer.php'); ?>