<?php
// controllers/GioiThieuController.php

class IntroductionController {

    public function index() {
        $data = [
            'title' => 'Giới thiệu công ty',
            'content' => 'Chào mừng bạn đến với công ty chúng tôi. Chúng tôi chuyên cung cấp các tour du lịch chất lượng cao, mang đến trải nghiệm tuyệt vời cho khách hàng. Với đội ngũ nhân viên giàu kinh nghiệm và nhiều năm hoạt động trong ngành, chúng tôi cam kết đem lại dịch vụ hoàn hảo và đáng tin cậy.',
            'mission' => 'Sứ mệnh của chúng tôi là mang lại trải nghiệm du lịch an toàn, tiện nghi và đáng nhớ.',
            'vision'  => 'Tầm nhìn trở thành công ty du lịch hàng đầu tại Việt Nam, được khách hàng yêu thích và tin tưởng.',
            'values'  => [
                'Chất lượng dịch vụ',
                'Sự hài lòng của khách hàng',
                'Tính minh bạch và uy tín',
                'Sáng tạo và đổi mới'
            ]
        ];

        $pageTitle = "Giới thiệu";
        $view = __DIR__ . '/../../views/user/introduction/index.php';
        ob_start();
        include $view;
        $content = ob_get_clean();
        include __DIR__ . '/../../views/user/layouts/layout_user.php';
    }
}
