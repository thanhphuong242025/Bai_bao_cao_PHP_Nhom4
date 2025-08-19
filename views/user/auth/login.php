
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

    <div style="flex: 1; display: flex; justify-content: center; align-items: center; 
                background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 20px;">
      <img src="https://bayotech.vn/wp-content/uploads/2025/04/hinh-anh-cute-2.jpg" 
           alt="Minh họa" 
           style="max-width: 80%; height: auto; border-radius: 8px;">
    </div>

    <div style="flex: 1; padding: 20px 50px; display: flex; flex-direction: column; min-height: 405px;">
      <h2 style="margin-bottom: 40px; font-weight: bold; color: #fff; font-size: 1.25rem; text-align: center;">
        Đăng nhập
      </h2>

      <form method="POST" action="/login" novalidate>
        <div style="margin-bottom: 15px;">
          <input type="text" name="username_or_email" placeholder="Tên đăng nhập hoặc Email" required
                style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 5px; background: rgba(255,255,255,1); color: #000;">
        </div>

        <div style="margin-bottom: 15px;">
          <input type="password" name="password" placeholder="Mật khẩu" required
                style="width: 100%; padding: 10px 12px; font-size: 0.95rem; border: none; border-radius: 5px; background: rgba(255,255,255,1); color: #000;">
        </div>

        <button type="submit" 
                style="width: 100%; background-color: #007bff; border: none; color: white; padding: 10px 0; font-weight: 600; font-size: 1rem; border-radius: 5px; cursor: pointer;">
          Đăng nhập
        </button>
      </form>

      <div style="margin-top: 15px; text-align: center; font-size: 0.9rem; color: #fff; line-height: 1.6;">
        <p style="margin: 8px 0;">
          Quên mật khẩu?
          <a href="/quenmk" style="color: #8fff99ff; text-decoration: none; font-weight: 500; transition: color 0.3s;">
            Lấy lại ngay
          </a>
        </p>
        <p style="margin: 8px 0;">
          Chưa có tài khoản?
          <a href="/register" style="color: #ffdf5d; text-decoration: none; font-weight: 500; transition: color 0.3s;">
            Đăng ký ngay
          </a>
        </p>
      </div>
    </div>


  </div>
</div>
