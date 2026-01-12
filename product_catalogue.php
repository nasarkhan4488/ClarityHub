<!DOCTYPE html>
<html lang="en">
<body>
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qurba E-commerce - Product Catalogue</title>
    <?php 
      require_once "header.php";
      require_once "includes/product_catalogue.inc.php";
    ?>
  </head>

  <main >
    <div class="row" style="padding-top: 15px;">
      <div class="col s2 center">

        <div id="rgb_hover" style="position: fixed;">
          <form id="form-filter" action="" method="GET">
            <input type="hidden" name="query" value="<?php if(isset($_GET["query"])) 
              echo($_GET["query"]); ?>">

            <div class="section" style="margin-bottom: 100px;">
              <div class="col unglow">
                <ul id="filter_dropdown" class="dropdown-content black">
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Clear</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Chinese</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Italian</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">SeaFood</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Burger</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Pizza</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Shawarma</a></li>
                  <li><a class="cyan-text page-title" onclick="select_category(this)">Bar B Q</a></li>
                </ul>
                <a class="btn dropdown-trigger cyan" data-target="filter_dropdown" style="margin-top: 5px;">
                  <?php
                    $category = -1;
                    if (isset($_GET["category"])) $category = $_GET["category"];

                    echo isset(CATEGORY_NAMES[$category]) ? CATEGORY_NAMES[$category] : "Select Category";
                    echo("<input type='hidden' name='category' value=$category>");
                  ?>
                  <i class="material-icons right">arrow_drop_down</i>
                </a>
              </div>
            </div>

            <div class="section" style="margin-bottom: 100px">
              <div class="col unglow">
                <ul id="sort_dropdown" class="dropdown-content black">
                  <li><a class="page-title" onclick="select_sort(this)">Clear</a></li>
                  <li><a class="page-title" onclick="select_sort(this)">Price low to high</a></li>
                  <li><a class="page-title" onclick="select_sort(this)">Price high to low</a></li>
                </ul>
                <a class="btn dropdown-trigger" data-target="sort_dropdown" style="margin-top: 5px;">
                  <?php
                    $sort = -1;
                    if (isset($_GET["sort"])) $sort = $_GET["sort"];
                    echo isset(SORT_NAMES[$sort]) ? SORT_NAMES[$sort] : "Select Sort Type";
                    echo("<input type='hidden' name='sort' value=$sort>");
                  ?>
                  <i class="material-icons right">arrow_drop_down</i>
                </a>
              </div>
            </div>

            <div class="section">
              <div class="col unglow">
                <ul id="choose_dropdown" class="dropdown-content black">
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Clear</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Chinese</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Italian</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">SeaFood</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Burger</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Pizza</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Shawarma</a></li>
                  <li><a class="cyan-text page-title" onclick="select_brand(this)">Bar B Q</a></li>
                </ul>
                <a class="btn dropdown-trigger cyan" data-target="choose_dropdown" style="margin-top: 5px;">
                  <?php
                    $brand = -1;
                    if (isset($_GET["brand"])) $brand = $_GET["brand"];

                    echo isset(BRAND_NAMES[$brand]) ? BRAND_NAMES[$brand] : "Select Brand";
                    echo("<input type='hidden' name='brand' value=$brand>");
                  ?>
                  <i class="material-icons right">arrow_drop_down</i>
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col s9" style="margin-bottom: 80px">
        <!-- item list start -->
        <?php
          searchItems($category, $brand, $sort);
        ?>
      </div>
    </div>
  </main>
</body>

<script>
  $(document).ready(() =>
  {
    form = document.getElementById("form-filter");
    category = document.getElementsByName("category")[0];
    brand = document.getElementsByName("brand")[0];
    sort = document.getElementsByName("sort")[0];
  });
</script>
<?php include_once "footer.php"; ?>
</html>
