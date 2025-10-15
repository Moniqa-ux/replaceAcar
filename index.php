<?php 

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

date_default_timezone_set('Europe/London');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader

require 'Vendors/vendor/autoload.php';

function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}        



if (isset($_POST['enquire_now'])){

    $errors             = array();
    $technical_error    = array();
    
    $name               = validate_input($_POST['name']);
    $phone              = validate_input($_POST['phone']);
    $message_im         = validate_input($_POST['message']);
    
    if (empty($name)) {
        $errors['Name_error'] = "This Field is required.";
    }

    if (empty($phone)) {
        $errors['telephone_number_error'] = "This Field is required.";
    } else {
        $telephone = $phone;
        if (!filter_var($telephone, FILTER_SANITIZE_NUMBER_INT)) {
            $errors['telephone_number_error'] = "Invalid Number format";
        }
    }

    if (empty($message_im)) {
        $errors['message_error'] = "This Field is required.";
    }

    
    
    if (count($errors) == 0){
    
    $message            = "<html>
                                <head>
                                    <style>
                                        table {
                                                border-collapse: collapse;
                                            }
                                        th, td {
                                            border: 1px solid #ccc;
                                            padding: 10px;
                                            text-align: left;
                                        }
                                        tr:nth-child(even) {
                                            background-color: #eee;
                                        }
                                        tr:nth-child(odd) {
                                            background-color: #fff;
                                        }                                                   
                                    </style>
                                </head>
                                <body><h1>Replace a Car - Contact Enquiry Details</h1>";
    $message .= "<table>
								
								<tr>
                                                                    <th>Name</th>
                                                                    <td>" . $name . "</td>
								</tr>
                                                                
								<tr>
                                                                    <th>Phone</th>
                                                                    <td>" . $phone . "</td>
								</tr>
                                                                
								<tr>
                                                                    <th>Message</th>
                                                                    <td>" . $message_im . "</td>
								</tr>
								
								
								</table></body>
        </html> ";
    
    
                    $mail = new PHPMailer(true);

                        try {
                            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
                            $mail->SMTPDebug = 0;
                            $mail->isSMTP();
                            $mail->Host = 'mail.replace-a-car.co.uk';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'form@replace-a-car.co.uk';
                            $mail->Password = 'Manager2025@';
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = 587;

                            //Recipients

                            $mail->setFrom('info@replace-a-car.co.uk', 'Replace A Car');
                            $mail->addAddress('shb.shk@gmail.com');
                            $mail->addAddress('sana@mediajunkie.onmicrosoft.com');
                            
                            $mail->isHTML(true);
                            $mail->Subject = 'Replace a Car - Contact Enquiry Details';
                            $mail->Body = $message;
                            
                            if ($mail->send()){
                                header("location: https://replace-a-car.co.uk/thank-you.php");
                            }
                            
                        } catch (Exception $e) {
                            $errors['sending_error'] = $e->getMessage();
                        }
                        
    }  
    
}else{
    
    $name               = "";
    $phone              = "";
    $message_im         = "";

    
}    

