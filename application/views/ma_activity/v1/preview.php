<?php
//$activity = $activitydetails;
//print_r($activitydetails);
// echo count($activity_list);
// Get the value from language session
$language = $this->session->userdata('language');
if (!empty($activitydetails)) {
    $activity = $activitydetails[0];
    // Decode JSON fields
    $activity_title = json_decode($activity->activity_title, true);
    $activity_description = json_decode($activity->discription, true);
    $features_json = json_decode($activity->features_json, true);
    $Accessibility = json_decode($activity->Accessibility, true);
    $Bookingpolicy = json_decode($activity->Bookingpolicy, true);
    $cancellation_policy = json_decode($activity->cancellation_policy, true);
    $Insurancepolicy = json_decode($activity->Insurancepolicy, true);
    $terms_conditions = json_decode($activity->terms_conditions, true);
    $multtiple_image = json_decode($activity->multtiple_image, true);
    $additional_images = count($multtiple_image) - 3;
    $additional_images_count = ($additional_images <= 0) ? 0 : $additional_images;
    // Assign values to variables
    $activity_id = $activity->activity_id;
    $activity_title_english = $activity_title[0]['english'];
    $activity_title_arabic = $activity_title[0]['arabic'];
    $featured_image = $activity->featured_image;
    $start_time = $activity->start_time;
    $end_time = $activity->end_time;
    $price = $activity->price;
    $Cancellation = $activity->Cancellation;
    $Duration = $activity->Duration;
    $location = $activity->location;
    $activity_timings = $activity->activity_timings;
    $Instructor = $activity->Instructor;
    $price_type = $activity->price_type;
    $child_price = $activity->child_price;
    $description_english = $activity_description[0]['english'];
    $description_arabic = $activity_description[0]['arabic'];
    $features_json_english = $features_json[0]['english'];
    $features_json_arabic = $features_json[0]['arabic'];
    $Accessibility_english = $Accessibility[0]['english'];
    $Accessibility_arabic = $Accessibility[0]['arabic'];
    $Bookingpolicy_english = $Bookingpolicy[0]['english'];
    $Bookingpolicy_arabic = $Bookingpolicy[0]['arabic'];
    $cancellation_policy_english = $cancellation_policy[0]['english'];
    $cancellation_policy_arabic = $cancellation_policy[0]['arabic'];
    $Insurancepolicy_english = $Insurancepolicy[0]['english'];
    $Insurancepolicy_arabic = $Insurancepolicy[0]['arabic'];
    $terms_conditions_english = $terms_conditions[0]['english'];
    $terms_conditions_arabic = $terms_conditions[0]['arabic'];
    $country = $activity->country;
    $city = $activity->city;
    $created_date = $activity->created_date;
    $updated_date = $activity->updated_date;
    $latitude = $activity->lattitude;
    $longitude = $activity->longittude;
    $status = $activity->status;
    $done_by = $activity->done_by;
    $name = $activity->name;
    $nicename = $activity->nicename;
    $img_path = base_url('uploads/activity/multtiple_image/');
    $first_image = isset($multtiple_image[0]) ? $multtiple_image[0] : 'activity_default.png';
    $second_image = isset($multtiple_image[1]) ? $multtiple_image[1] : $first_image;
    $third_image = isset($multtiple_image[2]) ? $multtiple_image[2] : $first_image;
    $minimum_persons = $activity->minimum_persons;
    $category = $activity->category;    
$is_english = false;
if (!isset($_SESSION['language']) || $_SESSION['language'] == 'EN') {
    $is_english = true;
}
$address_full = json_decode($activity->address, true);
$address = !empty($address_full)? ( $is_english ? $address_full[0]['english']: $address_full[0]['arabic']):'';
}
?>
<section class="bc mt-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('activities') ?>">Activities</a></li>
                <li class="breadcrumb-item active"><a href="#"><?php echo $activity_title_english; ?></a></li>
            </ol>
        </nav>
    </div>
</section>

