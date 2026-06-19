<div class="right-panel">
    <h5 class="font-weight-bold mb-3 border-bottom pb-2" style="font-size: 1.1rem; color: #0f172a;">
        <i class="fas fa-edit mr-2 text-primary"></i> ANSWER SHEET
    </h5>
    
    <div class="answer-container-layout">
        <div class="questions-scroll-area tab-content">
            <?php 
            $all_questions_by_part = []; 
            foreach($parts as $index => $part): 
                $part_id = $part['id'];
                $sql_q = "SELECT * FROM cau_hoi WHERE bai_doc_id = $part_id ORDER BY thu_tu ASC";
                $res_q = mysqli_query($conn, $sql_q);
                $questions = [];
                if($res_q) {
                    while($row_q = mysqli_fetch_assoc($res_q)) {
                        $questions[] = $row_q;
                        $all_questions_by_part[$part_id][] = $row_q['thu_tu'];
                    }
                }
            ?>
                <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>" id="answer-<?= $part['id'] ?>" role="tabpanel">
                    <?php if (count($questions) > 0): ?>
                        <?php foreach($questions as $q): $loai = isset($q['loai_cau_hoi']) ? $q['loai_cau_hoi'] : 'fill_in'; ?>
                            
                            <div class="answer-row" id="question-box-<?= $q['thu_tu'] ?>" data-qnum="<?= $q['thu_tu'] ?>">
                                <div class="number-flag-zone">
                                    <div class="answer-number"><?= $q['thu_tu'] ?></div>
                                    <button type="button" class="flag-btn" onclick="toggleFlag(<?= $q['thu_tu'] ?>, this)">
                                        <i class="far fa-flag"></i>
                                    </button>
                                </div>
                                
                                <div class="question-body-wrapper">
                                    <?php if (!empty($q['noi_dung_cau_hoi'])): ?>
                                        <div class="mb-2 text-dark font-weight-500">
                                            <?= html_entity_decode($q['noi_dung_cau_hoi'], ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-1 text-action-container">
                                        <?php if ($loai == 'essay'): ?>
                                            <textarea name="answer[<?= $q['id'] ?>]" class="form-control exam-input-check" rows="12" placeholder="Write your essay here..."></textarea>
                                        
                                        <?php elseif ($loai == 'speaking'): ?>
                                            <div class="speaking-ui p-3 border rounded bg-light" data-qid="<?= $q['id'] ?>" style="border-radius: 8px !important;">
                                                <button type="button" class="btn btn-record btn-danger mr-2 font-weight-bold" style="border-radius: 6px;"><i class="fas fa-microphone"></i> Bắt đầu thu âm</button>
                                                <button type="button" class="btn btn-warning btn-stop font-weight-bold text-dark" style="display:none; border-radius: 6px;"><i class="fas fa-stop-circle"></i> <span class="blink-text">Đang thu...</span></button>
                                                <audio controls class="w-100 audio-preview mt-2" style="display:none;"></audio>
                                                <input type="hidden" name="audio_answer[<?= $q['id'] ?>]" class="audio-hidden-input exam-input-check">
                                            </div>
                                        
                                        <?php elseif ($loai == 'multiple_choice'): ?>
                                            <div class="radio-group">
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="A"> A</label>
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="B"> B</label>
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="C"> C</label>
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="D"> D</label>
                                            </div>
                                        
                                        <?php elseif ($loai == 'true_false'): ?>
                                            <div class="radio-group">
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="TRUE"> TRUE</label>
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="FALSE"> FALSE</label>
                                                <label><input type="radio" class="exam-input-check" name="answer[<?= $q['id'] ?>]" value="NOT GIVEN"> NOT GIVEN</label>
                                            </div>
                                        
                                        <?php else: ?>
                                            <input type="text" name="answer[<?= $q['id'] ?>]" class="answer-input exam-input-check" placeholder="Type your answer...">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="navigation-panel">
            <div class="navigation-title"><i class="fas fa-th mr-1"></i> Số câu</div>
            <div class="grid-nav-numbers">
                <?php 
                foreach($parts as $part):
                    $p_id = $part['id']; 
                    if (isset($all_questions_by_part[$p_id])) {
                        foreach($all_questions_by_part[$p_id] as $q_num) {
                            echo '<button type="button" class="nav-num-btn" id="nav-btn-'.$q_num.'" onclick="navigateToQuestion('.$q_num.', '.$p_id.')">'.$q_num.'</button>';
                        }
                    }
                endforeach;
                ?>
            </div>
        </div>
    </div>
</div>