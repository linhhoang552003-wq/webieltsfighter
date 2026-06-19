<div class="left-panel">
    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <?php foreach($parts as $index => $part): 
            $title_lower = strtolower($part['tieu_de_bai_doc']);
            $tab_class = "tab-read"; $icon = "fa-file-alt";
            if (strpos($title_lower, 'listen') !== false || strpos($title_lower, 'audio') !== false) { $tab_class = "tab-listen"; $icon = "fa-headphones"; }
            elseif (strpos($title_lower, 'writ') !== false || strpos($title_lower, 'task') !== false) { $tab_class = "tab-write"; $icon = "fa-pen-nib"; }
            elseif (strpos($title_lower, 'speak') !== false) { $tab_class = "tab-speak"; $icon = "fa-microphone-alt"; }
        ?>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?= $index == 0 ? 'active' : '' ?> <?= $tab_class ?>" id="tab-<?= $part['id'] ?>" data-toggle="pill" href="#content-<?= $part['id'] ?>" role="tab">
                    <i class="fas <?= $icon ?> mr-1"></i> <?= htmlspecialchars($part['tieu_de_bai_doc']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <?php foreach($parts as $index => $part): ?>
            <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>" id="content-<?= $part['id'] ?>" role="tabpanel">
                <h4 class="text-primary font-weight-bold mb-3 text-uppercase border-bottom pb-2" style="font-size: 1.15rem; letter-spacing: 0.3px; color: #1e3a8a !important;">
                    <?= htmlspecialchars($part['tieu_de_bai_doc']) ?>
                </h4>
                
                <?php if(!empty($part['file_audio'])): ?>
                    <div class="p-3 bg-light border rounded mb-4 shadow-sm" style="border-radius: 8px !important;">
                        <h6 class="text-info font-weight-bold" style="color: #0369a1 !important;"><i class="fas fa-headphones-alt mr-2"></i>AUDIO TRACK:</h6>
                        <audio controls class="w-100 mt-2">
                            <source src="/Webluyenthi/<?= htmlspecialchars($part['file_audio']) ?>" type="audio/mpeg">
                        </audio>
                    </div>
                <?php endif; ?>
                
                <div class="reading-text">
                    <?= html_entity_decode($part['noi_dung_text'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>