<!-- activity detail start -->
<?php if (!empty($activitydetails)) { ?>
    <section class="activity-detial n-ac-detial">
        <div class="container">
            <div class="ac-d-title">
                <?php if ($is_english) { ?>
                    <h2><?php echo $activity_title_english; ?></h2>
                <?php } else { ?>
                    <h2><?php echo $activity_title_arabic;?> </h2>
                <?php } ?>
                <!-- <a href=""> <i class="fas fa-location-dot    "></i> <?php //echo $name; ?>,<?php //echo $nicename; ?></a> -->
            </div>
            <div class="row g-4 ">
                <div class="col-12 activity-main-image">
                    <div class="row">
                        <div class="col-8">
                            <div class="d-img">
                                <a href="<?php echo $img_path . $first_image; ?>" data-fancybox="gallery"
                                    data-caption="Caption #1">
                                    <img src="<?php echo $img_path . $first_image; ?>" />
                                </a>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="row h-100 gy-3 align-items-stretch details-side-img">
                                <div class="col-12">
                                    <div class="s-img">
                                        <a href="<?php echo $img_path . $second_image; ?>" data-fancybox="gallery"
                                            data-caption="Caption #1">
                                            <img src="<?php echo $img_path . $second_image; ?>" />
                                        </a>
                                    </div>
                                    <div class="s-img">
                                    <?php if($additional_images_count>0){ ?><div class="count-num">+<?= $additional_images_count ?></div><?php } ?>
                                        <div class="overlay"></div> <!-- Overlay div -->
                                        <a href="<?php echo $img_path . $third_image; ?>" data-fancybox="gallery"
                                            data-caption="Caption #1">
                                            <img src="<?php echo $img_path . $third_image; ?>" />
                                        </a>
                                    </div>
                                    <?php
                                    foreach (array_slice($multtiple_image, 3) as $image):
                                        ?>
                                        <a href="<?php echo $img_path . $image; ?>" data-fancybox="gallery"
                                            data-caption="Caption #1">

                                        </a>
                                    <?php endforeach; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 activity-main-content">
                    <div class="row">
                        <div class="col-8">
                            <div class="detail-card">
                                <div class="detail-head">
                                    <div>
                                        <?php if ($is_english) { ?>
                                            <h2><?php echo $activity_title_english; ?></h2>
                                        <?php } else { ?>
                                            <h2><?php echo $activity_title_arabic;
                                            print_r('Arabic'); ?> </h2>
                                        <?php } ?>
                                        <h3><?php echo $name; ?>,
                                            <?php echo $nicename; ?>
                                        </h3>

                                        <p> <?php echo $address; ?></p>
                                    </div>
                                    <div class="d-h-r">

                                        <div class="rr mt-3">
                                            <?php
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $review_average) {
                                                    echo '<span class="fa fa-star checked"></span>';
                                                } else {
                                                    echo '<span class="fa fa-star"></span>';
                                                }
                                            }
                                            ?>
                                            <span><?= $review_average . '  |  ' . count($user_reviews) ?>
                                                reviews</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="detail-middle">
                                    <div class="high-div">
                                    <span class="high">
                                            <?php echo $category; ?> 
                                        </span>
                                        <span class="high">
                                            <?php echo $Duration; ?> Hour
                                        </span>
                                    </div>
                                    <p><?php if ($is_english) {
                                        echo $description_english;
                                    } else {
                                        echo $description_arabic;
                                    } ?>
                                    </p>
                                </div>
                                <div class="detail-foot">
                                    <div class="c-middle">
                                        <ul>
                                            <?php if ($Cancellation == 1) { ?>
                                                <li>
                                                    Free cancellation
                                                </li>
                                            <?php } else { ?>
                                                <li style="display: none;">
                                                    Free cancellation
                                                </li>
                                            <?php } ?>
                                            <?php if ($Instructor == 1) { ?>
                                                <li>
                                                    Experienced instructors are available
                                                </li>
                                            <?php } else { ?>
                                                <li style="display: none;">
                                                    Experienced instructors are available
                                                </li>
                                            <?php } ?>
                                        </ul>
                                        <h6 class="offer-c"><span class="t-ico">
                                                <img src="<?php echo base_url('assets/media/Discount.svg') ?>" alt="">
                                            </span> Get QAR 100 off, use coupon code LOVETRIPS</h6>

                                    </div>


                                </div>
                                <!-- maps -->
                                <div class="s-o-m">
                                    <a href="#" class="map" id="showMap">
                                        <i class="fa-solid fa-location-dot"></i> Show On Map
                                    </a>
                                </div>
                                <div class="map-card" id="map-detail">
                                </div>
                                <!-- map end -->
                                <div class="d-bottom-area">
                                    <h2 class="da-title">
                                        Information
                                    </h2>
                                    <div class="accordion" id="accordionExample">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                                    aria-expanded="false" aria-controls="collapseOne">
                                                    Highlights
                                                </button>
                                            </h2>
                                            <div id="collapseOne" class="accordion-collapse collapse "
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <p> <?php if ($is_english) { ?>
                                                            <?php echo $features_json_english; ?>
                                                        <?php } else { ?>
                                                            <?php echo $features_json_arabic; ?>
                                                        <?php } ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                    aria-expanded="false" aria-controls="collapseTwo">
                                                    Booking Policy
                                                </button>
                                            </h2>
                                            <div id="collapseTwo" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <?php if ($is_english) { ?>
                                                        <p><?php echo $Bookingpolicy_english; ?> </p>
                                                    <?php } else { ?>
                                                        <p><?php echo $Bookingpolicy_arabic; ?> </p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                                    aria-expanded="false" aria-controls="collapseThree">
                                                    Cancellation Policy
                                                </button>
                                            </h2>
                                            <div id="collapseThree" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <?php if ($is_english) { ?>
                                                        <p><?php echo $cancellation_policy_english; ?> </p>
                                                    <?php } else { ?>
                                                        <p><?php echo $cancellation_policy_arabic; ?> </p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapsefour"
                                                    aria-expanded="false" aria-controls="collapsefour">
                                                    Accessibility
                                                </button>
                                            </h2>
                                            <div id="collapsefour" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <?php if ($is_english) { ?>
                                                        <p><?php echo $Accessibility_english; ?> </p>
                                                    <?php } else { ?>
                                                        <p><?php echo $Accessibility_arabic; ?> </p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapsefive"
                                                    aria-expanded="false" aria-controls="collapsefive">
                                                    Guidelines
                                                </button>
                                            </h2>
                                            <div id="collapsefive" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <?php if ($is_english) { ?>
                                                        <p><?php echo $terms_conditions_english; ?> </p>
                                                    <?php } else { ?>
                                                        <p><?php echo $terms_conditions_arabic; ?> </p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapsesix"
                                                    aria-expanded="false" aria-controls="collapsesix">
                                                    Insurance Policy
                                                </button>
                                            </h2>
                                            <div id="collapsesix" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <?php if ($is_english) { ?>
                                                        <p><?php echo $Insurancepolicy_english; ?> </p>
                                                    <?php } else { ?>
                                                        <p><?php echo $Insurancepolicy_arabic; ?> </p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse" data-bs-target="#collapseseven"
                                                    aria-expanded="false" aria-controls="collapseseven">
                                                    Reviews
                                                </button>
                                            </h2>
                                            <div id="collapseseven" class="accordion-collapse collapse"
                                                data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <!-- dynamic reviews here -->
                                                    <div class="det-tab-body">
                                                        <h3>Reviews and Ratings</h3>
                                                        <?php if (!empty($user_reviews)) { ?>
                                                            <div class="rr r-card-rr">
                                                                <span class="fa fa-star checked"></span>
                                                                <?php $ratings = array_column($user_reviews, 'rv_rating');
                                                                // Calculate the average rating
                                                                $average = count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
                                                                $review_average = number_format($average, 2); // Format to 2 decimal places ?>
                                                                <span><?= $review_average . '  |  ' . count($user_reviews) ?>
                                                                    reviews</span>
                                                            </div>
                                                            <?php foreach ($user_reviews as $review) {
                                                                $rating = $review['rv_rating'];
                                                                $review_text = $review['rv_review'];
                                                                $username = $review['username'];
                                                                ?>
                                                                <div class="review-card">
                                                                    <div class="r-card-h">
                                                                        <div class="r-ico">
                                                                            <img src="<?= base_url() ?>assets/media/user.png"
                                                                                alt="">
                                                                        </div>
                                                                        <div class="card-cont">
                                                                            <h3><?= $username ?></h3>
                                                                            <div class="rr">
                                                                                <?php
                                                                                for ($i = 1; $i <= 5; $i++) {
                                                                                    if ($i <= $rating) {
                                                                                        echo '<span class="fa fa-star checked"></span>';
                                                                                    } else {
                                                                                        echo '<span class="fa fa-star"></span>';
                                                                                    }
                                                                                }
                                                                                ?>

                                                                                <span>(<?= $rating ?>)</span>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <p>“<?= $review_text ?>”</p>
                                                                    <p><?php echo timeAgo($review['rv_updated_at']); ?></p>
                                                                </div>
                                                            <?php }
                                                        } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="col-4">
                            <div class="map-card">
                                <div class="foot-r">

                                    <h2>
                                        QAR <?php echo $price; ?> <span>/ Per Person</span>
                                    </h2>
                                    <h2><span>Minimum number of people <?=$minimum_persons?></span></h2>
                                    <?php if ($limit_exceeded != 'full') {
                                        if (!$search_set) { ?><a href=" 
                                " data-bs-toggle="modal" data-bs-target="#bookModal" class="see-avail">Book Now</a>
                                        <?php } else { ?>
                                            <a href="<?php echo base_url('activities/process'); ?>" class="see-avail">Book Now</a>
                                        <?php }
                                    } else { ?>
                                        <div class="form-errors">Booking limit exceeded for particular activity. Please try
                                            another
                                            activity</div>
                                    <?php } ?>

                                </div>
                            </div>
                            <!-- <div class="map-card">
                    <div class="map-frame">
                        <img src="<?php echo base_url('assets/media/map-img.png') ?>" alt="">
                    </div>
                    <a href="" class="map"><i class="fa-solid fa-location-dot "></i> Show On Map</a>
                </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php } else { ?>
    <section class="activity-detial n-ac-detial">
        <span>No data found</span>
    </section>
<?php } ?>
<!-- activity detial end -->

<div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1> -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="search-area">
                    <div class="container">
                        <!-- <div class="j-ico text-center mb-3">
                        <img src="<?= base_url() ?>assets/media/jsky.svg" alt="">
                    </div>
                    <h1>Find Unique Activity Packages and Special Offers</h1> -->
                        <div class="search-wrapper">

                            <div class="tab-content" id="pills-tabContent">
                                <!-- <div class="act-type">
                                <div class="contents">
                                    <div class="item">
                                        <div class="act-divs">
                                            <input type="radio" name="act-list" id="1" checked>
                                            <label for="1"><span class="t-ico"><img src="<?= base_url() ?>assets/media/trend.png"
                                                        alt=""></span>Trending</label>
                                        </div>
                                    </div>
                                    <div class="item">
                                        <div class="act-divs">
                                            <input type="radio" name="act-list" id="2">
                                            <label for="2"><span class="t-ico"><img src="<?= base_url() ?>assets/media/water.png"
                                                        alt=""></span>Water Activities</label>
                                        </div>
                                    </div>
                                    <div class="item">
                                        <div class="act-divs">
                                            <input type="radio" name="act-list" id="3">
                                            <label for="3"><span class="t-ico"><img src="<?= base_url() ?>assets/media/desert.png"
                                                        alt=""></span>Desert Activities</label>
                                        </div>
                                    </div>
                                    <div class="item">
                                        <div class="act-divs">
                                            <input type="radio" name="act-list" id="4">
                                            <label for="4"><span class="t-ico"><img src="<?= base_url() ?>assets/media/tent.png"
                                                        alt=""></span>Cultural Activities</label>
                                        </div>
                                    </div>
                                    <div class="act-divs">
                                        <select name="cars" id="cars">
                                            <option value="volvo">Volvo</option>
                                            <option value="saab">Saab</option>
                                            <option value="mercedes">Mercedes</option>
                                            <option value="audi">Audi</option>
                                        </select>
                                    </div>

                                </div>

                            </div> -->
                                <div class="tab-pane fade show active " id="pills-5" role="tabpanel"
                                    aria-labelledby="pills-tab-5" tabindex="0">
                                    <div class="flight-search activity-search">
                                        <div class="search-form">
                                            <form action="<?php echo base_url('activities/book_now'); ?>" method="post"
                                                class="ajaxcall">

                                                <div class="flight-search-wrapper activiity-search-wrapper">
                                                    <div class="flight-search-content">

                                                        <div class="flight-search-item activity-search-item">
                                                            <div class="row g-3">

                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <div class="search-form-date">
                                                                            <div class="search-form-journey">
                                                                                <label>Starting Date</label>
                                                                                <div class="form-group-icon">
                                                                                    <input type="text"
                                                                                        name="journey-date"
                                                                                        class="form-control date-picker journey-date">
                                                                                    <i
                                                                                        class="fa-solid fa-angle-down"></i>
                                                                                </div>
                                                                                <p class="journey-day-name"></p>
                                                                            </div>
                                                                            <div class="search-form-return">
                                                                                <label>Return Date</label>
                                                                                <div class="form-group-icon">
                                                                                    <input type="text"
                                                                                        name="activity-date"
                                                                                        class="form-control date-picker return-date">
                                                                                </div>
                                                                                <p class="return-day-name"></p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group dropdown passenger-box">
                                                                        <div class="passenger-class" role="menu"
                                                                            data-bs-toggle="dropdown"
                                                                            aria-expanded="false">
                                                                            <label>Participants</label>
                                                                            <div class="form-group-icon">
                                                                                <div class="passenger-total"><span
                                                                                        class="passenger-total-amount">1</span>
                                                                                    Guests
                                                                                </div>
                                                                                <i class="fa-solid fa-angle-down"></i>
                                                                            </div>
                                                                            <p class="passenger-class-name">Age 18 &
                                                                                Above
                                                                            </p>
                                                                        </div>
                                                                        <div class="dropdown-menu dropdown-menu-end">
                                                                            <div
                                                                                class="drop-head d-flex justify-content-between">
                                                                                <div class="dropdown-item">
                                                                                    <div class="passenger-item">
                                                                                        <div class="passenger-info">
                                                                                            <h6>Adults</h6>
                                                                                            <p>12+ Years</p>
                                                                                        </div>
                                                                                        <div class="passenger-qty">
                                                                                            <button type="button"
                                                                                                class="minus-btn"><i
                                                                                                    class="fa-solid fa-minus"></i></button>
                                                                                            <input type="text"
                                                                                                name="adult"
                                                                                                class="qty-amount passenger-adult"
                                                                                                value="1" readonly>
                                                                                            <button type="button"
                                                                                                class="plus-btn"><i
                                                                                                    class="far fa-plus"></i></button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="dropdown-item">
                                                                                    <div class="passenger-item">
                                                                                        <div class="passenger-info">
                                                                                            <h6>Children</h6>
                                                                                            <p>2-12 Years</p>
                                                                                        </div>
                                                                                        <div class="passenger-qty">
                                                                                            <button type="button"
                                                                                                class="minus-btn"><i
                                                                                                    class="fa-solid fa-minus"></i></button>
                                                                                            <input type="text"
                                                                                                name="children"
                                                                                                class="qty-amount passenger-children"
                                                                                                value="0" readonly>
                                                                                            <button type="button"
                                                                                                class="plus-btn"><i
                                                                                                    class="far fa-plus"></i></button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="dropdown-item d-none">
                                                                                    <div class="passenger-item">
                                                                                        <div class="passenger-info">
                                                                                            <h6>Infant</h6>
                                                                                            <p>Below 2 Years</p>
                                                                                        </div>
                                                                                        <div class="passenger-qty">
                                                                                            <button type="button"
                                                                                                class="minus-btn"><i
                                                                                                    class="fa-solid fa-minus"></i></button>
                                                                                            <input type="text"
                                                                                                name="infant"
                                                                                                class="qty-amount passenger-infant"
                                                                                                value="0" readonly>
                                                                                            <button type="button"
                                                                                                class="plus-btn"><i
                                                                                                    class="far fa-plus"></i></button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- <div class="col-12">
                                                                    <div class="form-group">
                                                                        <div id="companySuggestionsactivity"></div>
                                                                        <label>Company Name</label>
                                                                        <div class="form-group-icon">
                                                                            <input type="text" id="company"
                                                                                name="company" class="form-control"
                                                                                placeholder="Enter Company Name"
                                                                                value="" autocomplete="off">
                                                                            <input type="text" id="companyid"
                                                                                name="companyid" class="form-control"
                                                                                value="" hidden>
                                                                        </div>
                                                                        <p class="passenger-class-name" id="pas_id">
                                                                            Employee Id:
                                                                        </p>
                                                                        <p>Comuna 1, Argentina</p> 
                                                                        <div class="modal-input position-relative"
                                                                            id="p_id_field">
                                                                            <input type="text"
                                                                                placeholder="Enter Employee Id">
                                                                            <button class="m-ok"
                                                                                type="button"><span>enter</span></button>

                                                                        </div>
                                                                    </div>
                                                                </div> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="search-btn">
                                                    <button type="button" class="theme-btn "
                                                        onclick="replaceContent()">Search</button>
                                                </div> -->
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
                <button type="submit" id="submit-button" class="btn done-btn">Confirm</button>
                </form>
            </div>
        </div>
    </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
    integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo base_url('assets/js/modernizr.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/isotope.pkgd.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery.appear.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery.easing.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/counter-up.js') ?>"></script>
<script src="<?php echo base_url('assets/js/masonry.pkgd.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery.nice-select.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery-ui.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/jquery.timepicker.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/wow.min.js') ?>"></script>
<script src="<?php echo base_url('assets/js/main.js') ?>"></script>
<script src="<?php echo base_url('assets/js/search-box.js') ?>"></script>
<!-- new js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"
    integrity="sha512-uURl+ZXMBrF4AwGaWmEetzrd+J5/8NRkWAvJx5sbPSSuOb0bZLqf+tOzniObO00BjHa/dD7gub9oCGMLPQHtQA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?php echo base_url('assets/js/script.js') ?>"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<div id="companySuggestionsactivity"></div>
<script>
    $('#company').keyup(function () {
        var query = $(this).val();
        if (query.length >= 2) {
            return $.get("<?php echo base_url('/Home/searchcomapny'); ?>", {
                query: query
            }, function (data) {
                var suggestions = JSON.parse(data);
                var html = '';
                suggestions.forEach(function (company) {
                    html += '<div><a onclick="takevaluecompany(\'' + company.id + '\', \'' + company.name + '\')">' + company.name + '</a></div>';

                });
                $('#companySuggestionsactivity').html(html);
            });
        } else {
            $('#companySuggestionsactivity').html('');
        }
    });

    function takevaluecompany(arg1, arg2) {
        // Close the dropdown
        $('#companySuggestionsactivity').html('');
        console.log("arg1: " + arg1);
        console.log("arg2: " + arg2);
        // Set the value to the input field
        $('#company').val(arg2);
        $('#companyid').val(arg1);
        const company = $('#company').val().trim();
        const companyId = $('#companyid').val().trim();
        // Show the modal
        $('#exampleModal').modal('show');
        if (company && companyId) {
            // Show employee ID input field if both fields have values
            $('#pas_id').show();
        } else {
            // Hide employee ID input field if either field is empty
            $('#pas_id').hide();
        }
    }
    $(document).ready(function () {
        $('.done-btn').on('click', function () {
            updateEmployeeId();
            // Optionally, hide the modal after updating
            $('#exampleModal').modal('hide');
        });
    });

    function updateEmployeeId() {
        // Get the value from the input field in the modal
        var employeeId = $('#employeeid').val();

        // Set the value of the textbox
        $('#employeeIdDisplay').val('Employee Id: ' + employeeId);

        // Unhide the textbox
        $('#employeeIdDisplay').show();
    }

    // Event listener for the "done" button
    $('.done-btn').on('click', function () {
        updateEmployeeId();
        // Optionally, hide the modal after updating
        $('#exampleModal').modal('hide');
    });

    $('form.ajaxcall').on('submit', function (event) {
        event.preventDefault();
        var $form = $(this);

        $.ajax({
            url: $form.attr('action'),
            method: $form.attr('method'),
            data: $form.serialize(),
            dataType: 'JSON',
            success: function (response) {
                if (response.success) {
                    if (response.redirect) {
                        location.href = response.redirect;
                    }
                } else {
                    alert(response.message);
                }
            }
        });
    });
</script>

<!-- maps js -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDRX2zvksd0lDvIny0Aip4KIoIpS6WbUDI&callback=initMapdetail"
    async defer></script>
<script>
    let map;
    const longitude = <?= $longitude ?>;
    const latitude = <?= $latitude ?>;


    function initMapdetail() {
        map = new google.maps.Map(document.getElementById('map-detail'), {
            center: {
                lat: latitude,
                lng: longitude
            },
            zoom: 15,
        });
        const marker = new google.maps.Marker({
            position: {
                lat: latitude,
                lng: longitude
            },
            map: map,
        });
    }
    document.getElementById('showMap').addEventListener('click', function (event) {
        event.preventDefault();
        const googleMapsUrl = `https://www.google.com/maps?q=${latitude},${longitude}`;
        window.open(googleMapsUrl, '_blank');
    });
</script>