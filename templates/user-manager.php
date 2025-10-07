<?php
session_start();
ob_start();

//include
include("header-superuser.php");
include("../config/db_connect.php");

$errors = array('db-errors' => '', 'firstname' => '', 'lastname' => '', 'username' => '', 'password' => '', 'usertype' => '', 'delete-error' => '');

//redirect
if ($usertype !== 'superuser') {
    header('location:login.php');
}

//Delete Data
if (isset($_GET['delete'])) {
    $username = $_GET['username'];
    $id_to_delete = htmlspecialchars($_GET['delete']);

    $sql = "DELETE FROM users WHERE id = '$id_to_delete'";

    if ($conn->query($sql) === TRUE) {
        $errors['delete-error'] = " کاربر $username  حذف شد!";
    } else {
        $errors['delete-error'] = "Error deleting record: " . $conn->error;
    }
}

//Insert Data
if (isset($_POST['submit'])) {
    if (empty($_POST["firstname"])) {
        $errors['firstname'] = "لطفا نام را وارد کنید!";
    } else {
        $firstname = htmlspecialchars($_POST["firstname"]);
    }

    if (empty($_POST["lastname"])) {
        $errors['lastname'] = "لطفا نام خانوادگی را وارد کنید!";
    } else {
        $lastname = htmlspecialchars($_POST["lastname"]);
    }

    if (empty($_POST["username"])) {
        $errors['username'] = "لطفا نام کاربری را وارد کنید!";
    } else {
        $username = htmlspecialchars($_POST["username"]);
    }

    if (empty($_POST["password"])) {
        $errors['password'] = "لطفا رمز عبور را وارد کنید!";
    } else {
        $password = htmlspecialchars($_POST["password"]);
    }

    if (isset($_FILES['user-pic']) && $_FILES['user-pic']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/profile_pics/';
        $file_ext = pathinfo($_FILES['user-pic']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_ext;
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['user-pic']['tmp_name'], $file_path)) {
            $user_pic = $file_path;
        } else {
            die("خطا در ذخیره تصویر.");
        }
    } else {
        $user_pic = "";
    }

    if (empty($_POST["usertype"])) {
        $errors['usertype'] = "لطفا نوع کاربر را وارد کنید!";
    } else {
        $usertype = htmlspecialchars($_POST["usertype"]);
    }

    if (empty($_POST["repo"])) {
        $repo = "Null";
    } else {
        $repo = htmlspecialchars($_POST["repo"]);
    }

    if ((isset($_POST['submit'])) && (!array_filter($errors))) {
        $sql = "INSERT INTO users (firstname, lastname, username, password, usertype, repo, profile_pic) VALUES ('$firstname', '$lastname', '$username', '$password', '$usertype', '$repo', '$user_pic')";

        if (mysqli_query($conn, $sql)) {
            $errors['db-errors'] = "کاربر $username اضافه شد!";
        } else {
            $errors['db-errors'] = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}


mysqli_close($conn);
ob_end_flush();
?>

    <script src="../js/jquery-3.6.0.min.js"></script>

    <!--main-->
    <main>
        <section class="user-manager">
            <div class="container">
                <div class="bg-grenn2/60 rounded-[20px] p-8 mb-12 mt-16">
                    <h3 class="text-2xl font-bakhmedium mb-6">فیلتر جستجو</h3>
                    <!--filters-->
                    <div class=" flex gap-x-9 mb-8">
                        <select id="userType"
                                class="w-full h-11 rounded-lg bg-white/5 border border-white/15 text-gray-400 font-bakhmedium hover:border-white/50 focus:outline-none focus:border-2 focus:border-white/50 px-3 transition-all">
                            <option value="">انتخاب نقش</option>
                            <option value="user">کارمند</option>
                            <option value="admin">مدیر</option>
                            <option value="superuser">مدیر کل</option>
                        </select>
                        <select id="repo"
                                class="w-full h-11 rounded-lg bg-white/5 border border-white/15 text-gray-400 font-bakhmedium hover:border-white/50 focus:outline-none focus:border-2 focus:border-white/50 px-3 transition-all">
                            <option value="">انتخاب مخزن</option>
                            <option value="repo1">مخزن شماره ۱</option>
                            <option value="repo2">مخزن شماره ۲</option>
                            <option value="repo3">مخزن شماره ۳</option>
                            <option value="repo4">مخزن شماره ۴</option>
                            <option value="repo5">مخزن شماره ۵</option>
                        </select>
                        <select id="active"
                                class="w-full h-11 rounded-lg bg-white/5 border border-white/15 text-gray-400 font-bakhmedium hover:border-white/50 focus:outline-none focus:border-2 focus:border-white/50 px-3 transition-all">
                            <option value="">انتخاب وضعیت</option>
                            <option value="active">فعال</option>
                            <option value="notactive">غیر فعال</option>
                        </select>
                    </div>
                    <!--history table-->
                    <div class="border border-white/15 rounded-[10px] overflow-hidden">
                        <div class="h-20 flex items-center justify-between px-4">
                            <div class="flex items-center gap-x-3">
                                <select id="PerPage" class="w-20 h-11 rounded-lg bg-white/20 focus:outline-none px-3">
                                    <option value="10">۱۰</option>
                                    <option value="25">۲۵</option>
                                    <option value="50">۵۰</option>
                                    <option value="100">۱۰۰</option>
                                </select>
                                <input id="search" type="text" placeholder="جستجو..."
                                       class="custom-input pt-0 pr-6 h-11">
                            </div>
                            <button id="addUserBtn"
                                    class="flex items-center h-11 px-5 gap-x-1 bg-brown2 text-brown sub-button font-bakhbold focus:outline-none focus:active-bot hover:active-bot">
                                <svg class="w-6 h-6">
                                    <use href="#add"></use>
                                </svg>
                                افزودن کاربر جدید
                            </button>
                        </div>

                        <table class="table-auto border-collapse w-full text-right" id="userTable">
                            <thead>
                            <tr class="child:border-l-0 child:border-r-0 text-sm">
                                <th class="border-white/15 border">کاربر</th>
                                <th class="border-white/15 border">نقش</th>
                                <th class="border-white/15 border">مخزن</th>
                                <th class="border-white/15 border">وضعیت</th>
                                <th class="border-white/15 border">عمل ها</th>
                            </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>

                        <div class="h-20 flex items-center justify-between px-4">
                            <div class="pagination-info"></div>
                            <nav class="pagination">
                                <div class="pagination-items flex items-center bg-[#FFFFFF33] h-8 rounded"></div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!--modal overlay-->
    <div id="overlay" class="w-full backdrop-blur-sm h-screen bg-grenn2/60 hidden fixed inset-0 z-50"></div>

    <!--modal content-->
    <div id="user-in"
         class="hidden fixed top-1/2 transform -translate-y-1/2 left-0 right-0 bg-white/15 backdrop-blur-sm rounded-[20px] p-8 w-[63.5%] mx-auto border border-white/5 z-50">
        <div class="flex justify-between mb-6">
            <h5 class="text-2xl font-bakhmedium">فرم ثبت اطلاعات کاربر</h5>
            <button tabindex="-1" type="button"
                    class="bg-white/15 flex rounded-[10px] items-center justify-center w-8 h-8 ml-1 close">
                <svg class="w-5 h-5">
                    <use href="#close"></use>
                </svg>
            </button>
        </div>
        <div class="flex items-center justify-between">
            <form method="POST" action="user-manager.php" enctype="multipart/form-data">
                <div class="flex gap-x-4 mb-4 w-full">
                    <div class="relative input-group max-w-[251.5px]">
                        <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">نام</label>
                        <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                            <use href="#person"></use>
                        </svg>
                        <input name="firstname" id="firstname" type="text"
                               class="custom-input custom-input-errror input-field">
                    </div>
                    <div class="relative input-group max-w-[251.5px]">
                        <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">نام
                            خانوادگی</label>
                        <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                            <use href="#person"></use>
                        </svg>
                        <input name="lastname" id="lastname" type="text"
                               class="custom-input custom-input-errror input-field">
                    </div>
                </div>
                <div class="relative input-group mb-4">
                    <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">نام
                        کاربری</label>
                    <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                        <use href="#person"></use>
                    </svg>
                    <input name="username" id="username" type="text"
                           class="custom-input custom-input-errror input-field">
                </div>
                <div class="relative input-group mb-4">
                    <label class="absolute right-12 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">رمز
                        عبور</label>
                    <svg class="w-6 h-6 absolute top-1/2 transform -translate-y-1/2 right-[14px] input-svg text-gray-400 transition-all">
                        <use href="#key"></use>
                    </svg>
                    <input name="password" id="password" type="password"
                           class="custom-input custom-input-errror input-field">
                    <button tabindex="-1" id="togglePassword" type="button"
                            class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 hidden input-btn transition-all">
                        <svg id="eyeicon" class="w-6 h-6 hidden">
                            <use href="#eye"></use>
                        </svg>
                        <svg id="eye-slashicon" class="w-6 h-6">
                            <use href="#eye-slash"></use>
                        </svg>
                    </button>
                </div>
                <div class="w-full flex items-center mb-4 bg-white/5 h-[74px] border border-white/15 rounded-[10px] hover:border-white/50 overflow-hidden group-file transition-all">
                    <input name="user-pic" id="user-pic" type="file" class="hidden">
                    <label id="file-label" tabindex="0" for="user-pic"
                           class="custom-file-label font-bakhmedium text-base cursor-pointer h-full flex items-center bg-white/5 border-l border-white/15 px-4 ml-3 focus:outline-none">
                        <svg class="w-6 h-6 ml-2">
                            <use href="#upload"></use>
                        </svg>
                        آپلود
                        تصویر پروفایل</label>
                    <span id="fileName"
                          class="text-sm font-bakhregular text-gray-400 max-w-[300px] h-5 overflow-hidden whitespace-nowrap overflow-ellipsis">هیچ فایلی انتخاب نشده است!</span>
                </div>

                <div class="flex gap-x-4">
                    <select name="usertype" id="userType"
                            class="w-[50%] h-[74px] rounded-[10px] bg-white/5 border border-white/15 text-gray-400 font-bakhmedium hover:border-white/50 focus:outline-none focus:border-2 focus:border-white/50 px-3 transition-all">
                        <option value="">انتخاب نقش</option>
                        <option value="user">کارمند</option>
                        <option value="admin">مدیر</option>
                        <option value="superuser">مدیر کل</option>
                    </select>
                    <select name="repo" id="repo"
                            class="w-[50%] h-[74px] rounded-[10px] bg-white/5 border border-white/15 text-gray-400 font-bakhmedium hover:border-white/50 focus:outline-none focus:border-2 focus:border-white/50 px-3 transition-all">
                        <option value="">انتخاب مخزن</option>
                        <option value="repo1">مخزن شماره ۱</option>
                        <option value="repo2">مخزن شماره ۲</option>
                        <option value="repo3">مخزن شماره ۳</option>
                        <option value="repo4">مخزن شماره ۴</option>
                        <option value="repo5">مخزن شماره ۵</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="custom-submit mt-4">
                    ثبت اطلاعات
                </button>
            </form>
            <img class="bg-transparent h-[520px] rounded-[20px]" src="../img/person.webp" alt="">
        </div>
    </div>

    <!--for file input-->
    <script>
        document.getElementById('user-pic').addEventListener('change', function () {
            const fileName = this.files[0] ? this.files[0].name : 'هیچ فایلی انتخاب نشده است!';
            document.getElementById('fileName').textContent = fileName;
        });

        document.querySelector('.custom-file-label').addEventListener('keypress', function (event) {
            if (event.key === 'Enter') {
                document.getElementById('file-label').click();
            }
        });
    </script>

    <!--for show modal-->
    <script>
        $(document).ready(function () {
            $("#addUserBtn").click(function () {
                $("#overlay").fadeIn();
                $("#user-in").fadeIn();
                $("body").addClass("overflow-hidden");
                const input = document.getElementById('firstname');
                input.focus();
            });

            $(".close, #overlay").click(function () {
                $("#overlay").fadeOut();
                $("#user-in").fadeOut();
                $("body").removeClass("overflow-hidden");
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    $("#overlay").fadeOut();
                    $("#user-in").fadeOut();
                    $("body").removeClass("overflow-hidden");
                }
            });

            // $("#userForm").submit(function(e) {
            //     e.preventDefault();
            //
            //     var firstname = $("#firstname").val();
            //     var lastname = $("#lastname").val();
            //     var username = $("#username").val();
            //     var password = $("#password").val();
            //     var user_pic = $("#user-pic").val();
            //     var usertype = $("#userType").val();
            //     var repo = $("#repo").val();
            //
            //     $.ajax({
            //         url: '../app/add_user.php',
            //         type: 'POST',
            //         data: {
            //             firstname: firstname,
            //             lastname: lastname,
            //             username: username,
            //             password: password,
            //             user_pic: user_pic,
            //             usertype: usertype,
            //             repo: repo
            //         },
            //         success: function(response) {
            //             if (response === 'success') {
            //                 alert("کاربر با موفقیت ثبت شد!");
            //                 location.reload();
            //             } else {
            //                 alert("خطایی رخ داده است.");
            //             }
            //         }
            //     });
            // });
        });

    </script>

    <!--for save the position of labels-->
    <script>
        const inputs = document.querySelectorAll('.input-field');

        inputs.forEach(input => {
            const parent = input.closest('.input-group');

            input.addEventListener('input', () => {
                if (input.value !== '') {
                    parent.classList.add('not-empty');
                } else {
                    parent.classList.remove('not-empty');
                }
            });

            if (input.value === '') {
                parent.classList.remove('not-empty');
            } else {
                parent.classList.add('not-empty');
            }
        });

    </script>

    <!--for toggle input type-->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeicon');
            const eyeslashIcon = document.getElementById('eye-slashicon');

            togglePassword.addEventListener('click', function () {

                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'password') {
                    eyeIcon.classList.add('hidden');
                    eyeslashIcon.classList.remove('hidden');
                } else {
                    eyeIcon.classList.remove('hidden');
                    eyeslashIcon.classList.add('hidden');
                }
            });
        });
    </script>

    <!--for remove custom-error-->
    <script>
        const inputFields = document.querySelectorAll('.input-field');

        inputFields.forEach(input => {
            input.addEventListener('input', function () {
                this.classList.remove('custom-input-error');
            });
        });
    </script>

    <!--AJAX Filter-->
    <script>
        $(document).ready(function () {
            function getInputValues() {
                return {
                    userType: $('#userType').val(),
                    repo: $('#repo').val(),
                    active: $('#active').val(),
                    perpage: $('#PerPage').val(),
                    search: $('#search').val()
                };
            }

            function fetchUsers(page) {
                const {userType, repo, active, perpage, search} = getInputValues();

                $.ajax({
                    url: '../app/fetch_users.php',
                    method: 'POST',
                    data: {
                        userType: userType,
                        repo: repo,
                        active: active,
                        page: page,
                        perpage: perpage,
                        search: search
                    },
                    success: function (data) {
                        let response = JSON.parse(data);
                        $('#userTable tbody').html(response.html);

                        updatePagination(response.total_pages, response.current_page, response.total_users, response.offset, response.records_per_page);
                    }
                });
            }

            fetchUsers(1);

            $('#userType, #repo, #active, #PerPage, #search').change(function () {
                fetchUsers(1);
            });

            $('#search').on('keyup', function () {
                fetchUsers(1)
            });

            function updatePagination(totalPages, currentPage, totalusers, offset, recordsperpage) {
                let paginationHtml = '';

                if (currentPage > 1) {
                    paginationHtml += '<button class="pagination-button previous" data-page="' + (currentPage - 1) + '">قبلی</button>';
                } else {
                    paginationHtml += '<button class="pagination-button previous disabled" data-page="' + (currentPage - 1) + '">قبلی</button>';
                }

                for (let i = 1; i <= totalPages; i++) {
                    paginationHtml += '<button class="pagination-button pagination-item" data-page="' + i + '">' + i + '</button>';
                }

                if (currentPage < totalPages) {
                    paginationHtml += '<button class="pagination-button next" data-page="' + (currentPage + 1) + '">بعدی</button>';
                } else {
                    paginationHtml += '<button class="pagination-button next disabled data-page="' + (currentPage + 1) + '">بعدی</button>';
                }

                $('.pagination-items').html(paginationHtml);

                $('.pagination-button').removeClass('active');
                $('.pagination-button[data-page="' + currentPage + '"]').addClass('active');

                const displayText = 'نمایش ' + (offset + 1) + ' تا ' + (recordsperpage + offset) + ' از ' + totalusers + ' ردیف';
                $('.pagination-info').text(displayText);

                $('.pagination-button, PerPage').on('click', function () {
                    if ($(this).hasClass('disable')) return;

                    let page = $(this).data('page');
                    fetchUsers(page);

                    $('.pagination-button').removeClass('active');
                    $(this).addClass('active');
                });
            }

        });
    </script>

    <!--db errors-->
