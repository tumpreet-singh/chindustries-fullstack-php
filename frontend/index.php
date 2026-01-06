<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to our hotel. We provide the best services for your stay.">
    <title>CH Industries</title>
    <link rel="stylesheet" href="./sass/styles.scss">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css"
        integrity="sha512-BnbUDfEUfV0Slx6TunuB042k9tuKe3xrD6q4mg5Ed72LTgzDIcLPxg6yI2gcMFRyomt+yJJxE+zJwNmxki6/RA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
    .cropped-image {
        width: 100%;
        height: 500px;
        overflow: hidden;
    }
    .cropped-image img {
        width: 100%;
        height: auto;
    }
    .cards {
  background-color:rgb(184, 184, 184); // Darker industrial grey
  padding: 90px 0;
  
  .card {
    margin-bottom: 20px;
    background-color: #3e3e3e; // Dark card background
    border: 1px solid #555; // Subtle border
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    
    &:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }
    
    .img_area {
      height: 200px;
      overflow: hidden;
      
      img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease-in-out;
        
        &:hover {
          transform: scale(1.1);
        }
      }
    }
    
    .card-body {
      padding: 15px;
      
      .card-title {
        font-size: 20px;
        font-weight: 600;
        color: #e0e0e0; // Light grey title
        border-bottom: 1px solid #555;
        padding-bottom: 10px;
        margin-bottom: 15px;
      }
      
      .card-text {
        font-size: 14px;
        color: #b0b0b0; // Soft text color
      }
      
      .btn-primary {
        background-color: #6c757d; // Muted steel blue / grey
        border: none;
        border-radius: 25px;
        padding: 8px 20px;
        font-size: 14px;
        transition: background-color 0.3s ease;
        
        &:hover {
          background-color: #5a6268; // Slightly darker on hover
        }
      }
    }
  }
}

</style>

</head>

<body>
    
    <?php include  "./components/navbar.php" ?>
    <div class="swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="./images/front1.jpg" alt="Slide 1"></div>
            <div class="swiper-slide"><img src="./images/front3.jpg" alt="Slide 1"></div>
            <div class="swiper-slide"><div class="cropped-image"><img src="./images/front2.jpg" alt="Factory"></div></div>
<div class="cropped-image">
    <img src="./images/front2.jpg" alt="Factory">
</div>
        </div>
        <!-- Navigation buttons -->
        <!-- <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div> -->
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>

    <!-- Swiper JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper('.swiper', {
            loop: true,
            // navigation: {
            //     nextEl: '.swiper-button-next',
            //     prevEl: '.swiper-button-prev',
            // },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>

    <div class="cards">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-lg-3 col-sm-6 col-xs-12">
                    <div class="card" style="width: 18rem;">
                        <div class="img_area">
                            <img src="./images/card1.webp" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">HSS Die Head</h5>
                            <p class="card-text">Precision-engineered HSS die head designed for efficient and accurate threading of pipes and rods, delivering durability and superior performance.</p>
                            <a href="#" class="btn btn-primary">Add cart</a>
                        </div>
                    </div>

                </div>
                <div class="col-md-3 col-lg-3 col-sm-6 col-xs-12">
                    <div class="card" style="width: 18rem;">
                        <div class="img_area">
                            <img src="./images/card69.jpg" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Hydraulic Set</h5>
                            <p class="card-text">A complete hydraulic set crafted for high-pressure applications, ensuring seamless operation and maximum reliability in industrial environments.</p>
                            <a href="#" class="btn btn-primary">Add cart</a>
                        </div>
                    </div>

                </div>
                <div class="col-md-3 col-lg-3 col-sm-6 col-xs-12">
                    <div class="card" style="width: 18rem;">
                        <div class="img_area">
                            <img src="./images/card30.webp" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Machine Tool</h5>
                            <p class="card-text">Robust machine tools built to handle rigorous industrial tasks with precision, offering excellent stability and enhanced productivity.

</p>
                            <a href="#" class="btn btn-primary">Add cart</a>
                        </div>
                    </div>

                </div>
                <div class="col-md-3 col-lg-3 col-sm-6 col-xs-12">
                    <div class="card" style="width: 18rem;">
                        <div class="img_area">
                            <img src="./images/card4.webp" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Hydraulic Cap</h5>
                            <p class="card-text">Heavy-duty hydraulic caps manufactured for secure sealing and protection, preventing leaks and ensuring long-term system integrity.</p>
                            <a href="#" class="btn btn-primary">Add cart</a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
    </div>

    <div class="delivered">
        <h3>EVERY THING DELIVERED AT YOUR DOORSTEP</h3>
        <div class="cards2">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                        <div class="img_area">
                            <img src="./images/Black.png" alt="img">
                        </div>
                        <p>We provide products or services of the highest standard, ensuring exceptional performance,
                            durability, and satisfaction.</p>
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                        <div class="img_area">
                            <img src="./images/Black1.png" alt="img">
                        </div>
                        <p> We cover the cost of shipping for your order, so you don’t have to pay any additional fees
                            for delivery.</p>
                    </div>
                    <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                        <div class="img_area">
                            <img src="./images/Black2.png" alt="img">
                        </div>
                        <p>We take every precaution to ensure your order reaches you safely and in perfect condition.
                            From careful packaging to reliable shipping methods.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contactus">
        <div class="img_area">
            <img src="./images/contact2.jpg" alt="contact_img">
        </div>
        <div class="text">
            <h3>Contact Us</h3>
            <p>Get in touch with us</p>
            <button type="button" onclick="window.location.href='./auth/contactus.php'">Contact us</button>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>
    <?php include "./components/footer.php"; ?>
</body>

</html>