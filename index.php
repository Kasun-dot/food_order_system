<?php
  include 'mysql_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="main.css" style="text/css">
    <title>WoW FooD</title>
</head>
<body style="background-color:rgb(243, 243, 237);">
<!--nav bar-->
    <div class="navbar">

        <div class="inner-nav">
            <img src="images/logo.png" alt="This is an logo image">
        </div>

        <div class="inner-nav">
            <a href="index.php" class="choice">HOME</a>
            <a href="customer-category.php" class="choice">CATEGORIES</a>
            <a href="all-foods.php" class="choice">FOODS</a>
        </div>

        <div class="inner-nav">
            <img src="images/QR.png" alt="This is an image" style="width:50px; height:50px; margin-left:30px;">
            <img src="images/QR.png" alt="This is an image" style="width:50px; height:50px;">
        </div>

    </div>

<!--nav bar-->

<!--home image area-->

    <div class="home-image">
        <div style="margin-right:25px; color:white;">
            <h4>WE WORK HARD, WE PLAY HARD</h4>
            <h1>WE ARE COMMITTED TO SERVING</h1>
            <h1>YOU THE MOST DELICIOUS FOODS</h1>
        </div>
    </div>

<!--home image area-->

<!--home reviews-->

    <div class="home-review">

        <div class=home-review-one>
           <div class="home-review-one-top">
               <div class="home-review-two">
                   <img src="images/momo.jpg" alt="This is an image">
               </div>
           </div>
           <div class="home-review-one-bottom">
               <h5>DELICIOUS FOODS</h5>
               <p style="text-align:center; color:#49433a;">Mouthwatering dishes bursting with flavor, from rich pastas to sweet desserts, every bite is heavenly.</p>
           </div>

        </div>

        <div class=home-review-one>
           <div class="home-review-one-top">
               <div class="home-review-two">
                  <img src="images/menu-pizza.jpg" alt="This is an image">
               </div>
           </div>
           <div class="home-review-one-bottom">
               <h5>QUICK SERVICE</h5>
               <p style="text-align:center; color:#49433a;">Fast, efficient service ensures you get your delicious meal quickly, with friendly staff and minimal wait time.</p>
           </div>

        </div>

        <div class=home-review-one>
           <div class="home-review-one-top">
               <div class="home-review-two">
                  <img src="images/burger.jpg" alt="This is an image">
               </div>
           </div>
           <div class="home-review-one-bottom">
               <h5>REASONABLE PRICING</h5>
               <p style="text-align:center; color:#49433a;">Affordable prices on tasty dishes make dining out enjoyable without breaking the bank, offering great value.</p>
           </div>

        </div>

        <div class=home-review-one>
           <div class="home-review-one-top">
               <div class="home-review-two">
                    <img src="images/menu-momo.jpg" alt="This is an image">
               </div>
           </div>
           <div class="home-review-one-bottom">
                <h5>HAPPY CIENT</h5>
                <p style="text-align:center; color:#49433a;">Happy clients enjoy delicious meals, friendly service, and a welcoming atmosphere, making them return again and again.</p>
           </div>

        </div>

    </div>

<!--home reviews-->

   <h1 style="text-align:center; color:#d48814; margin-top:50px;">Explore Foods</h1>

<!--home explore foods-->

<div class="explore-foods-outer">
    <div class="explore-foods-one">
        <div class="explore-foods-inner bg1"><h4>PIZZA</h4></div>
        <div class="explore-foods-inner bg2"><h4>BURGER</h4></div>
        <div class="explore-foods-inner bg3"><h4>MOMO</h4></div>  
    </div>
    
    <div class="explore-foods-one">
        <div class="explore-foods-inner bg4"><h4>KOTTU</h4></div>
        <div class="explore-foods-inner bg5"><h4>RICE</h4></div>
        <div class="explore-foods-inner bg6"><h4>NOODLES</h4></div> 
    </div>
</div>
<!--home explore foods-->

<!--why choose us-->
    <div class="values-outer">
        <div class="values-one">
            <h5 style="color:#FE214F;">values & features</h5>
            <h3 style="color:#cde76f;">Why you choose us?</h3>
            <ul>
                <li>Quality of Food: Fresh ingredients, well-prepared dishes, and great taste.</li>
                <li>Service: Friendly, attentive, and knowledgeable staff that make dining enjoyable.</li>
                <li>Reputation: Positive reviews and word-of-mouth recommendations from others.</li>
                <li>Variety: Diverse menu options catering to different tastes and dietary preferences.</li>
                <li>Price: Offers good value for the quality and portion sizes.</li>
            </ul>
        </div>
        <div class="values-one values-bg">

        </div>
    </div>
<!--why choose us-->


<!--complain-->

    <div class="complain-outer">
        <div class="complain-one">
            <h3 style="color:red;">WE VALUE YOUR COMPLAINS ABOUT OUT SERVICES</h3>
             <h1 style="color:yellow; text-align:center;">Our products simply provide the quality of being clear and tasty.</h1>
        </div>
    </div>
<!--complain-->

<!--contact us-->

    <div class="contact-outer">
        <div class="contact-one">
            <h2 style="color:brown">Contact us</h2>
            <h4 style="color:red">No.367 A,</h4>
            <h4 style="color:red">Second Flour,</h4>
            <h4 style="color:red">Kegalle</h4>
            <h6 style="color:#FE214F;">071-2514352</h6>
            <p><a href="www.google.com">wowfoods@gmail.com</a></p>
        </div>
        <div class="contact-one">
            <iframe  width="100%" height="300px" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=1%20Grafton%20Street,%20Dublin,%20Ireland+(My%20Business%20Name)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"><a href="https://www.gps.ie/">gps systems</a></iframe>
        </div>
    </div>
<!--contact us-->

<!--footer-->
    <div class="footer">
            
           <div>
             <h6>Follow us on</h6>
           </div>
       
            <div class="smedia fbg1">
                <img src="https://img.freepik.com/free-psd/social-media-logo-design_23-2151296987.jpg" alt="This is an image">
            </div>
            <div class="smedia fbg1">
                <img src="https://img.freepik.com/premium-vector/instagram-icon_459124-2001.jpg?semt=ais_hybrid" alt="This is an image">
            </div>
            <div class="smedia fbg1">
                <img src="https://t4.ftcdn.net/jpg/04/83/36/97/360_F_483369745_d9uQmdRaUGrZjuZC95rh10o64eYunK6c.jpg" alt="This an image">
            </div>

            <div>
             <h6>Facebook Instagrame Twitter</h6>
           </div>
        
    </div>
<!--footer-->

</body>
</html>