<?php
session_start();
include '../config.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>BlueBird - Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/room.css">
</head>

<body>

<div class="addroomsection">
    <form action="" method="POST">

        <label for="troom">Loai Phong :</label>
        <select name="troom" class="form-control">
            <option value selected></option>
            <option value="Phong Cao Cap">Phòng Cao Cấp</option>
            <option value="Phong Sang Trong">Phòng Sang Trọng</option>
            <option value="Nha Nghi">Nhà Nghỉ</option>
            <option value="Phong Don">Phòng Đơn</option>
        </select>

        <label for="bed">Loai Giuong :</label>
        <select name="bed" class="form-control">
            <option value selected></option>
            <option value="Single">Giường đơn</option>
            <option value="Double">Giường đôi</option>
            <option value="Triple">Ba giường</option>
            <option value="Quad">Bốn giường</option>
            <option value="None">Không giường</option>
        </select>

        <button type="submit" class="btn btn-success mt-3" name="addroom">Them Phong</button>
    </form>

<?php
if (isset($_POST['addroom'])) {
    $typeofroom = $_POST['troom'];
    $typeofbed = $_POST['bed'];

    $sql = "INSERT INTO room(type,bedding) VALUES ('$typeofroom', '$typeofbed')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: room.php");
        exit();
    }
}
?>
</div>

<div class="room">
<?php
$sql = "SELECT * FROM room";
$re = mysqli_query($conn, $sql);

function vnRoomName($type){
    if($type == "Phong Cao Cap") return "Phòng Cao Cấp";
    if($type == "Phong Sang Trong") return "Phòng Sang Trọng";
    if($type == "Nha Nghi") return "Nhà Nghỉ";
    if($type == "Phong Don") return "Phòng Đơn";
    return $type;
}

while ($row = mysqli_fetch_array($re)) {
    $id = $row['type'];
    $showName = vnRoomName($id);

    if ($id == "Phong Cao Cap") {
        echo "
        <div class='roombox roomboxsuperior'>
            <div class='text-center no-boder'>
                <i class='fa-solid fa-bed fa-4x mb-2'></i>
                <h3>$showName</h3>
                <div class='mb-1'>{$row['bedding']}</div>
                <a href='roomdelete.php?id={$row['id']}'><button class='btn btn-danger'>Xoa</button></a>
            </div>
        </div>";
    }
    else if ($id == "Phong Sang Trong") {
        echo "
        <div class='roombox roomboxdelux'>
            <div class='text-center no-boder'>
                <i class='fa-solid fa-bed fa-4x mb-2'></i>
                <h3>$showName</h3>
                <div class='mb-1'>{$row['bedding']}</div>
                <a href='roomdelete.php?id={$row['id']}'><button class='btn btn-danger'>Xoa</button></a>
            </div>
        </div>";
    }
    else if ($id == "Nha Nghi") {
        echo "
        <div class='roombox roomboguest'>
            <div class='text-center no-boder'>
                <i class='fa-solid fa-bed fa-4x mb-2'></i>
                <h3>$showName</h3>
                <div class='mb-1'>{$row['bedding']}</div>
                <a href='roomdelete.php?id={$row['id']}'><button class='btn btn-danger'>Xoa</button></a>
            </div>
        </div>";
    }
    else if ($id == "Phong Don") {
        echo "
        <div class='roombox roomboxsingle'>
            <div class='text-center no-boder'>
                <i class='fa-solid fa-bed fa-4x mb-2'></i>
                <h3>$showName</h3>
                <div class='mb-1'>{$row['bedding']}</div>
                <a href='roomdelete.php?id={$row['id']}'><button class='btn btn-danger'>Xoa</button></a>
            </div>
        </div>";
    }
}
?>
</div>

</body>
</html>
