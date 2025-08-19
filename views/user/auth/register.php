
<video autoplay muted loop playsinline
       style="position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; object-fit: cover; z-index: -1;">
  <source src="/assets/videos/background.mp4" type="video/mp4">
</video>

<div style="display: flex; justify-content: center; align-items: center; padding: 80px 0; position: relative; z-index: 1;">
  <div style="display: flex; 
              background: rgba(255, 255, 255, 0.22); 
              backdrop-filter: blur(10px); 
              border-radius: 10px; 
              box-shadow: 0 0 15px rgba(0,0,0,0.22); 
              overflow: hidden; 
              max-width: 750px; width: 100%; 
              align-items: stretch;">
    
    <div style="flex: 1; padding: 20px 50px; display: flex; flex-direction: column; justify-content: center;">
      <h2 style="margin-bottom: 20px; font-weight: bold; color: #fff; font-size: 1.25rem; text-align: center;">Đăng ký</h2>

      <form method="POST" action="/register" novalidate>
        <div style="margin-bottom: 12px;">
          <input type="text" name="username" placeholder="Tên đăng nhập" required
                 style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 6px; background: rgba(255, 255, 255, 1); color: #000;">
        </div>
        <div style="margin-bottom: 12px;">
          <input type="email" name="email" placeholder="Email" required
                 style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 6px; background: rgba(255,255,255, 1); color: #000;">
        </div>
        <div style="margin-bottom: 12px;">
          <input type="password" name="password" placeholder="Mật khẩu" required
                 style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 6px; background: rgba(255,255,255, 1); color: #000;">
        </div>
        <div style="margin-bottom: 18px;">
          <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required
                 style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 6px; background: rgba(255,255,255, 1); color: #000;">
        </div>
        <button type="submit" 
                style="width: 100%; background-color: #007bff; border: none; color: white; padding: 10px 0; font-weight: 600; font-size: 1rem; border-radius: 6px; cursor: pointer;">
          Đăng ký
        </button>
      </form>

      <p style="margin-top: 15px; font-size: 0.85rem; text-align: center; color: #fff;">
        Đã có tài khoản?
        <a href="/login" style="color: #ffdf5d; text-decoration: none;">Đăng nhập</a>
      </p>
    </div>

    <div style="flex: 1; display: flex; justify-content: center; align-items: center; 
                background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 20px;">
      <img src="https://bayotech.vn/wp-content/uploads/2025/04/hinh-anh-cute-2.jpg" 
           alt="Minh họa" 
           style="max-width: 80%; height: auto; border-radius: 8px;">
    </div>

  </div>
</div>
