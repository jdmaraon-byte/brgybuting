<?php
// index_logic.php
session_start();

// Redirect logged-in users to their dashboards
if (isset($_SESSION['user_id']) && $_SESSION['user_type']) {
    $user_id = $_SESSION['user_id'];

    $sql   = "SELECT * FROM users WHERE id = '$user_id'";
    $query = $con->query($sql) or die($con->error);
    $row   = $query->fetch_assoc();

    $account_type = $row['user_type'];

    if ($account_type === 'admin') {
        echo '<script>window.location.href="admin/dashboard.php";</script>';
    } elseif ($account_type === 'secretary') {
        echo '<script>window.location.href="secretary/dashboard.php";</script>';
    } else {
        echo '<script>window.location.href="resident/dashboard.php";</script>';
    }
}

// Get barangay information (expecting only one record)
$sql    = "SELECT * FROM `barangay_information`";
$query  = $con->prepare($sql) or die($con->error);
$query->execute();
$result = $query->get_result();

if ($row = $result->fetch_assoc()) {
    $barangay       = $row['barangay'];
    $zone           = $row['zone'];
    $district       = $row['district'];
    $image          = $row['image'];
    $image_path     = $row['image_path'];
    $id             = $row['id'];
    $postal_address = $row['postal_address'];
}

// Carousel functions
function make_query($con)
{
    $sql   = "SELECT * FROM carousel";
    $query = $con->query($sql) or die($con->error);
    return $query;
}

function make_slide_indicators($con)
{
    $output = '';
    $count  = 0;
    $result = make_query($con);

    while ($row = $result->fetch_assoc()) {
        $active  = ($count == 0) ? 'class="active"' : '';
        $output .= '<li data-target="#carouselExampleIndicators" data-slide-to="' . $count . '" ' . $active . '></li>';
        $count++;
    }
    return $output;
}

function make_slides($con)
{
    $output = '';
    $count  = 0;
    $result = make_query($con);

    while ($row = $result->fetch_assoc()) {
        $active  = ($count == 0) ? ' active' : '';
        $output .= '
            <div class="carousel-item' . $active . '">
                <img class="d-block w-100" src="' . $row["banner_image_path"] . '" alt="' . $row["banner_title"] . '" />
                <div class="carousel-caption">
                    <h3>' . $row["banner_title"] . '</h3>
                </div>
            </div>
        ';
        $count++;
    }
    return $output;
}