<?php if (!empty($errors['delete-error']) || !empty($errors['db-error']) || !empty($errors['firstname']) || !empty($errors['lastname'])) { ?>
    <div id="error-popup"
         class="fixed bottom-16 right-12 bg-cyan-700 text-white rounded-lg shadow-lg hidden overflow-hidden w-80">
        <div class="mx-4 mt-5 flex justify-between">
            <div class="flex items-center gap-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                </svg>
                <span>
                        <?php
                        echo $errors['delete-error'];
                        echo $errors['firstname'];
                        echo $errors['lastname'];
                        echo $errors['usertype'];
                        echo $errors['username'];
                        echo $errors['password'];
                        echo $errors['db-errors'];
                        ?>

                </span>
            </div>
            <button tabindex="-1" id="close-popup"
                    class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="w-[100%] bg-white/20 mt-5">
            <div id="progress" class="w-0 h-[5px] bg-green3 bg-white/50"></div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const popup = document.getElementById("error-popup");
            const progress = document.getElementById("progress");
            const closeBtn = document.getElementById("close-popup");
            popup.style.display = "block";
            popup.style.transform = "translateX(120%)";

            setTimeout(() => {
                popup.style.transition = "transform 0.5s ease-in-out";
                popup.style.transform = "translateX(0)";
            }, 100);

            let width = 0;
            let interval;

            function startProgress() {
                interval = setInterval(() => {
                    if (width >= 100) {
                        clearInterval(interval);
                        exitPopup();
                    } else {
                        width++;
                        progress.style.width = width + '%';
                    }
                }, 50);
            }

            function exitPopup() {
                popup.style.transition = "transform 0.5s ease-in-out";
                popup.style.transform = "translateX(120%)";
                setTimeout(() => {
                    popup.style.display = "none";
                }, 500);
            }

            startProgress();

            closeBtn.addEventListener("click", function () {
                clearInterval(interval);
                exitPopup();
            });

            popup.addEventListener("mouseenter", function () {
                clearInterval(interval);
            });

            popup.addEventListener("mouseleave", function () {
                startProgress();
            });
        });
    </script>
<?php } ?>


<?php include("footer-superuser.php"); ?>