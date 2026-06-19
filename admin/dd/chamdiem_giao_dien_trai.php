<div class="card shadow">
    <div class="card-header bg-info text-white py-3">
        <h6 class="m-0 font-weight-bold"><i class="fas fa-users"></i> Danh sách bài nộp</h6>
    </div>
    <div class="list-group list-group-flush" style="max-height: 600px; overflow-y: auto;">
        <?php 
        if ($res_ds_hocvien && mysqli_num_rows($res_ds_hocvien) > 0): 
            while($hv = mysqli_fetch_assoc($res_ds_hocvien)):
                $is_active = ($info && $info['id'] == $hv['kq_id']) ? 'active bg-info border-info' : '';
        ?>
            <a href="?id=<?= $hv['kq_id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $is_active ?>">
                <div>
                    <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">
                        <?= htmlspecialchars($hv['ten_hoc_vien'] ?? 'Ẩn danh') ?>
                    </span>
                    <small class="<?= !empty($is_active) ? 'text-white' : 'text-muted' ?>">Mã KQ: #<?= $hv['kq_id'] ?></small>
                </div>
            </a>
        <?php 
            endwhile; 
        else:
            echo '<div class="p-3 text-muted text-center italic text-small">Chưa có ai làm bài thi này.</div>';
        endif; 
        ?>
    </div>
</div>