<style>
    /* CSS cho Chatbot AI */
    .ai-msg span { border-bottom-left-radius: 0 !important; max-width: 85%; }
    .user-msg { text-align: right; }
    .user-msg span { background-color: #e12d2d; color: white; border-bottom-right-radius: 0 !important; display: inline-block; border-radius: 10px; max-width: 85%; padding: 8px 12px; }
    #chat-content::-webkit-scrollbar { width: 5px; }
    #chat-content::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
</style>

<div id="ai-chat-wrapper" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
    <button onclick="toggleChat()" class="btn-brand shadow-lg d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 50%; border: none; font-size: 24px;">
        <i class="fas fa-robot text-white"></i>
    </button>

    <div id="chat-box" class="card shadow-lg d-none" style="position: absolute; bottom: 80px; right: 0; width: 350px; border-radius: 15px; border: none; overflow: hidden;">
        <div class="card-header bg-brand text-white p-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="fas fa-brain me-2"></i> Trợ lý IELTS Fighter</h6>
            <button onclick="toggleChat()" class="btn-close btn-close-white" style="font-size: 10px;"></button>
        </div>
        <div id="chat-content" class="card-body bg-light" style="height: 350px; overflow-y: auto; font-size: 14px; display: flex; flex-direction: column; gap: 10px;">
            <div class="ai-msg">
                <span class="d-inline-block p-2 rounded-3 bg-white shadow-sm border">Chào <strong><?= isset($isLoggedIn) && $isLoggedIn ? htmlspecialchars($studentName) : 'bạn' ?></strong>! Mình là trợ lý ảo của IELTS Fighter. Mình có thể hỗ trợ thông tin gì cho bạn hôm nay nhỉ? 😊</span>
            </div>
        </div>
        <div class="card-footer bg-white p-2 border-top">
            <div class="input-group">
                <input type="text" id="user-input" class="form-control border-0 bg-light rounded-pill px-3" placeholder="Nhập câu hỏi (VD: học phí, thi thử)...">
                <button onclick="sendMessage()" class="btn text-brand"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
</div>

<script>
    // Hàm đóng/mở Chat
    function toggleChat() {
        const chatBox = document.getElementById('chat-box');
        chatBox.classList.toggle('d-none');
        if(!chatBox.classList.contains('d-none')) {
            document.getElementById('user-input').focus();
        }
    }

    // Hàm xử lý gửi tin nhắn
    function sendMessage() {
        const input = document.getElementById('user-input');
        const content = document.getElementById('chat-content');
        const userText = input.value.trim();
        
        if (userText === "") return;

        // Hiển thị tin nhắn User
        const userDiv = document.createElement('div');
        userDiv.className = 'user-msg';
        userDiv.innerHTML = `<span class="shadow-sm">${userText}</span>`;
        content.appendChild(userDiv);

        input.value = "";
        content.scrollTop = content.scrollHeight;

        // Xử lý logic từ khóa AI
        setTimeout(() => {
            const aiDiv = document.createElement('div');
            aiDiv.className = 'ai-msg';
            
            let text = userText.toLowerCase();
            let reply = "Câu này hơi khó, bộ dữ liệu của mình chưa có sẵn. Bạn có thể vào mục 'Nhận Tư Vấn' để các tư vấn viên hỗ trợ trực tiếp cho bạn nhé! ❤️";
            
            // Từ điển từ khóa thông minh hơn
            if(text.includes("chào") || text.includes("hi ") || text.includes("hello")) {
                reply = "Chào bạn! Mình sẵn sàng giải đáp các thắc mắc về khóa học, lộ trình, hoặc lịch thi thử. Bạn cần hỏi gì nào? ✨";
            } 
            else if(text.includes("lộ trình") || text.includes("khóa học") || text.includes("tư vấn")) {
                reply = "IELTS Fighter thiết kế lộ trình cá nhân hóa từ 0 - 7.0+ luôn ạ! Thông thường để đi từ 0 lên 6.5 bạn sẽ cần khoảng 6-8 tháng. Bạn đã biết điểm hiện tại của mình chưa?";
            } 
            else if(text.includes("địa chỉ") || text.includes("ở đâu") || text.includes("cơ sở")) {
                reply = "IELTS Fighter hiện có hơn 100 cơ sở toàn quốc! Tại Hải Phòng, bạn có thể ghé trực tiếp 428 Lạch Tray, Quận Ngô Quyền nhé.";
            }
            else if(text.includes("học phí") || text.includes("giá") || text.includes("bao nhiêu tiền")) {
                reply = "Học phí bên mình cực kỳ tối ưu, chỉ từ 89K/giờ học thôi bạn nhé! Sẽ có ưu đãi riêng theo từng tháng, bạn cứ ấn 'Nhận Tư Vấn' để được báo giá chính xác nhất nha.";
            }
            else if(text.includes("thi thử") || text.includes("test")) {
                reply = "Tin vui cho bạn đây: IELTS Fighter thường xuyên tổ chức THI THỬ MIỄN PHÍ chuẩn format 100% của IDP/BC. Bạn click vào nút 'Thi thử ngay' trên menu để đăng ký suất thi tuần này nhé!";
            }
            else if(text.includes("giảng viên") || text.includes("thầy cô") || text.includes("người dạy")) {
                reply = "100% đội ngũ giảng viên tại IELTS Fighter sở hữu chứng chỉ 8.5+ IELTS, có chuyên môn Sư phạm và siêu tận tâm với phương pháp RIPL độc quyền. Bạn yên tâm tuyệt đối nha! 👨‍🏫";
            }
            else if(text.includes("cảm ơn") || text.includes("thank")) {
                reply = "Không có gì bạn nha! Chúc bạn học thật tốt và sớm đạt target điểm IELTS của mình! 🥰";
            }

            aiDiv.innerHTML = `<span class="d-inline-block p-2 rounded-3 bg-white shadow-sm border">${reply}</span>`;
            content.appendChild(aiDiv);
            content.scrollTop = content.scrollHeight;
        }, 800);
    }

    // Gửi tin nhắn bằng phím Enter
    document.getElementById('user-input').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') sendMessage();
    });
</script>