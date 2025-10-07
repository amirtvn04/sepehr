<?php
session_start();
ob_start();

//include
include("header-user-admin.php");
include("../config/db_connect.php");

//redirect
if ($usertype !== 'admin') {
    header('location:login.php');
}

//initializing
$temperature = $pressure = $repo = $username = '';
$errors = array('db-errors' => '', 'pressure' => '', 'temperature' => '', 'temperature-value' => '', 'pressure-value' => '', 'repo' => '', 'repo-value' => '', 'update-error' => '', 'delete-error' => '');

//validation form
if (isset($_POST['submit'])) {
    if (empty($_POST['temperature'])) {
        $errors['temperature'] = "لطفا مقدار دما را وارد کنید!";
    } else {
        $temperature = htmlspecialchars($_POST['temperature']);
        if ($temperature > 150 || $temperature < -150) {
            $errors['temperature-value'] = "دما میتواند بین ۱۵۰-  تا  ۱۵۰ باشد!";
        }
    }

    if (empty($_POST['pressure'])) {
        $errors['pressure'] = "لطفا مقدار فشار را وارد کنید!";
    } else {
        $pressure = htmlspecialchars($_POST['pressure']);
        if ($pressure > 150 || $pressure < -150) {
            $errors['pressure-value'] = "فشار میتواند بین ۱۵۰-  تا  ۱۵۰ باشد!";
        }
    }

    if (empty($_POST['repo--'])) {
        $errors['repo'] = "لطفا شماره مخزن را وارد کنید!";
    } else {
        $repo__ = htmlspecialchars($_POST['repo--']);
        if ($repo__ > 5 || $repo__ <= 0) {
            $errors['repo-value'] = "شماره مخزن میتواند بین ۱ تا ۵ باشد!";
        }
    }
}

//Delete data
if (isset($_POST['delete'])) {
    $_POST['delete'] = "";
    $id_to_delete = htmlspecialchars($_POST['id_to_delete']);

    $sql = "DELETE FROM repo WHERE id = '$id_to_delete'";

    if ($conn->query($sql) === TRUE) {
        $errors['delete-error'] = "رکورد$id_to_delete حذف شد!";
    } else {
        $errors['delete-error'] = "Error deleting record: " . $conn->error;
    }
}

//get data
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}

//for insert data
if ((isset($_POST['submit'])) && (!array_filter($errors))) {
    $sql = "INSERT INTO repo (temperature, pressure, username, repo) VALUES ('$temperature', '$pressure', '$username', '$repo__')";

    if (mysqli_query($conn, $sql)) {
        $errors['db-errors'] = "یک رکورد جدید ثبت شد!";
    } else {
        $errors['db-errors'] = "Error: " . $sql . "<br>" . $conn->error;
    }

    $temperature = $pressure = $repo__ = '';
}

//for export data
$sql = "SELECT * FROM repo ORDER BY id DESC LIMIT 20";
$result = mysqli_query($conn, $sql);
$repos = mysqli_fetch_all($result, MYSQLI_ASSOC);


