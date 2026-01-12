<footer class="page-footer" style="margin-top: 120px; box-shadow: 0px 0px 2px white; background-color: rgb(17,17,17)">
  <div class="row wide-container">
    <div class="col s3">
      <h4 class="white-text bold underline">Qurba E-commerce </h4>
      <p class="grey-text text-lighten-4">Where Every Bite Tells a Story!</p>
    </div>
    <div class="col s2">
      <h5 class="white-text bold"  style=' text-decoration: underline'>Support</h5>
      <p><a class='dropdown-trigger white-text bold' href='#' data-target='dropdown1'>Flavor Care
        <i class='material-icons' style=' text-decoration: none !important; display: inline-flex; vertical-align: top;'>arrow_drop_down</i>
      </a></p>
      <ul id='dropdown1' class='dropdown-content white'>
        <li><a href='aboutUs.php' class='black-text bold'>About Us</a></li>
        <li class='divider' tabindex='-1'></li>
        <li><a href='warranty_page.php' class='black-text bold'>Warranty</a></li>
        <li class='divider' tabindex='-1'></li>
        <li><a href='contactUs.php' class='black-text bold'>Contact Us</a></li>
      </ul>
    </div>
    <div class="col s2">
      <h5 class="white-text bold">Find Us</h5>
      <p class="bold">
        Monday to Sunday : <br> 11.00am to 8.00pm
      </p>
      <p class="bold">
        Unites State of , <br>
        Peshawar <br> Red fort 
      </p>
    </div>
    <div class="col s2">
      <h5 class="white-text bold">Social</h5>
      <a class="waves-effect waves-light blue lighten-1 btn" style="margin: 2px;">
        <i class="fa fa-facebook fa-fw"></i> Facebook
      </a>
      <a class="waves-effect waves-light pink lighten-1 btn" style="margin: 2px;">
        <i class="fa fa-instagram fa-fw"></i> Instagram
      </a>
    </div>
    <div class="col s3">
      <h5 class="white-text bold ">Our Partners</h5>
    <div style="display: flex; gap: 5px; flex-wrap: wrap; margin-top:5px">
    <a href="https://www.adidas.com" class="waves-effect waves-light black btn" style="margin: 2px; width: 48%;">
      <i class="fa fa-shopping-bag fa-fw"></i> Adidas
    </a>
    <a href="https://www.nike.com" class="waves-effect waves-light blue btn" style="margin: 2px; width: 48%;">
      <i class="fa fa-shopping-bag fa-fw"></i> Nike
    </a>
    <a href="https://www.puma.com" class="waves-effect waves-light red btn" style="margin: 2px; width: 48%;">
      <i class="fa fa-shopping-bag fa-fw"></i> Puma
    </a>
    <a href="https://www.reebok.com" class="waves-effect waves-light green btn" style="margin: 2px; width: 48%;">
      <i class="fa fa-shopping-bag fa-fw"></i> Reebok
    </a>
  </div>
</div>

    </div>
  </div>
  <div class="footer-copyright" style="padding-bottom: 20px;">
    <div class="wide-container underline">© 2021 Qurba Restaurant All rights reserved.</div>
  </div>

  <script>
    $(document).ready(function() {
      $('.dropdown-trigger').dropdown({
        coverTrigger: false
      });

      $('#pagination').pageMe({
        pagerSelector:'#myPager',
        activeColor: 'blue',
        prevText:'Previous',
        nextText:'Next',
        showPrevNext:true,
        hidePageNumbers:false,
        perPage:5
      });
      
    })
  </script>

</footer>