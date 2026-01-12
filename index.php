<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Qurba E-commerce - Landing Page</title>
  <?php 
    require "header.php"; 
    require_once "includes/class_autoloader.php";

    // database initialization
    $dbinit = new InitDB();
    $dbinit->initDbExec();
  ?>
</head>
<body>
  <div class="slider" style="width: 60%; margin: auto;">
    <ul class="slides">
      <li>
        <img src="./static/images/caroo2.JPG"> 
        <div class="caption center-align">
          <h3></h3>
          <h5 class="bold page-title ">Style that speaks for itself</h5>
        </div>
      </li>
      <li>
        <img src="./static/images/gallery-img-3.jpg"> 
        <div class="caption center-align">
          <h3 class="bold page-title">Precious moments deserve precious jewels</h3>
          <h5 class="bold page-title"></h5>
        </div>
      </li>
      <li>
        <img src="static/images/car3.JPG">
        <div class="caption center-align">
          <h3 class="bold page-title">Glow naturally, shine effortlessly</h3>
        </div> 
      </li>
      <li>
        <img src="./static/images/1.png"> 
        <div class="caption center-align">
          <h3 class="bold page-title">Bringing Taste to Your Table!</h3>
        </div>
      </li>
      <li>
        <img src="./static/images/shoessss.JPG"> 
        <div class="caption center-align">
          <h3 class="bold page-title">Lightweight, durable, and trendy</h3>
          <h5 class="bold page-title">Step into comfort every day</h5>
        </div>
      </li>
    </ul>
  </div>
  
  <div class="container" style="margin-top: 100px">
    <div class="row">
      <div class="row" style="margin-bottom: -20px">
        <h4 class="underline white-text bold center">Categories</h4>
      </div>
      <div class="row hoverable">
        <div class="col hoverable">
          <a href="product_catalogue.php?category=0" class="hoverable">
            <div class="selectable-card hoverable" style="width: 300px; margin: 50px;">
                <img class="hoverable" src="static/images/fur.JPG"/>
              <h5 class="white-text center bold hoverable">Furnitures</h5>
            </div>
          </a>
        </div>

         <div class="col hoverable">
          <a href="product_catalogue.php?category=1" class="hoverable">
            <div class="selectable-card hoverable" style="width: 300px; margin: 50px;">
                <img class="hoverable" src="static/images/foods.JPG"/>
              <h5 class="white-text center bold hoverable">Foods</h5>
            </div>
          </a>
        </div>

        <div class="col hoverable">
          <a href="product_catalogue.php?category=2" class="hoverable">
            <div class="selectable-card hoverable" style="width: 300px; margin: 50px;">
                <img class="hoverable" src="static/images/coost.JPG"/>
              <h5 class="white-text center bold hoverable">Cosmetics</h5>
            </div>
          </a>
        </div>



        <div class="col hoverable">
          <a href="product_catalogue.php?category=3" class="hoverable">
            <div class="selectable-card hoverable" style="width: 300px; margin: 50px;">
                <img class="hoverable" src="static/images/shoes.JPG"/>
              <h5 class="white-text center bold hoverable">Shoes</h5>
            </div>
          </a>
        </div>




        <div class="col">
          <a href="product_catalogue.php?category=4">
            <div class="selectable-card" style="width: 300px; margin: 50px;">
                <img src="./static/images/gallery-img-3.JPG"/>
            
              <h5 class="white-text center bold hoverable">Jewellary</h5>
            </div>
          </a>
        </div>

        <div class="col">
          <a href="product_catalogue.php?category=5">
            <div class="selectable-card" style="width: 300px; margin: 50px;">
                <img src="./static/images/cloths.jpg"/>
              <h5 class="white-text center bold">Cloths</h5>
            </div>
          </a>
        </div>


      </div>
    </div>
  </div>


  <div class="section" style="margin-top: 250px;">
    <div class="wide-container">
      <h3 class="white-text center">BUILT BY FOOD LOVERS FOR FOOD LOVERS</h3>
      <h5 class="white-text center">
        At <b class="orange-text">Qurba Resturant</b>, we are a team of passionate chefs and food enthusiasts with a love for delicious, fresh, and flavorful dishes.
      </h5>
     
    </div>
  </div>

  <div class="grid" style="margin-top: 20px; margin-bottom: 100px">
    <div class="grid">
      <h1 class="count red-text text-darken-4 bold center">15</h1>
      <h5 class="white-text center">Years Of History</h5>
    </div>
    <div class="grid">
      <h1 class="count red-text text-darken-4 bold center">10000</h1>
      <h5 class="white-text center">Burgers Built</h5>
    </div>
    <div class="grid">
      <h1 class="count red-text text-darken-4 bold center">3</h1>
      <h5 class="white-text center">Cities covered</h5>
    </div>
    <div class="grid">
      <h1 class="count red-text text-darken-4 bold center">100</h1>
      <h5 class="white-text center">% Flavor guaranteed</h5>
    </div>
  </div>

  <h3 class="white-text center" style="margin-top: 250px; margin-bottom: 50px;" >Qurba Restaurant - Signature Dish Collection</h3>
  <div onclick="this.nextElementSibling.style.display='block'; this.style.display='none'" style="margin-bottom: 100px">
    <img src="static/images/ice_pc.png" style="cursor:pointer; display:block; margin: 0 auto; " />
  </div>
  <div style="display:none">
    <video style="display:block; margin: 0 auto;" class="responsive-video" width="1280" height="720" autoplay="autoplay" controls muted>
      <source src="static/Cinematic Restaurant Video - Sony FX3 _ Sony GM 35mm f1.4.mp4" type="video/mp4">
    </video>
  </div>




  <h2 class="white-text center" style="margin-top: 250px; margin-bottom: 50px;">What Makes Us Tasty</h2>
  <h4 class="white-text center">Compared to other Taste Makers</h4>

  <div class="grid" style="margin-bottom: 0px;">
    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/chiii.png" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">F</h5>
            <h5 class="white-text bold center" style="display: inline;">urnitures</h5>
          </div>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/shhh.PNG" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">S</h5>
            <h5 class="white-text bold center" style="display: inline;">hoes</h5>
          </div>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/3.PNG" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">H</h5>
            <h5 class="white-text bold center" style="display: inline;">igh Quality Food</h5>
          </div>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/jew.jpg" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">J</h5>
            <h5 class="white-text bold center" style="display: inline;">ewlrys</h5>
          </div>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/a95hd8h4w.png" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">C</h5>
            <h5 class="white-text bold center" style="display: inline;">hinese Food</h5>
          </div>
        </div>
      </div>
    </div>

    <div class="grid">
      <div class="rounded-card-parent">
        <div class="card rounded-card tint-glass-black" style="height: 300px; width: 250px;">
          <img src="static/images/values_images/c.png" height="200px">
          <div class="row center">
            <h5 class="orange-text bold center" style="display: inline;">C</h5>
            <h5 class="white-text bold center" style="display: inline;">chicken</h5>
          </div>
        </div>
      </div>
    </div>
  </div>




 <h3 class="white-text center"  style="margin-top: 250px; margin-bottom: 100px;">Qurba Shopping - Shop here to feel Special</h3>

   <div class="slider" style="width: 60%; margin: auto;">
    <ul class="slides">
      <li>
        <img src="./static/images/3.JPG"> 
        <div class="caption center-align">
          <h3></h3>
          <h5 class="bold page-title ">Style that speaks for itself</h5>
        </div>
      </li>
      <li>
        <img src="./static/images/4.jpg"> 
        <div class="caption center-align">
          <h3 class="bold page-title"> </h3>
          <h5 class="bold page-title"></h5>
        </div>
      </li>
      <li>
        <img src="static/images/5.JPG">
        <div class="caption center-align">
          <h3 class="bold page-title">Glow naturally, shine effortlessly</h3>
        </div> 
      </li>
      <li>
        <img src="./static/images/6.jpg"> 
        <div class="caption center-align">
          <h3 class="bold page-title">Bringing Taste to Your Table!</h3>
        </div>
      </li>
      <li>
        <img src="./static/images/7.JPG"> 
        <div class="caption center-align">
          <h3 class="bold page-title">Lightweight, durable, and trendy</h3>
          <h5 class="bold page-title">Step into comfort every day</h5>
        </div>
      </li>
    </ul>
  </div>