mysqli_close($conn);
ob_end_flush();
?>

    <!--main-->
    <main>
        <section class="input-gas-tank">
            <div class="container">
                <div class="bg-white/5 rounded-[20px] mt-16 p-8 mb-6 flex justify-between items-center">
                    <!--input form-->
                    <form class="mb-2 w-[42%]" method="POST" action="admin.php">
                        <h3 class="text-2xl font-bakhmedium mb-6">ثبت اطلاعات مخزن:</h3>
                        <span class="text-white/70 leading-7 font-bakhlight"> لطفا دما و فشار مخزن مورد نظر را وارد کنید</span>

                        <div class="relative input-group mb-6 mt-6">
                            <input name="temperature" id="temp" dir="ltr" type="number" value="<?php echo $temperature ?>"
                                   class="custom-input input-field <?php if (!empty($errors['temperature']) || !empty($errors['temperature-value'])) echo "custom-input-error" ?>">
                            <div class="absolute inset-y-0 right-0 flex items-center">
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('temp').stepUp()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
                                    </svg>
                                </button>
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('temp').stepDown()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                            </div>
                            <label class="absolute left-6 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">دما مخزن</label>
                        </div>
                        <div class="relative input-group mb-6">
                            <input name="pressure" id="pressure" dir="ltr" type="number" value="<?php echo $pressure ?>"
                                   class="custom-input input-field <?php if (!empty($errors['pressure']) || !empty($errors['pressure-value'])) echo "custom-input-error" ?>">
                            <div class="absolute inset-y-0 right-0 flex items-center">
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('pressure').stepUp()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
                                    </svg>
                                </button>
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('pressure').stepDown()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                            </div>
                            <label class="absolute left-6 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">فشار مخزن</label>
                        </div>
                        <div class="relative input-group mb-6">
                            <input name="repo--" id="tank" dir="ltr" type="number" value="<?php echo $repo__ ?>"
                                   class="custom-input input-field <?php if (!empty($errors['repo']) || !empty($errors['repo-value'])) echo "custom-input-error" ?>">
                            <div class="absolute inset-y-0 right-0 flex items-center">
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('tank').stepUp()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
                                    </svg>
                                </button>
                                <button tabindex="-1"  type="button"
                                        class="custom-button"
                                        onclick="document.getElementById('tank').stepDown()">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                    </svg>
                                </button>
                            </div>
                            <label class="absolute left-6 top-1/2 transform -translate-y-1/2 input-label transition-all font-bakhmedium text-gray-400">شماره مخزن</label>
                        </div>

                        <button name="submit" type="submit" class="custom-submit">
                            ثبت اطلاعات
                        </button>
                    </form>
                    <!--slider-->
                    <div class="relative w-full xl:w-[48%] ml-10 mb-10 flex items-center justify-between text-xl">
                        <!-- Slider banner -->
                        <div>
                            <div class="swiper mySwiper w-[438px]">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide" data-title="تیتر اسلاید اول طولانیییییییییییییئ">
                                        <img class="object-cover rectangle_1 w-[438px] h-[628px]"
                                             src="../img/image161.png"
                                             alt="#">
                                    </div>
                                    <div class="swiper-slide" data-title="تیتر اسلاید دوم اینجا">
                                        <img class="object-cover rectangle_1 w-[438px] h-[628px]"
                                             src="../img/image201.png"
                                             alt="#">
                                    </div>
                                    <div class="swiper-slide" data-title="تیتر اسلاید سوم اینجا">
                                        <img class="object-cover rectangle_1 w-[438px] h-[628px]"
                                             src="../img/Sepehr.svg"
                                             alt="#">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--slider progress bar and title-->
                        <div class="absolute top-10 left-24 w-[438px] h-[628px] shrink-0">
                            <div class="absolute z-10 bottom-[170px] -left-[140px] w-56 h-[69px] bg-white/20 flex items-center justify-center rectangle_2 backdrop-blur-[10px]">
                                <!--slider title-->
                                <h3 class="overflow-hidden whitespace-nowrap overflow-ellipsis max-w-52"
                                    id="slide-title"></h3>
                                <div class="absolute bottom-0 left-0 right-0 w-full h-2 bg-white/30">
                                    <div class="autoplay-progress">
                                        <svg width="224" height="50">
                                            <line x1="0" y1="0" x2="224" y2="0" stroke="white" stroke-width="16px"/>
                                        </svg>
                                        <span class="hidden"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute bottom-24 -left-[128px] flex gap-x-5">
                                <svg class="w-8 h-8 rotate-180 swiper-button-prev-custom cursor-pointer">
                                    <use href="#arrow-left"></use>
                                </svg>
                                <svg class="w-8 h-8 swiper-button-next-custom cursor-pointer">
                                    <use href="#arrow-left"></use>
                                </svg>
                            </div>
                            <!--rectangle back-->
                            <div class="absolute -z-10 bottom-0 left-0">
                                <svg width="438" height="628" viewBox="0 0 438 628" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.5 0.5H296.77L437.5 164.685V627.5H92.694L0.5 543.28V0.5Z" stroke="white"
                                          stroke-opacity="0.5"/>
                                </svg>
                            </div>
                        </div>
                        <!--text pic-->
                        <div class="w-24 font-bold text-[32px] flex flex-col gap-y-10 pb-28 -ml-5">
                            <div class="flex flex-col items-center">
                                <span data-target="14000" class="number leading-[45.76px]">0</span>
                                <span class="text-xs text-white/60 font-normal leading-5">لیتر بنزین</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span data-target="31000" class="number leading-[45.76px]">0</span>
                                <span class="text-xs text-white/60 font-normal leading-5">لیتر نفت</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span data-target="14" class="number leading-[45.76px]">0</span>
                                <span class="text-xs text-white/60 font-normal leading-5">سال تجربه</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="history-tank">
            <div class="container">
                <div class="bg-white/5 rounded-[20px] p-8 mb-12">
                    <h3 class="text-2xl font-bakhmedium mb-3">اطلاعات ثبت شده مخازن:</h3>
                    <span class="text-white/70 leading-7 font-bakhlight mb-6 inline-block">(۲۰ رکورد ثبت شده اخیر)</span>
                    <!--history table-->
                    <div class="border border-white/15 rounded-[10px] overflow-hidden">
                        <table class="table-auto border-collapse w-full text-center">
                            <thead>
                            <tr>
                                <th class="border-white/15 border">کد</th>
                                <th class="border-white/15 border">دما</th>
                                <th class="border-white/15 border">فشار</th>
                                <th class="border-white/15 border">شماره مخزن</th>
                                <th class="border-white/15 border">نام کاربری</th>
                                <th class="border-white/15 border">زمان ثبت</th>
                                <th class="border-white/15 border">حذف رکورد</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($repos as $repo){ ?>
                            <tr>
                                <td class="border-white/15 border">
                                    <?php echo $repo['id']; ?>
                                </td>
                                <td class="border-white/15 border">
                                    <?php echo $repo['temperature']; ?>
                                </td>
                                <td class="border-white/15 border">
                                    <?php echo $repo['pressure']; ?>
                                </td>
                                <td class="border-white/15 border">
                                    <?php
                                    if (isset($repo['repo'])) {
                                        switch ($repo['repo']) {
                                            case 'repo1':
                                                echo "مخزن شماره ۱";
                                                break;
                                            case 'repo2':
                                                echo "مخزن شماره ۲";
                                                break;
                                            case 'repo3':
                                                echo "مخزن شماره ۳";
                                                break;
                                            case 'repo4':
                                                echo "مخزن شماره۴";
                                                break;
                                            case 'repo5':
                                                echo "مخزن شماره ۵";
                                                break;
                                        }
                                    }
                                    ?>
                                </td>
                                <td class="border-white/15 border">
                                    <?php echo $repo['username']; ?>
                                </td>
                                <td class="border-white/15 border">
                                    <?php echo $repo['created_at']; ?>
                                </td>
                                <td class="border-white/15 border  text-brown2">
                                    <form action="admin.php" method="POST" class="flex items-center justify-center">
                                        <input name="id_to_delete" type="hidden" value="<?php echo $repo['id']; ?>">
                                        <button name="delete" type="submit">
                                            <svg class="w-6 h-6">
                                                <use href="#remove"></use>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>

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
            const buttons = input.closest('.input-group').querySelectorAll('.custom-button');
            buttons[0].addEventListener('click', () => {
                if (input.value === '') {
                    parent.classList.remove('not-empty');
                } else {
                    parent.classList.add('not-empty');
                }
            });
            buttons[1].addEventListener('click', () => {
                if (input.value === '') {
                    parent.classList.remove('not-empty');
                } else {
                    parent.classList.add('not-empty');
                }
            });

        });
    </script>

    <!--for remove custom-error-->
    <script>
        const inputFields = document.querySelectorAll('.input-field');

        inputFields.forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('custom-input-error');
            });
        });
    </script>

    <!--popup db-errors-->