if (isset($_POST['contact_submit'])){

    $errors             = array();
    $technical_error    = array();
    
    $full_name                  = validate_input($_POST['full_name']);
    $email                      = validate_input($_POST['email']);
    $subject                    = validate_input($_POST['subject']);
    $message_contact            = validate_input($_POST['message_contact']);
    
    if (empty($full_name)) {
        $errors['full_name_error'] = "This Field is required.";
    }

    if (empty($email)) {
        $errors['email_error'] = "This Field is required.";
    } else {
        $email = $email;
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email_error'] = "Invalid email format";
        }
    }
    
    if (empty($subject)) {
        $errors['subject_error'] = "This Field is required.";
    }

    if (empty($message_contact)) {
        $errors['message_contact_error'] = "This Field is required.";
    }

    
    
    if (count($errors) == 0){
    
    $message            = "<html>
                                <head>
                                    <style>
                                        table {
                                                border-collapse: collapse;
                                            }
                                        th, td {
                                            border: 1px solid #ccc;
                                            padding: 10px;
                                            text-align: left;
                                        }
                                        tr:nth-child(even) {
                                            background-color: #eee;
                                        }
                                        tr:nth-child(odd) {
                                            background-color: #fff;
                                        }                                                   
                                    </style>
                                </head>
                                <body><h1>Replace a Car - Contact Enquiry Details</h1>";
    $message .= "<table>
								
								<tr>
                                                                    <th>Full Name</th>
                                                                    <td>" . $full_name . "</td>
								</tr>
                                                                
								<tr>
                                                                    <th>Email</th>
                                                                    <td>" . $email . "</td>
								</tr>
                                                                
								<tr>
                                                                    <th>Subject</th>
                                                                    <td>" . $subject . "</td>
								</tr>
                                                                
								<tr>
                                                                    <th>Message</th>
                                                                    <td>" . $message_contact . "</td>
								</tr>
								
								
								</table></body>
        </html> ";
    
    
                    $mail = new PHPMailer(true);

                        try {
                            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
                            $mail->SMTPDebug = 0;
                            $mail->isSMTP();
                            $mail->Host = 'mail.replace-a-car.co.uk';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'form@replace-a-car.co.uk';
                            $mail->Password = 'Manager2025@';
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = 587;

                            //Recipients

                            $mail->setFrom('info@replace-a-car.co.uk', 'Replace A Car');
                            $mail->addAddress('shb.shk@gmail.com');
                            $mail->addAddress('sana@mediajunkie.onmicrosoft.com');
                            
                            $mail->isHTML(true);
                            $mail->Subject = 'Replace a Car - Contact Enquiry Details';
                            $mail->Body = $message;
                            
                            if ($mail->send()){
                                header("location: https://replace-a-car.co.uk/thank-you.php");
                            }
                            
                        } catch (Exception $e) {
                            $errors['sending_error'] = $e->getMessage();
                        }
                        
    }  
    
}else{
    
    $name               = "";
    $phone              = "";
    $message_im         = "";

    
}    




?>



<!doctype html>
<html lang="zxx">

<head>
    <!-- All Meta -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- page title -->
    <title>Replace A Car</title>
    <!-- Favicon -->

    <!--All Css here -->
    <!--Bootstrap v3.3.7 css-->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <!-- Fontawesome css -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- owl carousel css -->
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
    <!-- monthly css -->
    <link rel="stylesheet" href="assets/css/monthly.css">
    <!-- normalize css -->
    <link rel="stylesheet" href="assets/css/normalize.css">
    <!--main style css-->
    <link rel="stylesheet" href="assets/css/main.css">
    <!--Responsive css-->
    <link rel="stylesheet" href="assets/css/responsive.css">
    <!-- modernizr js -->
    <script src="assets/js/vendor/modernizr-3.5.0.min.js"></script>
