<form method="GET" action="danhsachluyenthi.php" id="filterForm">
    <?php if (isset($_GET['level'])): ?>
        <input type="hidden" name="level" value="<?= htmlspecialchars($_GET['level']) ?>">
    <?php endif; ?>

    <div class="sidebar-filter">
        <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bars-staggered me-2 text-brand"></i>Phân loại đề</h5>
        
        <div class="accordion accordion-filter" id="accordionFilter">
            
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= (isset($_GET['sub_cat']) && array_intersect([1,2], $_GET['sub_cat'])) ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFullTest">
                        FullTest
                    </button>
                </h2>
                <div id="collapseFullTest" class="accordion-collapse collapse <?= (isset($_GET['sub_cat']) && array_intersect([1,2], $_GET['sub_cat'])) ? 'show' : '' ?>" data-bs-parent="#accordionFilter">
                    <div class="accordion-body">
                        <div class="form-check-filter">
                            <label for="dm1">Đề Reading & Listening</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="1" id="dm1" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(1, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm2">Đề 4 kỹ năng</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="2" id="dm2" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(2, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= (isset($_GET['sub_cat']) && array_intersect([3,4,5,6], $_GET['sub_cat'])) ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReading">
                        Reading
                    </button>
                </h2>
                <div id="collapseReading" class="accordion-collapse collapse <?= (isset($_GET['sub_cat']) && array_intersect([3,4,5,6], $_GET['sub_cat'])) ? 'show' : '' ?>" data-bs-parent="#accordionFilter">
                    <div class="accordion-body">
                        <div class="form-check-filter">
                            <label for="dm3">Full đề</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="3" id="dm3" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(3, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm4">Passage 1</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="4" id="dm4" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(4, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm5">Passage 2</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="5" id="dm5" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(5, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm6">Passage 3</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="6" id="dm6" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(6, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= (isset($_GET['sub_cat']) && array_intersect([7,8,9,10,11], $_GET['sub_cat'])) ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseListening">
                        Listening
                    </button>
                </h2>
                <div id="collapseListening" class="accordion-collapse collapse <?= (isset($_GET['sub_cat']) && array_intersect([7,8,9,10,11], $_GET['sub_cat'])) ? 'show' : '' ?>" data-bs-parent="#accordionFilter">
                    <div class="accordion-body">
                        <div class="form-check-filter">
                            <label for="dm7">Full đề</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="7" id="dm7" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(7, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm8">Part 1</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="8" id="dm8" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(8, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm9">Part 2</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="9" id="dm9" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(9, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm10">Part 3</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="10" id="dm10" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(10, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm11">Part 4</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="11" id="dm11" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(11, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= (isset($_GET['sub_cat']) && array_intersect([12,13,14], $_GET['sub_cat'])) ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWriting">
                        Writing
                    </button>
                </h2>
                <div id="collapseWriting" class="accordion-collapse collapse <?= (isset($_GET['sub_cat']) && array_intersect([12,13,14], $_GET['sub_cat'])) ? 'show' : '' ?>" data-bs-parent="#accordionFilter">
                    <div class="accordion-body">
                        <div class="form-check-filter">
                            <label for="dm12">Full đề</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="12" id="dm12" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(12, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm13">Task 1</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="13" id="dm13" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(13, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm14">Task 2</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="14" id="dm14" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(14, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= (isset($_GET['sub_cat']) && array_intersect([15,16,17,18], $_GET['sub_cat'])) ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSpeaking">
                        Speaking
                    </button>
                </h2>
                <div id="collapseSpeaking" class="accordion-collapse collapse <?= (isset($_GET['sub_cat']) && array_intersect([15,16,17,18], $_GET['sub_cat'])) ? 'show' : '' ?>" data-bs-parent="#accordionFilter">
                    <div class="accordion-body">
                        <div class="form-check-filter">
                            <label for="dm15">Full đề</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="15" id="dm15" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(15, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm16">Part 1</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="16" id="dm16" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(16, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm17">Part 2</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="17" id="dm17" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(17, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                        <div class="form-check-filter">
                            <label for="dm18">Part 3</label>
                            <input class="form-check-input" type="checkbox" name="sub_cat[]" value="18" id="dm18" onchange="this.form.submit()" <?= (isset($_GET['sub_cat']) && in_array(18, $_GET['sub_cat'])) ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <?php if(isset($_GET['sub_cat']) || isset($_GET['level'])): ?>
            <a href="danhsachluyenthi.php" class="btn btn-sm btn-secondary w-100 mt-3 rounded-pill">Xóa bộ lọc <i class="fa-solid fa-rotate-left ms-1"></i></a>
        <?php endif; ?>
    </div>
</form>