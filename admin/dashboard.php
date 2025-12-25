<?php
    session_start();
    include '../config.php';

    // Tong so phong da dat
    $roombooksql ="SELECT * FROM roombook";
    $roombookre = mysqli_query($conn, $roombooksql);
    $roombookrow = mysqli_num_rows($roombookre);

    // Tong nhan vien
    $staffsql ="SELECT * FROM staff";
    $staffre = mysqli_query($conn, $staffsql);
    $staffrow = mysqli_num_rows($staffre);

    // Tong so phong
    $roomsql ="SELECT * FROM room";
    $roomre = mysqli_query($conn, $roomsql);
    $roomrow = mysqli_num_rows($roomre);

    // Dem tung loai phong
    $chartroom1 = "SELECT * FROM roombook WHERE RoomType='Phong Cao Cap'";
    $chartroom1re = mysqli_query($conn, $chartroom1);
    $chartroom1row = mysqli_num_rows($chartroom1re);

    $chartroom2 = "SELECT * FROM roombook WHERE RoomType='Phong Sang Trong'";
    $chartroom2re = mysqli_query($conn, $chartroom2);
    $chartroom2row = mysqli_num_rows($chartroom2re);

    $chartroom3 = "SELECT * FROM roombook WHERE RoomType='Nha Nghi'";
    $chartroom3re = mysqli_query($conn, $chartroom3);
    $chartroom3row = mysqli_num_rows($chartroom3re);

    $chartroom4 = "SELECT * FROM roombook WHERE RoomType='Phong Don'";
    $chartroom4re = mysqli_query($conn, $chartroom4);
    $chartroom4row = mysqli_num_rows($chartroom4re);
?>

<?php 
    $query = "SELECT * FROM payment";
    $result = mysqli_query($conn, $query);
    $chart_data = '';
    $tot = 0;

    while($row = mysqli_fetch_array($result)) {
        $chart_data .= "{ date:'".$row["cout"]."', profit:".$row["finaltotal"]*10/100 ."}, ";
        $tot = $tot + $row["finaltotal"]*10/100;
    }

    $chart_data = substr($chart_data, 0, -2);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>BlueBird - Admin</title>

    <link rel="stylesheet" href="./css/dashboard.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
</head>
<body>

<div class="databox">
    <div class="box roombookbox">
        <h2>Tong so phong da dat</h2>
        <h1><?php echo $roombookrow ?> / <?php echo $roomrow ?></h1>
    </div>

    <div class="box guestbox">
        <h2>Tong nhan vien</h2>
        <h1><?php echo $staffrow ?></h1>
    </div>

    <div class="box profitbox">
        <h2>Loi nhuan</h2>
        <h1><?php echo $tot?> <span>&#8377</span></h1>
    </div>
</div>

<div class="chartbox">
    <div class="bookroomchart">
        <canvas id="bookroomchart"></canvas>
        <h3 style="text-align:center;margin:10px 0;">Phong da dat</h3>
    </div>

    <div class="profitchart">
        <div id="profitchart"></div>
        <h3 style="text-align:center;margin:10px 0;">Loi nhuan</h3>
    </div>
</div>

<script>
const labels = [
    'Phong Cao Cap',
    'Phong Sang Trong',
    'Nha Nghi',
    'Phong Don',
];

const data = {
    labels: labels,
    datasets: [{
        label: 'Booked Room',
        backgroundColor: [
            'rgba(255, 99, 132, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(153, 102, 255, 1)',
        ],
        borderColor: 'black',
        data: [
            <?php echo $chartroom1row ?>,
            <?php echo $chartroom2row ?>,
            <?php echo $chartroom3row ?>,
            <?php echo $chartroom4row ?>
        ],
    }]
};

const doughnutchart = {
    type: 'doughnut',
    data: data,
    options: {}
};

const myChart = new Chart(
    document.getElementById('bookroomchart'),
    doughnutchart
);
</script>

<script>
Morris.Bar({
 element : 'profitchart',
 data:[<?php echo $chart_data;?>],
 xkey:'date',
 ykeys:['profit'],
 labels:['Profit'],
 hideHover:'auto',
 stacked:true,
 barColors:[
  'rgba(153, 102, 255, 1)',
 ]
});
</script>

</body>
</html>