<?php if (!empty($errors['db-errors']) || !empty($errors['delete-error'])) { ?>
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
                        echo $errors['db-errors'];
                        echo $errors['delete-error'];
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

    <!--popup temp & pres errors-->
<?php if (!empty($errors['temperature']) || !empty($errors['pressure']) || !empty($errors['pressure-value']) || !empty($errors['temperature-value']) || !empty($errors['repo']) || !empty($errors['repo-value'])) { ?>
    <div id="error-popup"
         class="fixed bottom-16 right-12 bg-red-500 text-white rounded-lg shadow-lg hidden overflow-hidden w-80">
        <div class="mx-4 mt-5 flex justify-between">
            <div class="flex items-center gap-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                </svg>
                <span>
                    <?php
                    if (!empty($errors['temperature']) && !empty($errors['pressure']) && !empty($errors['repo'])) {
                        echo "لطفا مقدار دما، فشار و مخزن را وارد کنید!";
                    }
                    else if (!empty($errors['temperature']) || !empty($errors['pressure']) || !empty($errors['repo'])) {
                        ?> <p> <?php echo $errors['temperature']; ?> </p> <?php
                        ?> <p> <?php echo $errors['pressure']; ?> </p> <?php
                        ?> <p> <?php echo  $errors['repo']; ?> </p> <?php
                    }
                    else if (!empty($errors['temperature-value']) || !empty($errors['pressure-value']) || !empty($errors['repo-value'])) {
                        ?> <p> <?php echo $errors['temperature-value']; ?> </p> <?php
                        ?> <p> <?php echo $errors['pressure-value']; ?> </p> <?php
                        ?> <p> <?php echo $errors['repo-value']; ?> </p> <?php
                    }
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

<?php include("footer-user-admin.php") ?>