</head>
    <body>
        
        <!--[if lt IE 8]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade
            your browser</a> to improve your experience.</p>
        <![endif]-->
        
        <!-- Start Preloader Area-->
        <div class="preloader-area">
            <div class="spinner">
              <div class="dot1"></div>
              <div class="dot2"></div>
            </div>
        </div>
        <!-- End Preloader Area-->
        
        <!-- Start header area -->
        <header id="header-area">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="index.php"><img style="width: 250px" src="logo_color.png"></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mynavbar">
                    <span class="navbar-toggler-icon"><i class="fa fa-bars"></i></span></button>
                    <div class="collapse navbar-collapse justify-content-end" id="mynavbar">
                        <ul class="navbar-nav">
                            <li class="nav-item"><a class="page-scroll nav-link" href="#home">Home</a></li>
                            <li class="nav-item"><a class="page-scroll nav-link" href="#car">Fleets</a></li>
                            <li class="nav-item"><a class="page-scroll nav-link" href="#about">About</a></li>
                            <li class="nav-item"><a class="page-scroll nav-link" href="#service">Services</a></li>
                            <!--<li class="nav-item"><a class="page-scroll nav-link" href="#team">Support</a></li>-->
                            <!--<li class="nav-item"><a class="page-scroll nav-link" href="#testimonial">clients</a></li>-->
                            <!--<li class="nav-item"><a class="page-scroll nav-link" href="#blog">Blog</a></li>-->
                            <li class="nav-item"><a class="page-scroll nav-link" href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <!--End header area -->
        
        <!-- Start banner section -->
        <section class="slider-area" id="home">
            <div class="container-full">
                <div class="row">
                    <div class="single-slide owl-carousel">
                        <div class="slider-1">
                            <div class="carspace-overlay"></div>
                            <div class="container">
                                <div class="row">
                                    
                                    <div class="col-lg-6">
                                        <div class="hero-area text-left">
                                            <div class="hero-text">
                                                <h2>Reserve a Car</h2>
                                                <p>The most convenient way to reserve a vehicle or a van in a matter of seconds, from anywhere and at any time.</p>
                                            </div>
                                            <div class="welcome-btn">
                                                <a href="#car" class="carspace-btn page-scroll">All Fleets</a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6">
                                        <div class="pickup-form">
                                            
                                            <form action="<?php echo 'https://replace-a-car.co.uk/index.php' ?>" method="post">
                                                
                                                <div class="row">
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="ex1"><strong>Name</strong></label>
                                                            <input type="text" class="form-control" placeholder="Enter Name" id="ex1" name="name" value="<?php echo @$name ?>">
                                                            <?php echo isset($errors['Name_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['Name_error'] . '</span>' : '' ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="ex1"><strong>Phone</strong></label>
                                                            <input type="text" class="form-control" placeholder="Enter Phone" id="ex1" name="phone" value="<?php echo @$phone ?>">
                                                            <?php echo isset($errors['telephone_number_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['telephone_number_error'] . '</span>' : '' ?>                                                            
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <label for="ex1"><strong>Message</strong></label>
                                                        <div class="input-group">
                                                            
<!--                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-calendar"></i></span>
                                                            </div>-->
                                                            
                                                            <textarea cols="50" rows="10" class="form-control" name="message" placeholder="Enter Message" value="<?php echo @$message_im ?>"></textarea>
                                                            <div class="monthly" id="mycalendar2"></div>
                                                            
                                                        </div>
                                                        <?php echo isset($errors['message_error']) ? '<p style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['message_error'] . '</p>' : '' ?>                                                            
                                                        
                                                        
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="picking-btn text-center">
                                                            <button type="submit" name="enquire_now" class="carspace-btn">Enquire Now</button>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </form>
                                            
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <div class="slider-2">
                            <div class="carspace-overlay"></div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="hero-area text-left">
                                            <div class="hero-text">
                                                <h2>PCO Cars for London</h2>
                                                <p>The Bests Place To Find TFL licensed cars.</p>
                                            </div>
                                            <div class="welcome-btn">
                                                <a href="#car" class="carspace-btn page-scroll">All Fleets</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="pickup-form">
                                            <form action="#">
                                                <div class="row">
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="ex1"><strong>Name</strong></label>
                                                            <input type="text" class="form-control" placeholder="Enter Name" id="ex1" name="name" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="ex1"><strong>Phone</strong></label>
                                                            <input type="text" class="form-control" placeholder="Enter Phone" id="ex1" name="name" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <label for="ex1"><strong>Message</strong></label>
                                                        <div class="input-group">
                                                            
<!--                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-calendar"></i></span>
                                                            </div>-->
                                                            
                                                            <textarea cols="50" rows="10" class="form-control" placeholder="Enter Message" value=""></textarea>
                                                            <div class="monthly" id="mycalendar2"></div>
                                                            
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-lg-12">
                                                        <div class="picking-btn text-center">
                                                            <button type="submit" class="carspace-btn">Enquire Now</button>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </section>
        <!-- End banner section -->
        
        <!--Start what-we-offer section -->
        <section class="what-we-offer section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="offer-area">
                            <div class="single-offer">
                                <img src="assets/img/we-1.jpg" class="img-fluid" alt="">
                                <div class="single-offer-text">
                                    <div class="title">
                                        <h4>CREDIT HIRE SERVICES</h4>
                                        <h5>All UK</h5>
                                    </div>
                                    <p>The Place To Find Licensed Professional Credit Hire And Vehicle Claims Services</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="offer-area">
                            <div class="single-offer">
                                <img src="assets/img/we-2.jpg" class="img-fluid" alt="">
                                <div class="single-offer-text">
                                    <div class="title">
                                        <h4>Airport Transfer</h4>
                                        <h5>All UK</h5>
                                    </div>
                                    <p>Request a trip on-demand or in advance, whether you're travelling for business or pleasure, to ensure a safe and seamless journey.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="offer-area">
                            <div class="single-offer">
                                <img src="assets/img/we-3.jpg" class="img-fluid" alt="">
                                <div class="single-offer-text">
                                    <div class="title">
                                        <h4>Short-Term Car Hire</h4>
                                        <h5>All UK</h5>
                                    </div>
                                    <p>We will supply you with a PCO car equipped with all of the necessities so that you can go on the road right away.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End what-we-offer section -->
        
        <!--Start car-area section -->
        
        <section class="car-area section-padding" id="car">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="carspace-header text-center">
                            <h2>Our <span>Fleets</span></h2>
                            <p>We provide BMW, Audi, Mercedes, and other luxury brands. We've put together a collection of vehicles to provide you with a wide range of choices.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="car-slide owl-carousel">
                        
                        <div class="row single-car">
                            <div class="col-md-3">
                                <div class="car-title">
                                    <h4>MERCEDES-BENZ E 220 D</h4>
                                </div>
                                <div class="car-price">
                                    <h1><strong>2020 <span>Year</span></strong></h1>
                                </div>
                                <a style="color: white" class="carspace-btn">MERCEDES</a>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="car-img">
                                    <a>
                                        <img src="https://replace-a-car.co.uk/2017.png" class="img-responsive" alt="" style="width: 700px; margin-left: -106px; margin-top: -77px;">
                                        <!--<img src="assets/img/car-1.jpg" class="img-responsive" alt="">-->
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="car-info">
                                    <ul>
                                        <li>Doors <span>4</span></li>
                                        <li>Seats <span>5</span></li>
                                        <li>Luggage <span>2 Suitcases</span></li>
                                        <li>Transmission <span>Automatic</span></li>
                                        <li>Air conditioning <span>Yes</span></li>
                                        <li>Minimum age <span>25 years</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row single-car">
                            <div class="col-md-3">
                                <div class="car-title">
                                    <h4>MERCEDES-BENZ E 220 D</h4>
                                </div>
                                <div class="car-price">
                                    <h1><strong>2020 <span>Year</span></strong></h1>
                                </div>
                                <a style="color: white" class="carspace-btn">MERCEDES</a>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="car-img">
                                    <a>
                                        <img src="https://replace-a-car.co.uk/2017.png" class="img-responsive" alt="" style="width: 700px; margin-left: -106px; margin-top: -77px;">
                                        <!--<img src="assets/img/car-1.jpg" class="img-responsive" alt="">-->
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="car-info">
                                    <ul>
                                        <li>Doors <span>4</span></li>
                                        <li>Seats <span>5</span></li>
                                        <li>Luggage <span>2 Suitcases</span></li>
                                        <li>Transmission <span>Automatic</span></li>
                                        <li>Air conditioning <span>Yes</span></li>
                                        <li>Minimum age <span>25 years</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                                                
                    </div>
                </div>
            </div>
        </section>
        
        <!--End car-area section -->
        
        <!-- Start About-us section -->
        <section class="about-us section-padding" id="about">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="carspace-header text-center">
                            <h2>About <span>us</span></h2>
                            <p>Replace A Car has been delivering unrivalled service to the leisure and commercial sectors by combining exceptionally reasonable pricing, great customer service, and a leading fleet of top premium brands.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-info">
                            <h2>Welcome to Replace A Car</h2>
                            <p>Replace A Car is an established provider of credit hire to motorists throughout London. With years of experience in the motor insurance industry we provide a stress-free service from the second you are involved in a road traffic accident until your car has been fully repaired.</p>
                            <p>We at Replace A Car have always put our clients needs first with the highest possible level of service directly and through our service providers like the repair garages. That's why,we only work with approved garages who can provide our clients with fast and efficient vehicle repairs.</p>
                            <p>We will handle your claim, negotiate with the insurance company and liaise with you regarding the best way to get your vehicle back on the road.</p>
                            <p>If you depend on your vehicle for work, then it is more important to get you back on the road and return to work as soon as possible.</p>
                            <p>This is made easier as our vehicles are already licenced by TFL so we can provide a credit which will allow you to return back to work the following day.</p>
                        </div>
                        
                        <div class="about-btn">
                            <!--<a href="#contact" class="carspace-btn">Contact us</a>-->
                        </div>
                        
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="about-right">
                            <!--<img src="assets/img/about-right.jpg" class="img-fluid" alt="">-->
                            <img src="https://arrowcarhire.co.uk/wp-content/uploads/2022/06/sten-rademaker-UZUzvJEvKnI-unsplash.jpg" class="img-fluid" alt="">
                        </div>
                    </div>
                    
                </div>
            </div>
        </section><!--End About-us section -->
        
        <!-- Start Service section -->
        <section class="service section-padding" id="service">
            <div class="container">
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="carspace-header text-center">
                            <h2>Our <span>Service</span></h2>
                            <p>We offer services for Credit Hire, PCO Car Rental, Accident Management, Credit Repair and Storage.</p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-1.png" class="img-fluid" alt="">-->
                                <img src="CREDIT-HIRE.png" class="img-fluid" alt="">
                            </div>
                            <div class="carspace-details">
                                <h5>Credit Hire</h5>
                                <p style="text-align: left;">We can deal with all aspects of clients claims which occur after an accident.This includes vehicle-related damage such as vehicle recovery, car repairs, total loss or write off payment, and diminution. In addition to this we also deal with credit hire matters.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-2.png" class="img-fluid" alt="">-->
                                <img src="PCO-CAR-RENTAL.png" class="img-fluid" alt="">                                
                            </div>
                            <div class="carspace-details">
                                <h5>PCO Car Rental </h5>
                                <p style="text-align: left;">Replace A Car provide you with a PCO car with all the essentials, so you can get on the road immediately. offering Quality cars and simple solutions, With low commitment. If the car breaks down then we shall sort it out. We got you fully covered.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-3.png" class="img-fluid" alt="">-->
                                <img src="ACCIDENT-MANAGEMENT.jpg" class="img-fluid" alt="">                                
                            </div>
                            <div class="carspace-details">
                                <h5>Accident Management</h5>
                                <p style="text-align: left;">We appreciate the need to get customers back on the road during the claims process. We shall investigate the need to provide a replacement vehicle to the customer, prior to instruction, to ensure a valid requirement. </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-4.png" class="img-fluid" alt="">-->
                                <img src="CREDIT-REPAIR.png" class="img-fluid" alt="">                                
                            </div>
                            <div class="carspace-details">
                                <h5>Credit Repair </h5>
                                <p style="text-align: left;">We have a broad network of garages and body shops that are insurance authorised and can perform your vehicle repairs quickly and efficiently. Our team of highly trained and qualified specialists will get you back in the driver's seat with minimal hassle, using cutting-edge technology and procedures.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-5.png" class="img-fluid" alt="">-->
                                <img src="RECOVERY-STORAGE.png" class="img-fluid" alt="">                                
                            </div>
                            <div class="carspace-details">
                                <h5>Recovery & Storage</h5>
                                <p style="text-align: left;">Replace A Car can recover your vehicle from the roadside and place it into a secure storage facility, Even if your vehicle cannot be driven. These services are available 24/7.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="carspace-box">
                            <div class="carspace-icon">
                                <!--<img src="assets/img/service-6.png" class="img-fluid" alt="">-->
                                <img src="support.png" class="img-fluid" alt="">                                
                            </div>
                            <div class="carspace-details">
                                <h5>24/7 Support</h5>
                                <p style="text-align: left;">All services and customer support are available 24/7</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section><!-- End Service section -->
        
        <!--Start faq section -->
        <section class="faq section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="carspace-header text-center">
                            <h2>F. <span>A</span>.Q</h2>
                            <p>Frequently Asked Questions</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="faq-img">
                            <img src="assets/img/faq.png" class="img-fluid" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="faq-area">
                            <div id="accordion">
                                <div class="card f-bottom">
                                    <div class="card-header" id="headingOne">
                                        <h5 class="mb-0"><a class="btn collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                          Why hire the car from Replace A Car?
                                            <i class="fa fa-angle-down"></i>
                                            <i class="fa fa-angle-up"></i>
                                        </a></h5>
                                    </div>
                                    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            Nowadays, everyone is looking for cost-cutting strategies to lower expenses and save more money to enjoy more in the future. PCO rentals allow you to not only save money but also make more! You can easily purchase your own PCO vehicle/rent a vehicle and begin working as a private driver, earning much more than a respectable full-time employment. Replace A Car has gathered the best PCO vehicle hire in London with low rates and good quality.
                                        </div>
                                    </div>
                                </div>
                                <div class="card f-bottom">
                                    <div class="card-header" id="headingTwo">
                                        <h5 class="mb-0"><a class="btn" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                          What exactly is PCO Car Hire?

                                            <i class="fa fa-angle-down"></i>
                                            <i class="fa fa-angle-up"></i>
                                        </a></h5>
                                    </div>
                                    <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            PCO means Public Carriage Office, which provides additional transport options such as private hiring cars. You can join these offices and work as a private driver, similar to an Uber driver, if you hire a PCO car. The crucial thing is that you have total control on your work schedule, and you may choose your work days and car based on your preferences. So a PCO vehicle hire is a company, such as Replace A Car, provides to drivers to use car.
                                        </div>
                                    </div>
                                </div>
                                <div class="card f-bottom">
                                    <div class="card-header" id="headingThree">
                                        <h5 class="mb-0"><a class="btn collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                          What is the cost of renting a car?
                                            <i class="fa fa-angle-down"></i>
                                            <i class="fa fa-angle-up"></i>
                                        </a></h5>
                                    </div>
                                    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            The first question that could arise after settling on a PCO vehicle is, “How much should I spend? The answer will cost a company, any type of car you want to hire. It is advised you to get a vehicle with higher model because they are easier to maintain and more attractive. Your passengers will tip you more if they travel in a nicer vehicle. It should be highlighted that the weekly earnings of a typical PCO driver exceed the rents.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--End faq section -->
        
        <!-- Start contact section -->
        <section class="contact section-padding" id="contact">
            
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="carspace-header text-center">
                            <h2>Contact <span>us</span></h2>
                            <p>Contact our customer support team if you have any further questions. We are here to help you out.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="map-area">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2481.548529007468!2d-0.0017071844150045817!3d51.539840016151985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47d8a78a730bffff%3A0xf1c1540f9cd2b00!2s1st%20Floor%2C%20415%20High%20St%2C%20London%20E15%204QZ%2C%20UK!5e0!3m2!1sen!2s!4v1645716169210!5m2!1sen!2s" width="100%" height="550" style="border:0;" allowfullscreen=""></iframe>
            </div>
            
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="contact-bg">
                            <form class="cmxform" id="contact-form" method="POST" action="https://replace-a-car.co.uk/index.php#contact">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input style="color: black !important" type="text" class="form-control" placeholder="Your Name" name="full_name">
                                            <?php echo isset($errors['full_name_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['full_name_error'] . '</span>' : '' ?>                                            
                                        </div>
                                        <div class="form-group">
                                            <input style="color: black !important" type="email" class="form-control" placeholder="Your Email" name="email">
                                            <?php echo isset($errors['email_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['email_error'] . '</span>' : '' ?>
                                        </div>
                                        <div class="form-group">
                                            <input style="color: black !important" type="text" class="form-control" placeholder="Subject" name="subject">
                                            <?php echo isset($errors['subject_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['subject_error'] . '</span>' : '' ?>                                            
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <textarea style="color: black !important" class="form-control" rows="6" placeholder="Message" name="message_contact"></textarea>
                                            <?php echo isset($errors['message_contact_error']) ? '<span style="color: red; top: 9px; position: relative; font-weight: bolder;">' . $errors['message_contact_error'] . '</span>' : '' ?>                                            
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div class="confirm">
                                            <button type="submit" name="contact_submit" class="carspace-btn submit" value="submit"><i class="fa fa-paper-plane-o"></i>Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End contact section -->        
        
        <!--start widget-area section -->
        <section class="widget-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 w-bottom">
                        <div class="footer-about">
                            <h4>Repair A Car</h4>
                            <p>Replace A Car is an established provider of credit hire to motorists throughout London. With years of experience in the motor insurance industry we provide a stress-free service from the second you are involved in a road traffic accident until your car has been fully repaired.</p>
                        </div>
                        <div class="about-social">
                            <!--<h6>Stay connected</h6>-->
<!--                            <ul>
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                <li><a href="#"><i class="fa fa-pinterest-p"></i></a></li>
                            </ul>-->
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 w-bottom">
                        <div class="f-widget-title">
                            <h4>our Vehicles</h4>
                        </div>
                        <div class="categories">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <ul>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Toyota</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Honda</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Ford </a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Hyundai-Kia</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>BMW X1</a></li>
                                    </ul>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <ul>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>BMW X5</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Toyota</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Honda</a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>Ford </a></li>
                                        <li><a style="color: white"><i class="fa fa-angle-right"></i>BMW M760Li</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6 w-bottom">
                        <div class="f-widget-title">
                            <h4>Contact Info</h4>
                        </div>
                        <div class="contact-info">
                            <ul>
                                <li class="clearfix">
                                    <span class="span-1">Address:</span>
                                    <span class="span-2">Unit 1026, 1st Floor 415 High Street, London, England, E15 4QZ</span>
                                </li>
                                
                                <li class="clearfix">
                                    <span class="span-1">Reservations </span>
                                    <span class="span-2"><a href="mailto:reservations@replace-a-car.co.uk" class="__cf_email__"> reservations@replace-a-car.co.uk</a></span>
                                </li>
                                
                                <li class="clearfix">
                                    <span class="span-1">Partners </span>
                                    <span class="span-2"><a href="mailto:partners@replace-a-car.co.uk" class="__cf_email__"> partners@replace-a-car.co.uk</a></span>
                                </li>
                                
                                <li class="clearfix">
                                    <span class="span-1">Email</span>
                                    <span class="span-2"><a href="mailto:info@replace-a-car.co.uk" class="__cf_email__">info@replace-a-car.co.uk</a></span>
                                </li>
                                
                                <li class="clearfix">
                                    <span class="span-1">Phone</span>
                                    <span class="span-2"><a href="tel:+447360515176" class="__cf_email__">0736 051 5176</a></span>
                                </li>
                                
                                <li class="clearfix">
                                    <span class="span-1">WhatsApp</span>
                                    <span class="span-2"><a href="https://api.whatsapp.com/send?phone=447360515176&text=HI" class="__cf_email__">0736 051 5176</a></span>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--End widget-area section -->
        <!-- Start Footer area -->
        <footer class="footer-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-xs-12">
                        <div class="footer-text">
                            <p>&copy; Copy Rights <?php echo date('Y'); ?> All Rights Reserved by repalce a car.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        
                        <div class="footer-social-link">
<!--                            <ul>
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            </ul>-->
                        </div>
                    </div>

                    <div class="col-md-12 col-xs-12">
                        <div class="footer-text" style="margin-top: 0">
                            <!--<p><strong>Disclaimer:</strong> REPLACE A CAR LIMITED, which is authorised and regulated by the Financial Conduct Authority. REPLACE A CAR LIMITED Registered in England No. 12683691. Registered Address: Unit 1026, 1st Floor 415 High Street, London, England, E15 4QZ</p>-->
<p><strong>Disclaimer:</strong> Replace a car is a trading style of NO WIN NO FEE CLAIMS LIMITED. A company registered in England and Wales. Company Number 177776.</p>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </footer><!-- End Footer area -->

        <!--Scroll-up-->
        <a id="scroll-up" ><i class="fa fa-angle-up"></i></a>
        <!-- jequery  -->
        <script data-cfasync="false" src="../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
        <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
        <!-- Bootstrap min.js  -->
        <script src="assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/bootstrap/js/popper.min.js"></script>
        <!-- Owl carousel js  -->
        <script src="assets/js/owl.carousel.min.js"></script>
        <!-- counterup js-->
        <script src="assets/js/jquery.counterup.min.js"></script>
        <script src="assets/js/waypoints.min.js"></script>
        <!-- wow js -->
        <script src="assets/js/monthly.js"></script>
        <!-- gmaps js -->
        <script src="https://maps.google.com/maps/api/js?key=AIzaSyBOQMDDOsJA0uHTqXTDHUogDJfaTST7hNQ&amp;callback"></script>
        <!--main js-->
        <script src="assets/js/main.js"></script>
        
        <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/679902f8825083258e0c53ae/1iimr76qg';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script--> 

    </body>

</html>