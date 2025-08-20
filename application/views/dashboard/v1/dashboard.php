<?php
$language = $this->session->userdata('site_lang');
$english = true;
if (!isset($language)) {
    $lang = 'english';
    $english = true;
} else {
    $lang = $language;
    $english = false;
}
$language_active = $lang;
?>
<!-- Main Content -->
<div class="col-12">
    <div class="container">
        <!-- Info Boxes -->
        <div class="row">

            <div class="col-md-12">
                <div class="page-head">

                    <h2>Dashboard</h2>
                    <a href="<?= base_url('ma_activity/create') ?>" class="btn oryx-primary"><i class="fa fa-plus"></i>
                        Add Package</a>
                </div>

            </div>
            <div class="col-md-3 mb-3">
                <div class="card ox-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Total Booking</h5>
                            <h3><?= $total_bookings ?></h3>
                            <?php
                            if ($last_month_booking_percent >= 0) {
                                $color = 'success';
                            } else {
                                $color = 'danger';
                            }
                            ?>
                            <p><span class="text-success"><?= $last_month_booking_percent ?>% </span>From Last Month</p>
                        </div>
                        <div class="ox-card-icon">
                            <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.5494 4.53377C18.7983 4.53377 19 4.37784 19 4.18546V0.551441C19 0.359098 18.7983 0.203125 18.5494 0.203125H1.45062C1.20174 0.203125 1 0.359059 1 0.551441V19.087C1 19.2147 1.09029 19.3321 1.23536 19.393L3.3727 20.2915C3.50694 20.3479 3.669 20.3479 3.80323 20.2915L5.72526 19.4836L7.64734 20.2915C7.71443 20.3197 7.78854 20.3338 7.8626 20.3338C7.93667 20.3338 8.01078 20.3197 8.07787 20.2915L10 19.4835L11.922 20.2915C12.0562 20.3478 12.2183 20.3479 12.3526 20.2915L14.2746 19.4835L16.1967 20.2915C16.331 20.3479 16.493 20.3479 16.6272 20.2915L18.7645 19.393C18.9096 19.332 18.9999 19.2146 18.9999 19.087V5.48577C18.9999 5.29343 18.7982 5.13746 18.5493 5.13746C18.3004 5.13746 18.0987 5.29339 18.0987 5.48577V18.8799L16.412 19.589L14.4899 18.7811C14.3557 18.7246 14.1936 18.7246 14.0594 18.7811L12.1373 19.589L10.2153 18.7811C10.0811 18.7247 9.91902 18.7246 9.78473 18.7811L7.86266 19.589L5.94058 18.7811C5.80634 18.7246 5.64428 18.7246 5.51005 18.7811L3.58802 19.589L1.90125 18.88V0.899717H18.0988V4.18546C18.0988 4.37784 18.3004 4.53377 18.5494 4.53377Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.4" />
                                <path
                                    d="M10.2428 5.79492H3.75795C3.56046 5.79492 3.40039 6.04526 3.40039 6.35411C3.40039 6.6629 3.56042 6.9133 3.75795 6.9133H10.2428C10.4403 6.9133 10.6004 6.66296 10.6004 6.35411C10.6004 6.04532 10.4403 5.79492 10.2428 5.79492Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                                <path
                                    d="M5.23135 8.03223H3.96943C3.65514 8.03223 3.40039 8.28256 3.40039 8.59141C3.40039 8.9002 3.65507 9.1506 3.96943 9.1506H5.23135C5.54564 9.1506 5.80039 8.90026 5.80039 8.59141C5.80033 8.28263 5.54564 8.03223 5.23135 8.03223Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                                <path
                                    d="M13.7821 3.55859H3.81865C3.58764 3.55859 3.40039 3.80893 3.40039 4.11778C3.40039 4.42663 3.58759 4.67697 3.81865 4.67697H13.7821C14.0131 4.67697 14.2004 4.42663 14.2004 4.11778C14.2004 3.80893 14.0131 3.55859 13.7821 3.55859Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                            </svg>



                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card ox-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Upcoming Bookings</h5>
                            <h3><?= $upcoming_bookings ?></h3>
                            <a href="">Check Payment Status</a>
                        </div>
                        <div class="ox-card-icon">
                            <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.5494 4.53377C18.7983 4.53377 19 4.37784 19 4.18546V0.551441C19 0.359098 18.7983 0.203125 18.5494 0.203125H1.45062C1.20174 0.203125 1 0.359059 1 0.551441V19.087C1 19.2147 1.09029 19.3321 1.23536 19.393L3.3727 20.2915C3.50694 20.3479 3.669 20.3479 3.80323 20.2915L5.72526 19.4836L7.64734 20.2915C7.71443 20.3197 7.78854 20.3338 7.8626 20.3338C7.93667 20.3338 8.01078 20.3197 8.07787 20.2915L10 19.4835L11.922 20.2915C12.0562 20.3478 12.2183 20.3479 12.3526 20.2915L14.2746 19.4835L16.1967 20.2915C16.331 20.3479 16.493 20.3479 16.6272 20.2915L18.7645 19.393C18.9096 19.332 18.9999 19.2146 18.9999 19.087V5.48577C18.9999 5.29343 18.7982 5.13746 18.5493 5.13746C18.3004 5.13746 18.0987 5.29339 18.0987 5.48577V18.8799L16.412 19.589L14.4899 18.7811C14.3557 18.7246 14.1936 18.7246 14.0594 18.7811L12.1373 19.589L10.2153 18.7811C10.0811 18.7247 9.91902 18.7246 9.78473 18.7811L7.86266 19.589L5.94058 18.7811C5.80634 18.7246 5.64428 18.7246 5.51005 18.7811L3.58802 19.589L1.90125 18.88V0.899717H18.0988V4.18546C18.0988 4.37784 18.3004 4.53377 18.5494 4.53377Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.4" />
                                <path
                                    d="M10.2428 5.79492H3.75795C3.56046 5.79492 3.40039 6.04526 3.40039 6.35411C3.40039 6.6629 3.56042 6.9133 3.75795 6.9133H10.2428C10.4403 6.9133 10.6004 6.66296 10.6004 6.35411C10.6004 6.04532 10.4403 5.79492 10.2428 5.79492Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                                <path
                                    d="M5.23135 8.03223H3.96943C3.65514 8.03223 3.40039 8.28256 3.40039 8.59141C3.40039 8.9002 3.65507 9.1506 3.96943 9.1506H5.23135C5.54564 9.1506 5.80039 8.90026 5.80039 8.59141C5.80033 8.28263 5.54564 8.03223 5.23135 8.03223Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                                <path
                                    d="M13.7821 3.55859H3.81865C3.58764 3.55859 3.40039 3.80893 3.40039 4.11778C3.40039 4.42663 3.58759 4.67697 3.81865 4.67697H13.7821C14.0131 4.67697 14.2004 4.42663 14.2004 4.11778C14.2004 3.80893 14.0131 3.55859 13.7821 3.55859Z"
                                    fill="#8A1538" stroke="#8A1538" stroke-width="0.2" />
                            </svg>



                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card ox-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Total Activities</h5>
                            <h3><?= $total_activities_active ?></h3>
                            <?php
                            // if($total_activities_inactive>=0){
                            //     $color = 'success';
                            // }else{
                            //     $color = 'danger';
                            // }
                            $color = 'danger';
                            ?>
                            <p>Inactive Activities<span class="text-<?= $color ?>"> <?= $total_activities_inactive ?>
                                </span></p>
                        </div>
                        <div class="ox-card-icon">
                            <svg width="22" height="19" viewBox="0 0 22 19" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M19.4615 17.3204H2.53846C1.69231 17.3204 1 16.6302 1 15.7866V5.81699C1 4.97341 1.69231 4.2832 2.53846 4.2832H19.4615C20.3077 4.2832 21 4.97341 21 5.81699V15.7866C21 16.6302 20.3077 17.3204 19.4615 17.3204Z"
                                    stroke="#8A1538" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M5.61523 4.2832V17.3204" stroke="#8A1538" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.3848 4.2832V17.3204" stroke="#8A1538" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M14.8456 4.28339H7.15332V2.74961C7.15332 1.90602 7.84563 1.21582 8.69178 1.21582H13.3072C14.1533 1.21582 14.8456 1.90602 14.8456 2.74961V4.28339Z"
                                    stroke="#8A1538" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>


                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card ox-card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Total Revenue</h5>
                            <h3>QAR <?= $total_payments ?></h3>
                            <p><span class="text-success">+20% </span>From Last Month</p>
                        </div>
                        <div class="ox-card-icon">
                            <svg width="18" height="21" viewBox="0 0 18 21" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M1.42615 11.9316L2.07277 13.3563C1.62969 13.8441 1.38462 14.3752 1.38462 14.9141C1.38462 16.9055 4.74508 18.7854 9 18.7854C13.2549 18.7854 16.6154 16.9055 16.6154 14.9141C16.6154 14.3752 16.3689 13.8456 15.9272 13.3578L16.5863 11.944C17.4794 12.7802 18 13.793 18 14.9141C18 18.0529 13.9209 20.3339 9 20.3339C4.07908 20.3339 0 18.0529 0 14.9141C0 13.7868 0.526154 12.7709 1.42615 11.9316Z"
                                    fill="#8A1538" />
                                <path
                                    d="M1.42615 7.28613L2.07277 8.71077C1.62969 9.2001 1.38462 9.73124 1.38462 10.2686C1.38462 12.26 4.74508 14.1399 9 14.1399C13.2549 14.1399 16.6154 12.26 16.6154 10.2686C16.6154 9.7297 16.3689 9.2001 15.9272 8.71232L16.5863 7.29852C17.4794 8.13472 18 9.14745 18 10.2686C18 13.4074 13.9209 15.6884 9 15.6884C4.07908 15.6884 0 13.4074 0 10.2686C0 9.14126 0.526154 8.12543 1.42615 7.28613Z"
                                    fill="#8A1538" />
                                <path
                                    d="M9 11.0428C4.07908 11.0428 0 8.76179 0 5.62294C0 2.48409 4.07908 0.203125 9 0.203125C13.9209 0.203125 18 2.48409 18 5.62294C18 8.76179 13.9209 11.0428 9 11.0428ZM9 9.49424C13.2549 9.49424 16.6154 7.61434 16.6154 5.62294C16.6154 3.63155 13.2549 1.75164 9 1.75164C4.74508 1.75164 1.38462 3.63155 1.38462 5.62294C1.38462 7.61434 4.74508 9.49424 9 9.49424Z"
                                    fill="#8A1538" />
                            </svg>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphs -->
        <div class="row">
            <!-- Total Booking Report (Line Graph) -->
            <div class="col-md-8 mb-4">
                <div class="card ox-card">
                    <div class="card-header">
                        <h5>Total Booking Report (Monthly)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Booking Overview (Pie Chart) -->
            <div class="col-md-4 mb-4">
                <div class="card ox-card">
                    <div class="card-header">
                        <h5>Booking Overview</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>


        </div>

        <!-- Latest Booking Table -->
        <div class="card ox-card">
            <div class="card-header">
                <h5>Latest Bookings</h5>

                <a href="<?= base_url() . 'ma_activity/bookings' ?>" class="vall">View All</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Type</th>
                            <th>Booking Ref</th>
                            <th>Activity Name</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $total_price = 0;
                        $adult_price = 0;
                        $child_price = 0;
                        if (!empty($bookList)) {
                            foreach ($bookList as $row) {
                                $participants_arr = json_decode($row->participant_details, true);
                                $select_activity = array('activity_title as title');
                                $activity_row = get_row_by_id('bv_activities', array('activity_id' => $row->activity_id), $select_activity);
                                $activity_row_arr = json_decode($activity_row->title, true);
                                $module = 'Activity';
                                if ($row->booking_status == 1) {
                                    $paid_status = 'Unpaid';
                                    $status = 'Pending';
                                    $color = 'primary';
                                } else if ($row->booking_status == 2) {
                                    $paid_status = 'Paid';
                                    $status = 'Completed';
                                    $color = 'success';
                                } else {
                                    $paid_status = 'Cancelled';
                                    $status = 'Cancelled';
                                    $color = 'danger';
                                }
                                ?>
                                <tr>
                                    <td>
                                    <?php

                                    if (!empty($participants_arr)) {
                                        $count_parti = count($participants_arr['first_name']);
                                        for ($p = 0; $p < $count_parti; $p++) { ?>
                                            <?php echo $participants_arr['first_name'][$p] . "," . $participants_arr['last_name'][$p]; ?>
                                            <?php }

                                    } else {
                                        echo "There is not participants Data found!";
                                    } ?>
                                    </td>
                                    <td><?= $module ?></td>
                                    <td><?= $row->Reservation_id ?></td>
                                    <td><?= $english ? $activity_row_arr[0]['english'] : $activity_row_arr[0]['arabic'] ?></td>
                                    <td>1</td>
                                    <td>QAR <?= $row->bk_price ?></td>
                                    <td><b class="text-<?= $color ?>"><?= $paid_status ?></b></td>
                                    <td>
                                        <!--<button class="btn btn-success">Approved</button>-->
                                        <button class="btn btn-<?= $color ?>"><?= $status ?></button>
                                        <!--<button class="btn btn-warning">On Hold</button>-->
                                    </td>
                                    <td><a class="action-btn" href=""><i class=" fa fa-ellipsis"></i></a></td>
                                </tr>
                            <?php }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>
<!-- Bootstrap 5 JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script> -->
<!-- Optional: Chart.js for graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Chart.js Scripts -->

<script>
    var monthly_bookings = `<?= $monthly_bookings ?>`
    monthly_bookings = JSON.parse(monthly_bookings)
    var status_bookings = `<?= $status_bookings ?>`
    console.log('status_bookings', status_bookings)
    status_bookings = JSON.parse(status_bookings)
    // Total Booking Report (Line Chart)
    var ctxLine = document.getElementById('lineChart').getContext('2d');
    var lineChart = new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ],
            datasets: [{
                label: 'Total Bookings',
                data: monthly_bookings,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        }
    });

    // Booking Overview (Pie Chart)
    var ctxPie = document.getElementById('pieChart').getContext('2d');
    var pieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ['Pending','Completed',  'Canceled'],
            datasets: [{
                data: status_bookings,
                backgroundColor: ['#ffc107','#28a745', '#dc3545']
            }]
        }
    });
</script>