<h3 class="white-text center"  style="margin-top: 250px; margin-bottom: 100px;">Qurba Blogs - New Arrivals - New Fashion </h3>


<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-bottom: 20px;">
    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>

    <!-- Image (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px;">
        <img src="./static/images/8.JPG" alt="Blog Image" style="width: 100%; height: auto; border-radius: 5px;">
    </div>

    <!-- Text Content (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px; display: flex; flex-direction: column; justify-content: center;">
       
        <h4 style="margin: 0; color: whitesmoke;text-align: justify;">After a successful shopping spree, she confidently strolls through the greenery, balancing stylish bags in one hand and a phone in the other. Dressed in a chic white blouse with bold red pants, she exudes elegance and sophistication. Her sunglasses add the perfect touch of mystery, completing her effortlessly fashionable look.</h4>
    </div>

    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>
</div>



<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-bottom: 20px;">
    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>

    <!-- Image (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px;">
        <img src="./static/images/9.JPG" alt="Blog Image" style="width: 100%; height: auto; border-radius: 5px;">
    </div>

    <!-- Text Content (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px; display: flex; flex-direction: column; justify-content: center;">
       
        <h4 style="margin: 0; color: whitesmoke;text-align: justify;">After a successful shopping spree, she confidently strolls through the greenery, balancing stylish bags in one hand and a phone in the other. Dressed in a chic white blouse with bold red pants, she exudes elegance and sophistication. Her sunglasses add the perfect touch of mystery, completing her effortlessly fashionable look.</h4>
    </div>

    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>
</div>



<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-bottom: 20px;">
    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>

    <!-- Image (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px;">
        <img src="./static/images/10.JPG" alt="Blog Image" style="width: 100%; height: auto; border-radius: 5px;">
    </div>

    <!-- Text Content (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px; display: flex; flex-direction: column; justify-content: center;">
       
        <h4 style="margin: 0; color: whitesmoke;text-align: justify;">After a successful shopping spree, she confidently strolls through the greenery, balancing stylish bags in one hand and a phone in the other. Dressed in a chic white blouse with bold red pants, she exudes elegance and sophistication. Her sunglasses add the perfect touch of mystery, completing her effortlessly fashionable look.</h4>
    </div>

    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>
</div>


<div style="display: flex; flex-wrap: wrap; justify-content: center; margin-bottom: 20px;">
    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>

    <!-- Image (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px;">
        <img src="./static/images/11.JPG" alt="Blog Image" style="width: 100%; height: auto; border-radius: 5px;">
    </div>

    <!-- Text Content (s4) -->
    <div style="flex: 0 0 33.33%; max-width: 33.33%; padding: 10px; display: flex; flex-direction: column; justify-content: center;">
       
        <h4 style="margin: 0; color: whitesmoke;text-align: justify;">After a successful shopping spree, she confidently strolls through the greenery, balancing stylish bags in one hand and a phone in the other. Dressed in a chic white blouse with bold red pants, she exudes elegance and sophistication. Her sunglasses add the perfect touch of mystery, completing her effortlessly fashionable look.</h4>
    </div>

    <!-- Empty space (s2) -->
    <div style="flex: 0 0 16.66%; max-width: 16.66%;"></div>
</div>




</div>

<div style="width: 100%;">
  <img src="./static/images/13.JPG" alt="Beautiful Image" style="width: 100%; height: auto; display: block;">
</div>

























  <script src="https://apps.elfsight.com/p/platform.js" defer></script>
  <div class="elfsight-app-dcc4934e-3eb0-4e18-98af-67fd2f034df1"></div>

  <?php require "footer.php"; ?>
</body>

<script>
  $(document).ready(function(){
    // carousel autoswipe
    $('.slider').slider({full_width: true});

    // counter
    $('.count').each(function () 
    {
      $(this).prop('Counter',0).animate({
        Counter: $(this).text()
      }, {
        duration: 4000,
        easing: 'swing',
        step: function (now) { $(this).text(Math.ceil(now)); }
      });
    });
  });
</script>
</html>