<!DOCTYPE html>
<html lang="en">
 <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Contact Us</title>
       <?php include('include/css.php'); ?>
    </head>
    <body>
        <?php include('include/header.php'); ?>
        <section class="banner_area">
        	<div class="container">
        		<div class="banner_text">
        			<h3>Contact Us</h3>
        			<ul>
        				<li><a href="index.php">Home</a></li>
        				<li><a href="#">Contact Us</a></li>
        			</ul>
        		</div>
        	</div>
        </section>
        <section class="contact_form_area p_100">
        	<div class="container">
        		<div class="main_title">
					<h2>Get In Touch</h2>
					
				</div>
       			<div class="row">
       				<div class="col-lg-7">
       				    <?php
                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                // Get the form data
                                $name = $_POST['name'];
                                $email = $_POST['email'];
                                $mobile = $_POST['mobile'];
                                $message = $_POST['message'];
                            
                                // Email recipient
                                $to = "orders@editoneinternational.com";  // The email where inquiry will be sent
                            
                                // Subject of the email
                                $subject = "New Inquiry Chocolates";
                            
                                // Create the HTML message
                                $messageContent = "
                                <html>
                                <head>
                                    <title>New Inquiry Chocolates</title>
                                </head>
                                <body>
                                    <h3>New Inquiry Submission</h3>
                                    <p><strong>Name:</strong> $name</p>
                                    <p><strong>Email:</strong> $email</p>
                                    <p><strong>Mobile:</strong> $mobile</p>
                                    <p><strong>Message:</strong><br>$message</p>
                                </body>
                                </html>
                                ";
                            
                                // Headers for the email
                                $headers = "MIME-Version: 1.0" . "\r\n";
                                $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
                                $headers .= "orders@editoneinternational.com" . "\r\n";  // You can change this to your domain
                            
                                // Send the email
                                if (mail($to, $subject, $messageContent, $headers)) {
                                    echo "Message sent successfully.";
                                } else {
                                    echo "Message could not be sent. Please try again later.";
                                }
                            }
                            ?>
       					<form class="row contact_us_form"  method="post" id="contactForm" novalidate="novalidate">
							<div class="form-group col-md-6">
								<input type="text" class="form-control" id="name" name="name" placeholder="Your name" required>
							</div>
							<div class="form-group col-md-6">
								<input type="email" class="form-control" id="email" name="email" placeholder="Email address" required>
							</div>
							<div class="form-group col-md-12">
                                    <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile no." required pattern="^[0-9]{10}$" title="Please enter a valid 10 digit mobile number">
                            </div>
							<div class="form-group col-md-12">
								<textarea class="form-control" name="message" id="message" rows="1" placeholder="Wrtie message"></textarea>
							</div>
							<div class="form-group col-md-12">
								<button type="submit" value="submit" class="btn order_s_btn form-control">submit now</button>
							</div>
						</form>
       				</div>
       				<div class="col-lg-4 offset-md-1">
       					<div class="contact_details">
       						<div class="contact_d_item">
       							<h3>Address :</h3>
       							<p>A-47, Phase-1, Naraina Industrial Area, New Delhi 110028 (India)</p>
       						</div>
       						<div class="contact_d_item">
       							<h5>Phone : <a href="tel:+91-9871852545">+91-9871852545</a></h5>
       							<h5>Email : <a href="mailto:orders@editoneinternational.com">orders@editoneinternational.com</a></h5>
       						</div>
       					<!--	<div class="contact_d_item">
       							<h3>Opening Hours :</h3>
       							<p>8:00 AM – 10:00 PM</p>
       							<p>Monday – Sunday</p>
       						</div>-->
       					</div>
       				</div>
       			</div>
        	</div>
        </section>        
       <?php include('include/footer.php'); ?>
       <?php include('include/js.php'); ?>
       <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            var mobile = document.getElementById('mobile').value;
            var mobileRegex = /^[0-9]{10}$/;
    
            if (!mobileRegex.test(mobile)) {
                alert("Please enter a valid 10 digit mobile number.");
                e.preventDefault();
                return false;
            }
        });
    </script>
    </body>
</html>