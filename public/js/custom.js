/**
 * Using jQuery
 */
$(document).ready(function () {
    /**
     * Using jQuery validate
     * 
     * Validate for login
     */
    $('#login_form').validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6,
            }
        },

        messages: {
            email: {
                required: "Bạn hãy nhập email",
                email: "Email không hợp lệ"
            },
            password: {
                required: "Bạn hãy nhập mật khẩu",
                minlength: "Mật khẩu phải từ 6 ký tự trở lên"
            }
        },
        errorClass: "text-danger",
        errorElement: "div",
        submitHandler: function (form) {
            // Submit data to server
            form.submit();
        }
    })
    //Custom rule
    $.validator.addMethod("strongPassword", function (value, element) {
        return this.optional(element)
            || /[a-z]/.test(value)
            && /[A-Z]/.test(value)
            && /[0-9]/.test(value);
    }, "Mật khẩu phải có chữ hoa, chữ thường và số");

    // Phone number 
    $.validator.addMethod("phone", function (value, element) {
        return this.optional(element) || /^0\d{9}$/.test(value);
    }, "Số điện thoại không hợp lệ");
    /**
     * Using jQuery validate
     * 
     * Validate for register customer
     */
    $('#register_customer_form').validate({
        rules: {
            name: {
                required: true
            },
            date: {
                required: true
            },
            phone: {
                required: true,
                phone: true
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6,
                strongPassword: true
            },
            re_password: {
                required: true,
                equalTo: "[name='password']"
            }
        },

        messages: {
            name: {
                required: "Bạn hãy nhập đầy đủ họ tên"
            },
            date: {
                required: "Bạn hãy nhập ngày sinh"
            },
            phone: {
                required: "Bạn hãy nhập số điện thoại"
            },
            email: {
                required: "Bạn hãy nhập email",
                email: "Email không hợp lệ"
            },
            password: {
                required: "Bạn hãy nhập mật khẩu",
                minlength: "Mật khẩu phải từ 6 ký tự trở lên"
            },
            re_password: {
                required: "Bạn hãy nhập lại mật khẩu",
                equalTo: "Mật khẩu không khớp"
            }
        },
        errorClass: "text-danger",
        errorElement: "div",
        submitHandler: function (form) {
            // Submit data to server
            form.submit();
        }
    })
    /**
     * Using jQuery validate
     * 
     * Validate for register photographer
     */
    $('#register_photographer_form').validate({
        rules: {
            name: {
                required: true
            },
            date: {
                required: true
            },
            phone: {
                required: true,
                phone: true
            },
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6,
                strongPassword: true
            },
            re_password: {
                required: true,
                equalTo: "[name='password']"
            },
            location: {
                required: true
            },
            experience: {
                required: true
            },
            devices: {
                required: true
            }
        },

        messages: {
            name: {
                required: "Bạn hãy nhập đầy đủ họ tên"
            },
            date: {
                required: "Bạn hãy nhập ngày sinh"
            },
            phone: {
                required: "Bạn hãy nhập số điện thoại"
            },
            email: {
                required: "Bạn hãy nhập email",
                email: "Email không hợp lệ"
            },
            password: {
                required: "Bạn hãy nhập mật khẩu",
                minlength: "Mật khẩu phải từ 6 ký tự trở lên"
            },
            re_password: {
                required: "Bạn hãy nhập lại mật khẩu",
                equalTo: "Mật khẩu không khớp"
            },
            location: {
                required: "Hãy chọn địa điểm làm việc"
            },
            experience: {
                required: "Vui lòng chọn kinh nghiệm"
            },
            devices: {
                required: "Hãy nhập thiết bị bạn đang sử dụng"
            }
        },
        errorClass: "text-danger",
        errorElement: "div",
        submitHandler: function (form) {
            // Submit data to server
            form.submit();
        }
    })

    //mở đóng mini avatar
    const btnMenu = document.getElementById('menu-button');
    const menuContent = document.getElementById('menu-content');

    if (btnMenu && menuContent) {
        btnMenu.addEventListener('click', (event) => {
            // Ngăn chặn sự kiện click lan ra ngoài window
            event.stopPropagation();
            // Bật/tắt class hidden
            menuContent.classList.toggle('hidden');
            console.log("Đã click menu!"); // Dòng này để bạn kiểm tra trong F12
        });
    }

    // Click ra ngoài thì đóng menu
    window.addEventListener('click', () => {
        if (menuContent && !menuContent.classList.contains('hidden')) {
            menuContent.classList.add('hidden');
        }
    });
});