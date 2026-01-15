<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QNU Chat</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Roboto', sans-serif;
      height: 100vh;
      display: flex;
      background: #f0f2f5;
      color: #333;
    }

    /* Sidebar */
    .sidebar {
      width: 320px;
      background: white;
      display: flex;
      flex-direction: column;
      border-right: 1px solid #ddd;
    }

    .sidebar-header {
      height: 60px;
      background: #f0f2f5;
      display: flex;
      align-items: center;
      padding: 0 16px;
      gap: 12px;
    }

    .sidebar-header i {
      font-size: 22px;
      color: #555;
      cursor: pointer;
    }

    .search-box {
      flex: 1;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 30px;
      padding: 8px 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .search-box i {
      color: #888;
    }

    .search-box input {
      background: transparent;
      border: none;
      outline: none;
      color: #333;
      font-size: 15px;
      width: 100%;
    }

    .sidebar-tabs {
      display: flex;
      height: 50px;
      border-bottom: 1px solid #eee;
    }

    .tab {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #888;
      font-size: 15px;
      cursor: pointer;
    }

    .tab.active {
      color: #0068ff;
      border-bottom: 3px solid #0068ff;
      font-weight: 500;
    }

    .tab i {
      margin-right: 8px;
      font-size: 18px;
    }

    .chat-list {
      flex: 1;
      overflow-y: auto;
    }

    .chat-item {
      display: flex;
      align-items: center;
      padding: 12px 16px;
      cursor: pointer;
      position: relative;
    }

    .chat-item:hover {
      background: #f5f5f5;
    }

    .chat-item.active {
      background: #e6f0ff;
    }

    .chat-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: #0068ff;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: bold;
      margin-right: 12px;
    }

    .chat-info {
      flex: 1;
      min-width: 0;
    }

    .chat-name {
      font-size: 16px;
      font-weight: 500;
    }

    .chat-preview {
      font-size: 14px;
      color: #888;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: 4px;
    }

    .chat-time {
      font-size: 12px;
      color: #aaa;
      margin-left: auto;
      align-self: flex-start;
      margin-top: 6px;
    }

    .unread-count {
      background: #f33;
      color: white;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 12px;
      min-width: 18px;
      text-align: center;
    }

    /* Main chat */
    .main-chat {
      flex: 1;
      display: flex;
      flex-direction: column;
      background: #ffffff;
    }

    .chat-header {
      height: 60px;
      background: white;
      display: flex;
      align-items: center;
      padding: 0 20px;
      border-bottom: 1px solid #eee;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .chat-header .chat-avatar {
      margin-right: 16px;
    }

    .chat-header h3 {
      font-size: 18px;
      font-weight: 500;
      color: #333;
    }

    .chat-header small {
      font-size: 14px;
      color: #888;
      margin-top: 4px;
    }

    .header-actions i {
      font-size: 22px;
      color: #555;
      margin-left: 24px;
      cursor: pointer;
    }

    .messages {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 12px;
      background: #f0f2f5;
    }

    .message {
      max-width: 70%;
      padding: 10px 14px;
      border-radius: 18px;
      line-height: 1.5;
      position: relative;
    }

    .message.sent {
      align-self: flex-end;
      background: #0084ff;
      color: white;
    }

    .message.received {
      align-self: flex-start;
      background: white;
      border: 1px solid #eee;
    }

    .message img {
      max-width: 300px;
      border-radius: 12px;
      margin-top: 8px;
    }

    .message .sticker {
      width: 140px;
      height: auto;
      margin-top: 8px;
    }

    .time {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.8);
      margin-top: 4px;
      text-align: right;
    }

    .received .time {
      color: #aaa;
    }

    /* Input area */
    .input-area {
      background: white;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-top: 1px solid #eee;
      position: relative;
    }

    .input-area label,
    .sticker-btn {
      font-size: 24px;
      color: #0068ff;
      cursor: pointer;
      position: relative;
    }

    .input-area input[type="text"] {
      flex: 1;
      background: #f0f2f5;
      border: none;
      border-radius: 30px;
      padding: 12px 18px;
      font-size: 16px;
      outline: none;
    }

    .send-btn {
      background: #0084ff;
      color: white;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
    }

    /* Sticker Panel - thêm nhiều sticker từ search */
    .sticker-panel {
      position: absolute;
      bottom: 70px;
      left: 20px;
      background: white;
      width: 380px;
      height: 320px;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.18);
      display: none;
      overflow: hidden;
      z-index: 100;
      border: 1px solid #ddd;
    }

    .sticker-panel.open {
      display: block;
    }

    .sticker-tabs {
      display: flex;
      background: #f8f8f8;
      border-bottom: 1px solid #eee;
    }

    .sticker-tab {
      padding: 14px;
      flex: 1;
      text-align: center;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
    }

    .sticker-tab.active {
      border-bottom: 3px solid #0068ff;
      color: #0068ff;
    }

    .sticker-grid {
      padding: 16px;
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 14px;
      height: calc(100% - 56px);
      overflow-y: auto;
    }

    .sticker-item {
      cursor: pointer;
      transition: 0.2s;
    }

    .sticker-item:hover {
      transform: scale(1.25);
    }

    .sticker-item img {
      width: 100%;
      height: auto;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <i class="fas fa-comment-dots"></i>
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Tìm kiếm">
      </div>
      <i class="fas fa-pen"></i>
    </div>

    <div class="sidebar-tabs">
      <div class="tab active"><i class="fas fa-comment"></i> Tin nhắn</div>
      <div class="tab"><i class="fas fa-users"></i> Nhóm</div>
    </div>

    <div class="chat-list">
      <div class="chat-item active" onclick="selectChat('Khoa Công nghệ Thông tin')">
        <div class="chat-avatar">K</div>
        <div class="chat-info">
          <div class="chat-name">Khoa Công nghệ Thông tin</div>
          <div class="chat-preview">Nhóm khoa • 156 thành viên</div>
        </div>
        <div class="chat-time">10:40</div>
      </div>
      <div class="chat-item" onclick="selectChat('Lớp 20CNTT')">
        <div class="chat-avatar">L</div>
        <div class="chat-info">
          <div class="chat-name">Lớp 20CNTT</div>
          <div class="chat-preview">Bạn: File tài liệu đã gửi</div>
        </div>
        <div class="chat-time">Hôm qua</div>
      </div>
      <div class="chat-item" onclick="selectChat('Nguyễn Văn A')">
        <div class="chat-avatar">N</div>
        <div class="chat-info">
          <div class="chat-name">Nguyễn Văn A <span class="unread-count">3</span></div>
          <div class="chat-preview">OK, mình sẽ xem</div>
        </div>
        <div class="chat-time">Thứ 2</div>
      </div>
    </div>
  </div>

  <!-- Main chat -->
  <div class="main-chat">
    <div class="chat-header">
      <div class="chat-avatar" id="current-avatar">K</div>
      <div>
        <h3 id="current-chat-name">Khoa Công nghệ Thông tin</h3>
        <small>156 thành viên</small>
      </div>
      <div class="header-actions">
        <i class="fas fa-search"></i>
        <i class="fas fa-ellipsis-v"></i>
      </div>
    </div>

    <div class="messages" id="messages">
      <div class="message received">
        <strong>Trần Thị B</strong><br>
        Chào mọi người! Tuần này có lịch thi không ạ?
        <div class="time">10:30</div>
      </div>
      <div class="message sent">
        Mình thấy trên website có rồi ạ, để mình gửi link
        <div class="time">10:32</div>
      </div>
      <div class="message received">
        <strong>Lê Văn C</strong><br>
        <div class="file">
          <i class="fas fa-file-pdf"></i>
          <div>Lich_thi_cuoi_ky.pdf<br><small>2.4 MB</small></div>
        </div>
        <div class="time">10:35</div>
      </div>
      <div class="message sent">
        <img src="https://images.unsplash.com/photo-1607799279861-9a2b3a8b4d78?w=400" alt="ảnh gửi">
        <div class="time">10:40</div>
      </div>
      <!-- Ví dụ sticker -->
      <div class="message sent">
        <img src="https://mir-s3-cdn-cf.behance.net/project_modules/hd/d2dc0457782291.59e3dbd025fa9.gif" class="sticker" alt="sticker">
        <div class="time">10:41</div>
      </div>
    </div>

    <div class="input-area">
      <label for="file-image"><i class="far fa-image"></i></label>
      <input type="file" id="file-image" accept="image/*">

      <label for="file-attach"><i class="fas fa-paperclip"></i></label>
      <input type="file" id="file-attach" accept="*">

      <div class="sticker-btn" onclick="toggleStickerPanel()">
        <i class="far fa-smile"></i>
      </div>

      <input type="text" id="message-input" placeholder="Nhập tin nhắn...">

      <button class="send-btn" onclick="sendMessage()">
        <i class="fas fa-paper-plane"></i>
      </button>
    </div>

    <!-- Sticker Panel -->
    <div class="sticker-panel" id="stickerPanel">
      <div class="sticker-tabs">
        <div class="sticker-tab active">Gấu Trúc</div>
        <div class="sticker-tab">Thỏ Cony</div>
        <div class="sticker-tab">Mèo</div>
      </div>
      <div class="sticker-grid">
        <div class="sticker-item" onclick="sendSticker('https://mir-s3-cdn-cf.behance.net/project_modules/hd/d2dc0457782291.59e3dbd025fa9.gif')">
          <img src="https://mir-s3-cdn-cf.behance.net/project_modules/hd/d2dc0457782291.59e3dbd025fa9.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://mir-s3-cdn-cf.behance.net/projects/404/263cd757782291.Y3JvcCw0MDQsMzE2LDYxMSw4MQ.png')">
          <img src="https://mir-s3-cdn-cf.behance.net/projects/404/263cd757782291.Y3JvcCw0MDQsMzE2LDYxMSw4MQ.png">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://i.pinimg.com/originals/3e/91/7b/3e917ba19a9259af1879533d7d54f0c8.gif')">
          <img src="https://i.pinimg.com/originals/3e/91/7b/3e917ba19a9259af1879533d7d54f0c8.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://i.pinimg.com/originals/57/02/01/5702017e0339a9251fd3ac17963574d7.gif')">
          <img src="https://i.pinimg.com/originals/57/02/01/5702017e0339a9251fd3ac17963574d7.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://mir-s3-cdn-cf.behance.net/project_modules/source/e5aea857782291.5c34436c33a8e.gif')">
          <img src="https://mir-s3-cdn-cf.behance.net/project_modules/source/e5aea857782291.5c34436c33a8e.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://i.pinimg.com/originals/3f/2c/10/3f2c1007b4c8d3de7d4ea81b61008ca1.gif')">
          <img src="https://i.pinimg.com/originals/3f/2c/10/3f2c1007b4c8d3de7d4ea81b61008ca1.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://mir-s3-cdn-cf.behance.net/project_modules/source/986c2e57782291.59e3dbd024b9f.gif')">
          <img src="https://mir-s3-cdn-cf.behance.net/project_modules/source/986c2e57782291.59e3dbd024b9f.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://media.tenor.com/AUKJqSLtadsAAAAe/go-to.png')">
          <img src="https://media.tenor.com/AUKJqSLtadsAAAAe/go-to.png">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://cdn.dribbble.com/userupload/21922630/file/still-325624611b14813ad05b1426736f1267.gif')">
          <img src="https://cdn.dribbble.com/userupload/21922630/file/still-325624611b14813ad05b1426736f1267.gif">
        </div>
        <div class="sticker-item" onclick="sendSticker('https://insieutoc.vn/wp-content/uploads/2024/08/sticker-zalo-doc-dao.jpg')">
          <img src="https://insieutoc.vn/wp-content/uploads/2024/08/sticker-zalo-doc-dao.jpg">
        </div>
        <!-- Bạn có thể thêm nhiều hơn nếu cần -->
      </div>
    </div>
  </div>

  <script>
    function selectChat(name) {
      document.getElementById('current-chat-name').textContent = name;
      document.getElementById('current-avatar').textContent = name.charAt(0).toUpperCase();
      document.querySelectorAll('.chat-item').forEach(item => item.classList.remove('active'));
      event.currentTarget.classList.add('active');
    }

    function sendMessage() {
      const input = document.getElementById('message-input');
      const text = input.value.trim();
      if (!text) return;

      const messages = document.getElementById('messages');
      const msgDiv = document.createElement('div');
      msgDiv.className = 'message sent';
      msgDiv.innerHTML = text + '<div class="time">' + new Date().toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
      }) + '</div>';
      messages.appendChild(msgDiv);

      input.value = '';
      messages.scrollTop = messages.scrollHeight;
    }

    document.getElementById('message-input').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') sendMessage();
    });

    document.getElementById('file-image').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
          const messages = document.getElementById('messages');
          const msgDiv = document.createElement('div');
          msgDiv.className = 'message sent';
          msgDiv.innerHTML = `<img src="${event.target.result}" alt="ảnh gửi">
                              <div class="time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>`;
          messages.appendChild(msgDiv);
          messages.scrollTop = messages.scrollHeight;
        }
        reader.readAsDataURL(file);
      }
    });

    document.getElementById('file-attach').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const messages = document.getElementById('messages');
        const msgDiv = document.createElement('div');
        msgDiv.className = 'message sent';
        msgDiv.innerHTML = `<div class="file">
                              <i class="fas fa-file"></i>
                              <div>${file.name}<br><small>${(file.size/1024/1024).toFixed(2)} MB</small></div>
                            </div>
                            <div class="time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>`;
        messages.appendChild(msgDiv);
        messages.scrollTop = messages.scrollHeight;
      }
    });

    function toggleStickerPanel() {
      const panel = document.getElementById('stickerPanel');
      panel.classList.toggle('open');
    }

    function sendSticker(url) {
      const messages = document.getElementById('messages');
      const msgDiv = document.createElement('div');
      msgDiv.className = 'message sent';
      msgDiv.innerHTML = `<img src="${url}" class="sticker" alt="sticker">
                          <div class="time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>`;
      messages.appendChild(msgDiv);
      messages.scrollTop = messages.scrollHeight;
      toggleStickerPanel();
    }
  </script>
</body>

</html>