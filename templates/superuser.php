<?php
session_start();
ob_start();

//include
include("header-superuser.php");
include("../config/db_connect.php");

//redirect
if ($usertype !== 'superuser') {
    header('location:login.php');
}

//get data
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
}

//for export data
//$sql = "SELECT temperature, pressure, created_at FROM repo WHERE created_at >= CURDATE() AND created_at < CURDATE() + INTERVAL 1 DAY;";
$sql = "SELECT temperature, pressure, created_at FROM repo WHERE repo = 'repo1' LIMIT 100";
$result = mysqli_query($conn, $sql);
$repo1 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$sql = "SELECT temperature, pressure, created_at FROM repo WHERE repo = 'repo2' LIMIT 100";
$result = mysqli_query($conn, $sql);
$repo2 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$sql = "SELECT temperature, pressure, created_at FROM repo WHERE repo = 'repo3' LIMIT 100";
$result = mysqli_query($conn, $sql);
$repo3 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$sql = "SELECT temperature, pressure, created_at FROM repo WHERE repo = 'repo4' LIMIT 100";
$result = mysqli_query($conn, $sql);
$repo4 = mysqli_fetch_all($result, MYSQLI_ASSOC);

$sql = "SELECT temperature, pressure, created_at FROM repo WHERE repo = 'repo5' LIMIT 100";
$result = mysqli_query($conn, $sql);
$repo5 = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_close($conn);
ob_end_flush();
?>

    <!--main-->
    <main>
        <div class="container flex justify-between mt-16 mb-10">
            <section class="w-[71%]">
                <div id="one" class="tank-1">
                    <div class="bg-grenn2/60 rounded-[20px] p-8 mb-5">
                        <h3 class="text-2xl font-bakhmedium mb-6">اطلاعات مخزن شماره ۱:</h3>
                        <div id="chart1" class="">
                        </div>
                    </div>
                </div>
                <div id="two" class="tank-2">
                    <div class="bg-grenn2/60 rounded-[20px] p-8 mb-5">
                        <h3 class="text-2xl font-bakhmedium mb-6">اطلاعات مخزن شماره ۲:</h3>
                        <div id="chart4" class="">
                        </div>
                    </div>
                </div>
                <div id="three" class="tank-3">
                    <div class="bg-grenn2/60 rounded-[20px] p-8 mb-5">
                        <h3 class="text-2xl font-bakhmedium mb-6">اطلاعات مخزن شماره 3:</h3>
                        <div id="chart3" class="">
                        </div>
                    </div>
                </div>
                <div id="four" class="tank-4">
                    <div class="bg-grenn2/60 rounded-[20px] p-8 mb-5">
                        <h3 class="text-2xl font-bakhmedium mb-6">اطلاعات مخزن شماره ۴:</h3>
                        <div id="chart2" class="">
                        </div>
                    </div>
                </div>
                <div id="five" class="tank-5">
                    <div class="bg-grenn2/60 rounded-[20px] p-8">
                        <h3 class="text-2xl font-bakhmedium mb-6">اطلاعات مخزن شماره ۵:</h3>
                        <div id="chart5" class="">
                        </div>
                    </div>
                </div>
            </section>

            <!--aside-->
            <aside class="w-[27%]">
                <div class="sticky top-5">
                    <!--                <div class="w-full bg-grenn2/60 rounded-[20px] p-[22px] mb-5">-->
                    <!--                    <div id="chart6"></div>-->
                    <!--                </div>-->
                    <div class="flex justify-between bg-grenn2/60 rounded-[20px] p-[22px] text-white/60 child:mr-2.5 transition-all ease-in-out text-xl mb-5">
                        <span class="text-brown2/90">شماره مخزن:</span>
                        <a href="#one" class="nav-link hover:text-brown2">1</a>
                        <a href="#two" class="nav-link hover:text-brown2">2</a>
                        <a href="#three" class="nav-link hover:text-brown2">3</a>
                        <a href="#four" class="nav-link hover:text-brown2">4</a>
                        <a href="#five" class="nav-link hover:text-brown2">5</a>
                    </div>

                </div>
            </aside>
        </div>
    </main>


    <script src="../js/apexcharts.js"></script>
    <!--charts-->
    <script>
        const data = [
            <?php foreach($repo1 as $repo){ ?>
            {
                time: '<?php echo $repo['created_at'] ?>',
                temperature: <?php echo $repo['temperature'] ?>,
                pressure: <?php echo $repo['pressure'] ?>
            },
            <?php } ?>
        ];

        const data1 = [
            <?php foreach($repo2 as $repo){ ?>
            {
                time: '<?php echo $repo['created_at'] ?>',
                temperature: <?php echo $repo['temperature'] ?>,
                pressure: <?php echo $repo['pressure'] ?>
            },
            <?php } ?>
        ];

        const data2 = [
            <?php foreach($repo3 as $repo){ ?>
            {
                time: '<?php echo $repo['created_at'] ?>',
                temperature: <?php echo $repo['temperature'] ?>,
                pressure: <?php echo $repo['pressure'] ?>
            },
            <?php } ?>
        ];

        const data3 = [
            <?php foreach($repo4 as $repo){ ?>
            {
                time: '<?php echo $repo['created_at'] ?>',
                temperature: <?php echo $repo['temperature'] ?>,
                pressure: <?php echo $repo['pressure'] ?>
            },
            <?php } ?>
        ];

        const data4 = [
            <?php foreach($repo5 as $repo){ ?>
            {
                time: '<?php echo $repo['created_at'] ?>',
                temperature: <?php echo $repo['temperature'] ?>,
                pressure: <?php echo $repo['pressure'] ?>
            },
            <?php } ?>
        ];

        function createChart(containerId, chartData) {
            const temperatureData = chartData.map(item => ({
                x: new Date(item.time).getTime(),
                y: item.temperature
            }));

            const pressureData = chartData.map(item => ({
                x: new Date(item.time).getTime(),
                y: item.pressure
            }));

            var options = {
                chart: {
                    type: 'line',
                    height: 320,
                    zoom: {
                        enabled: true
                    },
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'bakh medium'
                },
                series: [
                    {
                        name: 'دما',
                        data: temperatureData
                    },
                    {
                        name: 'فشار',
                        data: pressureData
                    }
                ],
                colors: ['#6fb629', '#9a7845'],
                stroke: {
                    curve: 'smooth',
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'],
                        opacity: 0.03
                    },
                },
                markers: {
                    size: [5]
                },
                xaxis: {
                    type: 'datetime',
                    labels: {
                        formatter: function (value) {
                            return new Date(value).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
                        },
                        style: {
                            colors: 'rgba(255, 255, 255, 0.5)',
                        }
                    },
                    tickAmount: 7
                },
                yaxis: [
                    {
                        labels: {
                            style: {
                                colors: 'rgba(255, 255, 255, 0.5)'
                            }
                        },
                        title: {
                            text: '(°C)دما',
                            style: {
                                color: 'rgba(255, 255, 255, 0.8)',
                            }
                        }
                    },
                    {
                        labels: {
                            style: {
                                colors: 'rgba(255, 255, 255, 0.5)'
                            }
                        },
                        opposite: true,
                        title: {
                            text: '(hPa)فشار',
                            style: {
                                color: 'rgba(255, 255, 255, 0.8)',
                            }
                        }
                    }
                ],
                tooltip: {
                    shared: true,
                    intersect: false,
                    x: {
                        formatter: function (value) {
                            return new Date(value).toLocaleString();
                        }
                    },
                    theme: 'dark',
                },
                legend: {
                    labels: {
                        colors: 'white',
                    },
                }
            };

            var chart = new ApexCharts(document.querySelector(containerId), options);
            chart.render();
        }

        createChart("#chart1", data, true);
        createChart("#chart2", data1, true);
        createChart("#chart3", data2, true);
        createChart("#chart4", data3, true);
        createChart("#chart5", data4, true);
    </script>

<?php include("footer-superuser.php"); ?>