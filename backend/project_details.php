<?php
 ob_start();
 session_start() ;
?>
<?php
include('include_file.php');

if(!empty($_GET["title"])){
  $title = trim(strip_tags($_GET["title"])) ;
}elseif (!empty($_POST["title"])) {
  $title = trim(strip_tags($_POST["title"])) ;
}else{
  $title = "" ; 
}
    
    if(!empty($_GET["catnm"])){
        $catnm = trim(strip_tags($_GET["catnm"])) ;
        }elseif (!empty($_POST["catnm"])) {
        $catnm = trim(strip_tags($_POST["catnm"])) ;
        }else{
        $catnm = "" ; 
        }
        
        
        
        prod_details() ;
        
        if( empty($ostatus) || ($ostatus == "2")){
        //----------------------------- redirecr nestin pages to home
        //header("HTTP/1.0 404 Not Found");
        global $photo_path ;
        header("Location: ".$photo_path."/404 "); 
        exit;
        //----------------------------- redirecr nestin pages to home
        }

if($ocproduct_type == 1){
	$product_type = "Upcoming" ;
}elseif($ocproduct_type == 2){
	$product_type = "Ongoing" ;
}elseif($ocproduct_type == 3){
	$product_type = "Completed" ;
}else{
   $product_type = "" ; 
}

$pidx = $opid ;

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?php global $photo_path ; echo $photo_path;  ?>/" />
    <title><?php if(!empty($ocmeta_title)){ echo $ocmeta_title ; }else{ echo $odisplay_name ; } ?></title>
    <meta name="description" content="<?php echo $ocmeta_content; ?>" />
    <meta name="keywords" content="<?php echo $ocmeta_keyword; ?>" />
    <?php include('style.php') ?>
    
    <?php include('google_analytics_code.php') ?>
    <?php include('google_captcha.php') ?> 
  </head>
  <body>
    <?php include('body_opening_code.php') ?>
    <header class="site-header">
        <?php //include('header_top.php') ?>
        <?php include('header_nav.php') ?>   
    </header>

    <?php
                                $pidx = $opid ; 
                                $image_type = "" ;
                                $limit = "10" ;
		
                                $image_count = get_product_zoom_imgs_count($pidx , $image_type,$limit) ;

                                ?>
     <main class="about-page project-detail-page">
      <section id="projectBannerSlider" class="carousel slide page-hero project-detail-hero project-banner-slider" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#projectBannerSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Project banner slide 1"></button>
          <button type="button" data-bs-target="#projectBannerSlider" data-bs-slide-to="1" aria-label="Project banner slide 2"></button>
          <button type="button" data-bs-target="#projectBannerSlider" data-bs-slide-to="2" aria-label="Project banner slide 3"></button>
        </div>
        <div class="carousel-inner">
          <?php if($image_count > 0){ ?>
          <?php
            $product_zoom_img_template = "<div class=\"carousel-item active\">
            <div class=\"project-banner-slide\" style=\"background-image: url('[DETAILS_IMG_PATH]');\">
              <div class=\"page-hero-overlay\"></div>
              <div class=\"container\">
                <div class=\"page-hero-content wow animate__animated animate__fadeInUp\">
                  <nav aria-label=\"Breadcrumb\" class=\"page-breadcrumb\"><a href=\"".$photo_path."\">Home</a><span>/</span><a href=\"list/".$catnm."\">Projects</a><span>/</span><span>".$odisplay_name."</span></nav>
                  <span class=\"section-kicker\">".$product_type." Project</span>
                  <h1>".$odisplay_name."</h1>
                  <p>".""."</p>
                  <div class=\"project-hero-actions\">
                    <a href=\"Javascript:void();\" class=\"btn btn-gold\"><i class=\"bi bi-chat-dots\"></i> Enquire Now</a>
                    <a href=\"tel:+919876543210\" class=\"btn btn-outline-light\"><i class=\"bi bi-telephone\"></i> Call Sales Team</a>
                  </div>
                </div>
              </div>
            </div>
          </div>" ;
          get_product_zoom_imgs_show($pidx , $image_type,$limit) ;
          ?>
          <?php }else{ ?>
          
          <div class="carousel-item active">
            <div class="project-banner-slide" style="background-image: url('img/img1.jpg');">
              <div class="page-hero-overlay"></div>
              <div class="container">
                <div class="page-hero-content wow animate__animated animate__fadeInUp">
                  <nav aria-label="Breadcrumb" class="page-breadcrumb"><a href="index.html">Home</a><span>/</span><a href="projects.html">Projects</a><span>/</span><span>Citihaus Harmony</span></nav>
                    <span class="section-kicker"><?php echo $product_type ; ?> Project</span>
                    <h1><?php echo $odisplay_name ; ?></h1>
                    <p><?php //echo $oproduct_code ; ?></p>
                  <div class="project-hero-actions">
                    <a href="Javascript:void();" class="btn btn-gold"><i class="bi bi-chat-dots"></i> Enquire Now</a>
                    <a href="tel:+919876543210" class="btn btn-outline-light"><i class="bi bi-telephone"></i> Call Sales Team</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
          <!-- <div class="carousel-item">
            <div class="project-banner-slide" style="background-image: url('img/project-.png');">
              <div class="page-hero-overlay"></div>
              <div class="container">
                <div class="page-hero-content">
                  <nav aria-label="Breadcrumb" class="page-breadcrumb"><a href="index.html">Home</a><span>/</span><a href="projects.html">Projects</a><span>/</span><span>Citihaus Harmony</span></nav>
                  <span class="section-kicker">Residential Project</span>
                  <h1>Planned For Practical Living</h1>
                  <p>Bright homes, efficient layouts, and smooth everyday access across Joka, Behala, Pailan, and Thakurpukur.</p>
                  <div class="project-hero-actions">
                    <a href="contact-us.html#enquiry" class="btn btn-gold"><i class="bi bi-calendar-check"></i> Book Site Visit</a>
                    <a href="#projectPlanTabs" class="btn btn-outline-light"><i class="bi bi-layout-text-window"></i> View Plans</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="project-banner-slide" style="background-image: url('img/banner6.jpg');">
              <div class="page-hero-overlay"></div>
              <div class="container">
                <div class="page-hero-content">
                  <nav aria-label="Breadcrumb" class="page-breadcrumb"><a href="index.html">Home</a><span>/</span><a href="projects.html">Projects</a><span>/</span><span>Citihaus Harmony</span></nav>
                  <span class="section-kicker">South Kolkata Address</span>
                  <h1>Connected Comfort Near Joka</h1>
                  <p>A developing residential corridor with essential conveniences, guided buying support, and long-term value.</p>
                  <div class="project-hero-actions">
                    <a href="contact-us.html#enquiry" class="btn btn-gold"><i class="bi bi-chat-dots"></i> Request Details</a>
                    <a href="#project-location" class="btn btn-outline-light"><i class="bi bi-geo-alt"></i> Explore Location</a>
                  </div>
                </div>
              </div>
            </div>
          </div> -->

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#projectBannerSlider" data-bs-slide="prev" aria-label="Previous banner slide">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#projectBannerSlider" data-bs-slide="next" aria-label="Next banner slide">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </section>

      <section class="project-summary-strip">
        <div class="container">
          <div class="project-summary-grid wow animate__animated animate__fadeInUp">
            <div><span>Status</span><strong><?php echo $product_type ; ?></strong></div>
            <div><span>Location</span><strong><?php echo $osynopsis ; ?></strong></div>
            <div><span>Configuration</span><strong><?php echo $oquestion ; ?></strong></div>
            <div><span>Project Type</span><strong><?php echo $oanswer ; ?></strong></div>
          </div>
        </div>
      </section>

      <?php
global $photo_path ;
$ocpcar_img_path_home_full_path = $photo_path."/".trim($ocpcar_img_path_home,"/") ;
 //------------- overview
$product_attribute_template_overview = "<section id=\"[PRODUCT_ATTIBUTRE_TITLE]-section\" class=\"section-padding project-[PRODUCT_ATTIBUTRE_TITLE]-section scrollsections\">
<div class=\"container\"><div class=\"row align-items-center g-5\">
[PRODUCT_ATTIBUTRE_CONTENT]</div></section>" ;
//  $product_attribute_template_overview = "<div id=\"[PRODUCT_ATTIBUTRE_TITLE]-section\" class=\"row new-inside-con\">
//  <div class=\"container main-container d-flex justify-content-center align-items-center flex-wrap\">
//      <div class=\"col-4\">
//          <h3>About</h3>	
//          <img src=\"$ocpcar_img_path_home_full_path\" alt=\"$title\" title=\"$title\"/>
//      </div>
//      <div class=\"col-8\">[PRODUCT_ATTIBUTRE_CONTENT]</div> 
//  </div>
// </div>" ;
//<h4 class=\"pagesubheading\">[PRODUCT_ATTIBUTRE_DISPLAY_NAME]</h4>
//------------- overview

//------------- amenities
$product_attribute_template_amenities = "<section id=\"[PRODUCT_ATTIBUTRE_TITLE]-section\" class=\"section-padding project-[PRODUCT_ATTIBUTRE_TITLE]-section scrollsections\">
<div class=\"container\">
[PRODUCT_ATTIBUTRE_CONTENT]
</div>
</section>" ; 
//------------- amenities 

//------------- specifications
$product_attribute_template_specifications = "<section id=\"[PRODUCT_ATTIBUTRE_TITLE]-section\" class=\"section-padding project-spec-section project-[PRODUCT_ATTIBUTRE_TITLE]-section scrollsections\">
<div class=\"container\"><div class=\"row g-4\">
[PRODUCT_ATTIBUTRE_CONTENT]
</div>
</div></section>" ; 
//------------- specifications

//------------- location
$product_attribute_template_location_map = "<section id=\"[PRODUCT_ATTIBUTRE_TITLE]-section\" class=\"section-padding project-[PRODUCT_ATTIBUTRE_TITLE]-section scrollsections\">
<div class=\"container\"><div class=\"row align-items-center g-5\">
[PRODUCT_ATTIBUTRE_CONTENT]
</div>
</div></section>" ; 
//------------- location


//----------------------------------- floor-plans
$floor_plans_content = get_product_attribute_content_carusal($pidx , $language_id ,'floor-plans') ;
$master_plans_content = get_product_attribute_content_carusal($pidx , $language_id ,'master-plans') ;
$product_attribute_template_plans = "";

// Only create section if there is something to display
if (!empty($floor_plans_content) || !empty($master_plans_content)) {
//-----------------------------------------------------------------------------
$product_attribute_template_plans = "<section class=\"section-padding floorplan-section\">
        <div class=\"container\">
          <div class=\"section-heading text-center wow animate__animated animate__fadeInUp\">
            <span class=\"section-kicker\">Project Plans</span>
            <h2>Plans</h2>
          </div>
          <div class=\"plans-tabs wow animate__animated animate__fadeInUp\">
            <ul class=\"nav nav-tabs justify-content-center\" id=\"projectPlanTabs\" role=\"tablist\">" ;
             if(strlen($master_plans_content) > 0){
              //$master_active = empty($floor_plans_content);
              $master_active = 'active';
              $master_selected = 'true';

              $product_attribute_template_plans .= "<li class=\"nav-item\" role=\"presentation\">
                <button class=\"nav-link ".$master_active."\" id=\"master-plan-tab\" data-bs-toggle=\"tab\" data-bs-target=\"#master-plan\" type=\"button\" role=\"tab\" aria-controls=\"master-plan\" aria-selected=\"".$master_selected."\">Master Plans</button>
              </li>" ;
            }
            if(strlen($floor_plans_content) > 0){
               $floor_active = empty($master_plans_content);

              $product_attribute_template_plans .= "<li class=\"nav-item\" role=\"presentation\">
                <button class=\"nav-link ".($floor_active ? "active" : "")."\" id=\"floor-plans-tab\" data-bs-toggle=\"tab\" data-bs-target=\"#floor-plans\" type=\"button\" role=\"tab\" aria-controls=\"floor-plans\" aria-selected=\"".($floor_active ? "true" : "false")."\">Floor Plans</button>
              </li>" ;
            }
            $product_attribute_template_plans .= "</ul>
            <div class=\"tab-content plans-tab-content\" id=\"projectPlanTabsContent\">" ;


            if(strlen($master_plans_content) > 0){
            $master_show = 'show active';
           // $master_show = empty($floor_plans_content) ? 'show active' : '' ;

              $product_attribute_template_plans .= "<div class=\"tab-pane fade ".$master_show."\" id=\"master-plan\" role=\"tabpanel\" aria-labelledby=\"master-plan-tab\" tabindex=\"0\">
                <div class=\"plan-image-panel\">
                  <div id=\"masterPlanSlider\" class=\"carousel slide plan-slider\" data-bs-ride=\"carousel\">
                    <div class=\"carousel-indicators\">
                      <button type=\"button\" data-bs-target=\"#masterPlanSlider\" data-bs-slide-to=\"0\" class=\"active\" aria-current=\"true\" aria-label=\"Master plan slide 1\"></button>
                      <button type=\"button\" data-bs-target=\"#masterPlanSlider\" data-bs-slide-to=\"1\" aria-label=\"Master plan slide 2\"></button>
                    </div>
                    <div class=\"carousel-inner\">
                      ".$master_plans_content."
                    </div>
                    <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#masterPlanSlider\" data-bs-slide=\"prev\" aria-label=\"Previous master plan\">
                      <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                    </button>
                    <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#masterPlanSlider\" data-bs-slide=\"next\" aria-label=\"Next master plan\">
                      <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                    </button>
                  </div>
                </div>
              </div>" ;
              
            }

            if(strlen($floor_plans_content) > 0){
              $floor_show  = empty($master_plans_content) ? 'show active' : '' ;

                $product_attribute_template_plans .= "<div class=\"tab-pane fade ".$floor_show."\" id=\"floor-plans\" role=\"tabpanel\" aria-labelledby=\"floor-plans-tab\" tabindex=\"0\">
                <div class=\"plan-image-panel\">
                  <div id=\"floorPlanSlider\" class=\"carousel slide plan-slider\" data-bs-ride=\"carousel\">
                    <div class=\"carousel-indicators\">
                      <button type=\"button\" data-bs-target=\"#floorPlanSlider\" data-bs-slide-to=\"0\" class=\"active\" aria-current=\"true\" aria-label=\"Floor plan slide 1\"></button>
                      <button type=\"button\" data-bs-target=\"#floorPlanSlider\" data-bs-slide-to=\"1\" aria-label=\"Floor plan slide 2\"></button>
                    </div>
                    <div class=\"carousel-inner\">
                      ".$floor_plans_content."
                    </div>
                    <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#floorPlanSlider\" data-bs-slide=\"prev\" aria-label=\"Previous floor plan\">
                      <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                    </button>
                    <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#floorPlanSlider\" data-bs-slide=\"next\" aria-label=\"Next floor plan\">
                      <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                    </button>
                  </div>
                </div>
              </div>" ;
            }


            $product_attribute_template_plans .= "</div>" ;
            $product_attribute_template_plans .= "</div>
            </div>
          </section>" ;
        //---------------------------------------------------------------
       }else{
        $product_attribute_template_plans = "" ;
       }
//----------------------------------- plans

//--------------------------------- gallery
$gallery_exterior_content = get_product_attribute_content_carusal($pidx , $language_id ,'gallery-exterior') ;
$gallery_interior_content = get_product_attribute_content_carusal($pidx , $language_id ,'gallery-interior') ;
$product_attribute_template_gallery_all = "";

// Only create section if there is something to display
if (!empty($gallery_exterior_content) || !empty($gallery_interior_content)) {
//-----------------------------------------------------------------------------
$product_attribute_template_gallery_all = "<section class=\"section-padding project-gallery-preview\">
        <div class=\"container\">
          <div class=\"section-heading text-center wow animate__animated animate__fadeInUp\">
            <span class=\"section-kicker\">Gallery</span>
            <h2>Exterior and interior views</h2>
          </div>
          <div class=\"project-gallery-tabs wow animate__animated animate__fadeInUp\">
            <ul class=\"nav nav-pills justify-content-center\" id=\"projectGalleryTabs\" role=\"tablist\">" ;
             if(strlen($gallery_exterior_content) > 0){
              //$master_active = empty($floor_plans_content);
              $exterior_active = 'active';
              $exterior_selected = 'true';

              $product_attribute_template_gallery_all .= "<li class=\"nav-item\" role=\"presentation\">
                <button class=\"nav-link ".$exterior_active."\" id=\"exterior-tab\" data-bs-toggle=\"pill\" data-bs-target=\"#exterior-gallery\" type=\"button\" role=\"tab\" aria-controls=\"exterior-gallery\" aria-selected=\"".$exterior_selected."\">Exterior</button>
              </li>" ;
            }
            if(strlen($gallery_interior_content) > 0){
               $interior_active = empty($gallery_exterior_content);

              $product_attribute_template_gallery_all .= "<li class=\"nav-item\" role=\"presentation\">
                <button class=\"nav-link ".($interior_active ? "active" : "")."\" id=\"interior-tab\" data-bs-toggle=\"pill\" data-bs-target=\"#interior-gallery\" type=\"button\" role=\"tab\" aria-controls=\"interior-gallery\" aria-selected=\"".($interior_active ? "true" : "false")."\">Interior</button>
              </li>" ;
            }
            $product_attribute_template_gallery_all .= "</ul>
            <div class=\"tab-content\" id=\"projectGalleryTabsContent\">" ;

            if(strlen($gallery_exterior_content) > 0){
            $exterior_show = 'show active';
           // $master_show = empty($floor_plans_content) ? 'show active' : '' ;

              $product_attribute_template_gallery_all .= "<div class=\"tab-pane fade ".$exterior_show."\" id=\"exterior-gallery\" role=\"tabpanel\" aria-labelledby=\"exterior-tab\" tabindex=\"0\">
                <div id=\"exteriorGallerySlider\" class=\"carousel slide detail-gallery-slider\" data-bs-ride=\"carousel\">
                  <div class=\"carousel-indicators\">
                    <button type=\"button\" data-bs-target=\"#exteriorGallerySlider\" data-bs-slide-to=\"0\" class=\"active\" aria-current=\"true\" aria-label=\"Exterior slide 1\"></button>
                    <button type=\"button\" data-bs-target=\"#exteriorGallerySlider\" data-bs-slide-to=\"1\" aria-label=\"Exterior slide 2\"></button>
                  </div>
                  <div class=\"carousel-inner\">".$gallery_exterior_content."             
                  
                 </div>
                  <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#exteriorGallerySlider\" data-bs-slide=\"prev\" aria-label=\"Previous exterior image\">
                    <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                  </button>
                  <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#exteriorGallerySlider\" data-bs-slide=\"next\" aria-label=\"Next exterior image\">
                    <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                  </button>
                </div>
              </div>" ;
              
            }

            if(strlen($gallery_interior_content) > 0){
              $interior_show  = empty($gallery_exterior_content) ? 'show active' : '' ;

                $product_attribute_template_gallery_all .= "
              <div class=\"tab-pane fade ".$interior_show."\" id=\"interior-gallery\" role=\"tabpanel\" aria-labelledby=\"interior-tab\" tabindex=\"0\">
                <div id=\"interiorGallerySlider\" class=\"carousel slide detail-gallery-slider\" data-bs-ride=\"carousel\">
                  <div class=\"carousel-indicators\">
                    <button type=\"button\" data-bs-target=\"#interiorGallerySlider\" data-bs-slide-to=\"0\" class=\"active\" aria-current=\"true\" aria-label=\"Interior slide 1\"></button>
                    <button type=\"button\" data-bs-target=\"#interiorGallerySlider\" data-bs-slide-to=\"1\" aria-label=\"Interior slide 2\"></button>
                  </div>
                  <div class=\"carousel-inner\">
                    ".$gallery_interior_content."
                  </div>
                  <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#interiorGallerySlider\" data-bs-slide=\"prev\" aria-label=\"Previous interior image\">
                    <span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span>
                  </button>
                  <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#interiorGallerySlider\" data-bs-slide=\"next\" aria-label=\"Next interior image\">
                    <span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span>
                  </button>
                </div>
              </div>" ;
            }


            $product_attribute_template_gallery_all .= "</div>" ;
            $product_attribute_template_gallery_all .= "</div>
            </div>
          </section>" ;
            
      //---------------------------------------------------------------
       }else{
        $product_attribute_template_gallery_all = "" ;
       }
//----------------------------------- plans

$pidx = $opid ; $language_id = 1 ;
get_product_attribute_content($pidx , $language_id) ;
?>

      <!-- <section class="section-padding project-overview-section">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 wow animate__animated animate__fadeInLeft">
              <div class="image-frame">
                <img src="img/project-.png" alt="Citihaus Harmony residential project">
              </div>
            </div>
            <div class="col-lg-6 wow animate__animated animate__fadeInRight">
              <span class="section-kicker">Project Overview</span>
              <h2>A balanced home address in a fast-growing corridor</h2>
              <p>Citihaus Harmony brings together efficient home planning, approachable connectivity, and the comfort of a developing residential neighborhood. The project is designed for families who want a practical South Kolkata address with everyday essentials within easy reach.</p>
              <p>From first site visit to final documentation, Citihaus Realty keeps the process transparent, guided, and simple for buyers and investors.</p>
              <ul class="about-highlights">
                <li><i class="bi bi-check-circle-fill"></i> Residential planning focused on natural light and usable space</li>
                <li><i class="bi bi-check-circle-fill"></i> Convenient access to Joka, Behala, Pailan, and Thakurpukur</li>
                <li><i class="bi bi-check-circle-fill"></i> Guided support for visit, booking, documentation, and handover</li>
              </ul>
            </div>
          </div>
        </div>
      </section> -->

      <!-- <section class="section-padding project-amenity-section">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Amenities</span>
            <h2>Comforts built for everyday living</h2>
          </div>
          <div class="row g-4">
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp"><article class="detail-feature-card"><i class="bi bi-building-check"></i><h3>Smart Layouts</h3><p>Efficient plans that prioritize usable room sizes and simple movement.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".1s"><article class="detail-feature-card"><i class="bi bi-shield-check"></i><h3>Secure Living</h3><p>Planned entry, common-area lighting, and resident-focused circulation.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".2s"><article class="detail-feature-card"><i class="bi bi-tree"></i><h3>Open Edges</h3><p>Balanced open areas for light, ventilation, and neighborhood ease.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".3s"><article class="detail-feature-card"><i class="bi bi-geo-alt"></i><h3>Connected Address</h3><p>Close to South Kolkata growth pockets, transit routes, and essentials.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp"><article class="detail-feature-card"><i class="bi bi-car-front"></i><h3>Parking Zone</h3><p>Organized vehicle movement and practical parking support for residents.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".1s"><article class="detail-feature-card"><i class="bi bi-lightbulb"></i><h3>Common Lighting</h3><p>Well-lit common spaces planned for safer daily access after dark.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".2s"><article class="detail-feature-card"><i class="bi bi-water"></i><h3>Water Supply</h3><p>Reliable water planning for practical everyday residential use.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".3s"><article class="detail-feature-card"><i class="bi bi-person-walking"></i><h3>Walkable Spaces</h3><p>Usable internal pathways for simple movement through the project.</p></article></div>
          </div>
        </div>
      </section> -->

      <!-- <section class="section-padding project-spec-section">
        <div class="container">
          <div class="row g-4">
            <div class="col-12 text-center wow animate__animated animate__fadeInUp">
              <span class="section-kicker">Specifications</span>
              <h2>Clear details for confident decisions</h2>
              <p>Review the core construction notes and home finishes before you plan a visit or request current pricing.</p>
              <a href="contact-us.html#enquiry" class="btn btn-gold">Request Price Details</a>
            </div>
            <div class="col-12 wow animate__animated animate__fadeInUp">
              <div class="project-spec-list">
                <div><i class="bi bi-building"></i><span>Structure</span><strong>RCC framed structure</strong></div>
                <div><i class="bi bi-grid-3x3"></i><span>Flooring</span><strong>Vitrified tile finish</strong></div>
                <div><i class="bi bi-cup-hot"></i><span>Kitchen</span><strong>Granite platform with sink point</strong></div>
                <div><i class="bi bi-droplet"></i><span>Bathroom</span><strong>Branded sanitary fittings</strong></div>
                <div><i class="bi bi-window"></i><span>Windows</span><strong>Powder-coated aluminium windows</strong></div>
                <div><i class="bi bi-lightning-charge"></i><span>Electrical</span><strong>Concealed wiring with modular switches</strong></div>
              </div>
            </div>
          </div>
        </div>
      </section> -->

      <!-- <section class="section-padding floorplan-section">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Project Plans</span>
            <h2>Plans</h2>
          </div>
          <div class="plans-tabs wow animate__animated animate__fadeInUp">
            <ul class="nav nav-tabs justify-content-center" id="projectPlanTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="master-plan-tab" data-bs-toggle="tab" data-bs-target="#master-plan" type="button" role="tab" aria-controls="master-plan" aria-selected="true">Master Plan</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="floor-plans-tab" data-bs-toggle="tab" data-bs-target="#floor-plans" type="button" role="tab" aria-controls="floor-plans" aria-selected="false">Floor Plans</button>
              </li>
            </ul>
            <div class="tab-content plans-tab-content" id="projectPlanTabsContent">
              <div class="tab-pane fade show active" id="master-plan" role="tabpanel" aria-labelledby="master-plan-tab" tabindex="0">
                <div class="plan-image-panel">
                  <div id="masterPlanSlider" class="carousel slide plan-slider" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#masterPlanSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Master plan slide 1"></button>
                      <button type="button" data-bs-target="#masterPlanSlider" data-bs-slide-to="1" aria-label="Master plan slide 2"></button>
                    </div>
                    <div class="carousel-inner">
                      <div class="carousel-item active">
                        <a href="img/plan-1.jpg" data-fancybox="master-plan" data-caption="Citihaus Harmony master plan"><img src="img/plan-1.jpg" alt="Citihaus Harmony master plan"></a>
                      </div>
                      <div class="carousel-item">
                        <a href="img/plan-2.jpg" data-fancybox="master-plan" data-caption="Citihaus Harmony site planning reference"><img src="img/plan-2.jpg" alt="Citihaus Harmony site planning reference"></a>
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#masterPlanSlider" data-bs-slide="prev" aria-label="Previous master plan">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#masterPlanSlider" data-bs-slide="next" aria-label="Next master plan">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="floor-plans" role="tabpanel" aria-labelledby="floor-plans-tab" tabindex="0">
                <div class="plan-image-panel">
                  <div id="floorPlanSlider" class="carousel slide plan-slider" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#floorPlanSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Floor plan slide 1"></button>
                      <button type="button" data-bs-target="#floorPlanSlider" data-bs-slide-to="1" aria-label="Floor plan slide 2"></button>
                    </div>
                    <div class="carousel-inner">
                      <div class="carousel-item active">
                        <a href="img/plan-2.jpg" data-fancybox="floor-plans" data-caption="Citihaus Harmony floor plan"><img src="img/plan-2.jpg" alt="Citihaus Harmony floor plan"></a>
                      </div>
                      <div class="carousel-item">
                        <a href="img/plan-1.jpg" data-fancybox="floor-plans" data-caption="Citihaus Harmony floor planning reference"><img src="img/plan-1.jpg" alt="Citihaus Harmony floor planning reference"></a>
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#floorPlanSlider" data-bs-slide="prev" aria-label="Previous floor plan">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#floorPlanSlider" data-bs-slide="next" aria-label="Next floor plan">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section> -->

      <!-- <section class="section-padding project-gallery-preview">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Gallery</span>
            <h2>Exterior and interior views</h2>
          </div>
          <div class="project-gallery-tabs wow animate__animated animate__fadeInUp">
            <ul class="nav nav-pills justify-content-center" id="projectGalleryTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="exterior-tab" data-bs-toggle="pill" data-bs-target="#exterior-gallery" type="button" role="tab" aria-controls="exterior-gallery" aria-selected="true">Exterior</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="interior-tab" data-bs-toggle="pill" data-bs-target="#interior-gallery" type="button" role="tab" aria-controls="interior-gallery" aria-selected="false">Interior</button>
              </li>
            </ul>
            <div class="tab-content" id="projectGalleryTabsContent">
              <div class="tab-pane fade show active" id="exterior-gallery" role="tabpanel" aria-labelledby="exterior-tab" tabindex="0">
                <div id="exteriorGallerySlider" class="carousel slide detail-gallery-slider" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                    <button type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Exterior slide 1"></button>
                    <button type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide-to="1" aria-label="Exterior slide 2"></button>
                  </div>
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <div class="detail-gallery-slide">
                        <a href="img/project-.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior view"><img src="img/project-.png" alt="Citihaus Harmony exterior view"></a>
                        <a href="img/project-2.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior reference"><img src="img/project-2.png" alt="Citihaus Harmony exterior reference"></a>
                        <a href="img/project-3.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony completed exterior reference"><img src="img/project-3.png" alt="Citihaus Harmony completed exterior reference"></a>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="detail-gallery-slide">
                        <a href="img/project-4.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior angle"><img src="img/project-4.png" alt="Citihaus Harmony exterior angle"></a>
                        <a href="img/img1.jpg" data-fancybox="project-exterior" data-caption="Citihaus Harmony site view"><img src="img/img1.jpg" alt="Citihaus Harmony site view"></a>
                        <a href="img/img3.jpg" data-fancybox="project-exterior" data-caption="Citihaus Harmony project approach"><img src="img/img3.jpg" alt="Citihaus Harmony project approach"></a>
                      </div>
                    </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide="prev" aria-label="Previous exterior image">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide="next" aria-label="Next exterior image">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  </button>
                </div>
              </div>
              <div class="tab-pane fade" id="interior-gallery" role="tabpanel" aria-labelledby="interior-tab" tabindex="0">
                <div id="interiorGallerySlider" class="carousel slide detail-gallery-slider" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                    <button type="button" data-bs-target="#interiorGallerySlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Interior slide 1"></button>
                    <button type="button" data-bs-target="#interiorGallerySlider" data-bs-slide-to="1" aria-label="Interior slide 2"></button>
                  </div>
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <div class="detail-gallery-slide">
                        <a href="img/banner6.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony living reference"><img src="img/banner6.jpg" alt="Citihaus Harmony interior living reference"></a>
                        <a href="img/about.png" data-fancybox="project-interior" data-caption="Citihaus Harmony planning reference"><img src="img/about.png" alt="Citihaus Harmony interior planning reference"></a>
                        <a href="img/project-4.png" data-fancybox="project-interior" data-caption="Citihaus Harmony finish reference"><img src="img/project-4.png" alt="Citihaus Harmony interior finish reference"></a>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="detail-gallery-slide">
                        <a href="img/banner1.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony interior reference"><img src="img/banner1.jpg" alt="Citihaus Harmony interior reference"></a>
                        <a href="img/banner2.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony room reference"><img src="img/banner2.jpg" alt="Citihaus Harmony room reference"></a>
                        <a href="img/banner5.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony space reference"><img src="img/banner5.jpg" alt="Citihaus Harmony space reference"></a>
                      </div>
                    </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#interiorGallerySlider" data-bs-slide="prev" aria-label="Previous interior image">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#interiorGallerySlider" data-bs-slide="next" aria-label="Next interior image">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  </button>
                </div>
              </div>

            </div>
          </div>
        </div>
      </section> -->

      <!-- <section class="section-padding project-location-section" id="project-location">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-5 wow animate__animated animate__fadeInLeft">
              <span class="section-kicker">Location</span>
              <h2>Joka, South Kolkata</h2>
              <p>The project sits in one of South Kolkata's expanding residential belts, with access to nearby education, healthcare, shopping, and commuting routes.</p>
              <ul class="project-location-list">
                <li><i class="bi bi-check2"></i> Near Joka and Thakurpukur growth corridor</li>
                <li><i class="bi bi-check2"></i> Connected to Behala and Pailan neighborhoods</li>
                <li><i class="bi bi-check2"></i> Suitable for end-use and long-term holding</li>
              </ul>
            </div>
            <div class="col-lg-7 wow animate__animated animate__fadeInRight">
              <div class="map-wrap">
                <iframe title="Citihaus Harmony location map" src="https://www.google.com/maps?q=Joka%20Kolkata%20West%20Bengal&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
      </section> -->

      <section class="about-cta project-detail-cta">
        <div class="container">
          <div class="about-cta-box wow animate__animated animate__fadeInUp">
            <div class="row align-items-center g-4">
              <div class="col-lg-8">
                <span class="section-kicker">Book A Site Visit</span>
                <h2>See <?php echo $odisplay_name ; ?> with a guided visit</h2>
                <p>Share your preferred time and our team will help with project details, visit planning, pricing, and documentation guidance.</p>
              </div>
              <div class="col-lg-4 text-lg-end">
                <a href="contact-us.html#enquiry" class="btn btn-gold me-2">Enquire Now</a>
                <a href="projects.html" class="btn btn-outline-light">Back To Projects</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
    <!-- <main class="about-page project-detail-page">
      <section class="page-hero project-detail-hero" style="background-image: url('img/img1.jpg');">
        <div class="page-hero-overlay"></div>
        <div class="container">
          <div class="page-hero-content wow animate__animated animate__fadeInUp">
            <nav aria-label="Breadcrumb" class="page-breadcrumb"><a href="index.html">Home</a><span>/</span><a href="projects.html">Projects</a><span>/</span><span>Citihaus Harmony</span></nav>
            <span class="section-kicker"><?php echo $product_type ; ?> Project</span>
            <h1><?php echo $odisplay_name ; ?></h1>
            <p><?php echo $oproduct_code ; ?></p>
            <div class="project-hero-actions">
              <a href="contact-us.html#enquiry" class="btn btn-gold"><i class="bi bi-chat-dots"></i> Enquire Now</a>
              <a href="tel:+919876543210" class="btn btn-outline-light"><i class="bi bi-telephone"></i> Call Sales Team</a>
            </div>
          </div>
        </div>
      </section>

      <section class="project-summary-strip">
        <div class="container">
          <div class="project-summary-grid wow animate__animated animate__fadeInUp">
            <div><span>Status</span><strong><?php echo $product_type ; ?></strong></div>
            <div><span>Location</span><strong><?php echo $osynopsis ; ?></strong></div>
            <div><span>Configuration</span><strong>2 &amp; 3 BHK Homes</strong></div>
            <div><span>Project Type</span><strong>Residential</strong></div>
          </div>
        </div>
      </section>

      <section class="section-padding project-overview-section">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 wow animate__animated animate__fadeInLeft">
              <div class="image-frame">
                <img src="img/project-.png" alt="Citihaus Harmony residential project">
              </div>
            </div>
            <div class="col-lg-6 wow animate__animated animate__fadeInRight">
              <span class="section-kicker">Project Overview</span>
              <h2>A balanced home address in a fast-growing corridor</h2>
              <p>Citihaus Harmony brings together efficient home planning, approachable connectivity, and the comfort of a developing residential neighborhood. The project is designed for families who want a practical South Kolkata address with everyday essentials within easy reach.</p>
              <p>From first site visit to final documentation, Citihaus Realty keeps the process transparent, guided, and simple for buyers and investors.</p>
              <ul class="about-highlights">
                <li><i class="bi bi-check-circle-fill"></i> Residential planning focused on natural light and usable space</li>
                <li><i class="bi bi-check-circle-fill"></i> Convenient access to Joka, Behala, Pailan, and Thakurpukur</li>
                <li><i class="bi bi-check-circle-fill"></i> Guided support for visit, booking, documentation, and handover</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <section class="section-padding project-amenity-section">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Amenities</span>
            <h2>Comforts built for everyday living</h2>
          </div>
          <div class="row g-4">
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp"><article class="detail-feature-card"><i class="bi bi-building-check"></i><h3>Smart Layouts</h3><p>Efficient plans that prioritize usable room sizes and simple movement.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".1s"><article class="detail-feature-card"><i class="bi bi-shield-check"></i><h3>Secure Living</h3><p>Planned entry, common-area lighting, and resident-focused circulation.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".2s"><article class="detail-feature-card"><i class="bi bi-tree"></i><h3>Open Edges</h3><p>Balanced open areas for light, ventilation, and neighborhood ease.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".3s"><article class="detail-feature-card"><i class="bi bi-geo-alt"></i><h3>Connected Address</h3><p>Close to South Kolkata growth pockets, transit routes, and essentials.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp"><article class="detail-feature-card"><i class="bi bi-car-front"></i><h3>Parking Zone</h3><p>Organized vehicle movement and practical parking support for residents.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".1s"><article class="detail-feature-card"><i class="bi bi-lightbulb"></i><h3>Common Lighting</h3><p>Well-lit common spaces planned for safer daily access after dark.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".2s"><article class="detail-feature-card"><i class="bi bi-water"></i><h3>Water Supply</h3><p>Reliable water planning for practical everyday residential use.</p></article></div>
            <div class="col-sm-6 col-lg-3 wow animate__animated animate__fadeInUp" data-wow-delay=".3s"><article class="detail-feature-card"><i class="bi bi-person-walking"></i><h3>Walkable Spaces</h3><p>Usable internal pathways for simple movement through the project.</p></article></div>
          </div>
        </div>
      </section>

      <section class="section-padding project-spec-section">
        <div class="container">
          <div class="row g-4">
            <div class="col-12 text-center wow animate__animated animate__fadeInUp">
              <span class="section-kicker">Specifications</span>
              <h2>Clear details for confident decisions</h2>
              <p>Review the core construction notes and home finishes before you plan a visit or request current pricing.</p>
              <a href="contact-us.html#enquiry" class="btn btn-gold">Request Price Details</a>
            </div>
            <div class="col-12 wow animate__animated animate__fadeInUp">
              <div class="project-spec-list">
                <div><i class="bi bi-building"></i><span>Structure</span><strong>RCC framed structure</strong></div>
                <div><i class="bi bi-grid-3x3"></i><span>Flooring</span><strong>Vitrified tile finish</strong></div>
                <div><i class="bi bi-cup-hot"></i><span>Kitchen</span><strong>Granite platform with sink point</strong></div>
                <div><i class="bi bi-droplet"></i><span>Bathroom</span><strong>Branded sanitary fittings</strong></div>
                <div><i class="bi bi-window"></i><span>Windows</span><strong>Powder-coated aluminium windows</strong></div>
                <div><i class="bi bi-lightning-charge"></i><span>Electrical</span><strong>Concealed wiring with modular switches</strong></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-padding floorplan-section">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Project Plans</span>
            <h2>Plans</h2>
          </div>
          <div class="plans-tabs wow animate__animated animate__fadeInUp">
            <ul class="nav nav-tabs justify-content-center" id="projectPlanTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="master-plan-tab" data-bs-toggle="tab" data-bs-target="#master-plan" type="button" role="tab" aria-controls="master-plan" aria-selected="true">Master Plan</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="floor-plans-tab" data-bs-toggle="tab" data-bs-target="#floor-plans" type="button" role="tab" aria-controls="floor-plans" aria-selected="false">Floor Plans</button>
              </li>
            </ul>
            <div class="tab-content plans-tab-content" id="projectPlanTabsContent">
              <div class="tab-pane fade show active" id="master-plan" role="tabpanel" aria-labelledby="master-plan-tab" tabindex="0">
                <div class="plan-image-panel">
                  <img src="img/plan-1.jpg" alt="Citihaus Harmony master plan">
                </div>
              </div>
              <div class="tab-pane fade" id="floor-plans" role="tabpanel" aria-labelledby="floor-plans-tab" tabindex="0">
                <div class="plan-image-panel">
                  <img src="img/plan-2.jpg" alt="Citihaus Harmony floor plan">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-padding project-gallery-preview">
        <div class="container">
          <div class="section-heading text-center wow animate__animated animate__fadeInUp">
            <span class="section-kicker">Gallery</span>
            <h2>Exterior and interior views</h2>
          </div>
          <div class="project-gallery-tabs wow animate__animated animate__fadeInUp">
            <ul class="nav nav-pills justify-content-center" id="projectGalleryTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="exterior-tab" data-bs-toggle="pill" data-bs-target="#exterior-gallery" type="button" role="tab" aria-controls="exterior-gallery" aria-selected="true">Exterior</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="interior-tab" data-bs-toggle="pill" data-bs-target="#interior-gallery" type="button" role="tab" aria-controls="interior-gallery" aria-selected="false">Interior</button>
              </li>
            </ul>
            <div class="tab-content" id="projectGalleryTabsContent">
              <div class="tab-pane fade show active" id="exterior-gallery" role="tabpanel" aria-labelledby="exterior-tab" tabindex="0">
                <div id="exteriorGallerySlider" class="carousel slide detail-gallery-slider" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                    <button type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Exterior slide 1"></button>
                    <button type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide-to="1" aria-label="Exterior slide 2"></button>
                  </div>
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <div class="detail-gallery-slide">
                        <a href="img/project-.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior view"><img src="img/project-.png" alt="Citihaus Harmony exterior view"></a>
                        <a href="img/project-2.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior reference"><img src="img/project-2.png" alt="Citihaus Harmony exterior reference"></a>
                        <a href="img/project-3.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony completed exterior reference"><img src="img/project-3.png" alt="Citihaus Harmony completed exterior reference"></a>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="detail-gallery-slide">
                        <a href="img/project-4.png" data-fancybox="project-exterior" data-caption="Citihaus Harmony exterior angle"><img src="img/project-4.png" alt="Citihaus Harmony exterior angle"></a>
                        <a href="img/img1.jpg" data-fancybox="project-exterior" data-caption="Citihaus Harmony site view"><img src="img/img1.jpg" alt="Citihaus Harmony site view"></a>
                        <a href="img/img3.jpg" data-fancybox="project-exterior" data-caption="Citihaus Harmony project approach"><img src="img/img3.jpg" alt="Citihaus Harmony project approach"></a>
                      </div>
                    </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide="prev" aria-label="Previous exterior image">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#exteriorGallerySlider" data-bs-slide="next" aria-label="Next exterior image">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  </button>
                </div>
              </div>
              <div class="tab-pane fade" id="interior-gallery" role="tabpanel" aria-labelledby="interior-tab" tabindex="0">
                <div id="interiorGallerySlider" class="carousel slide detail-gallery-slider" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                    <button type="button" data-bs-target="#interiorGallerySlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Interior slide 1"></button>
                    <button type="button" data-bs-target="#interiorGallerySlider" data-bs-slide-to="1" aria-label="Interior slide 2"></button>
                  </div>
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <div class="detail-gallery-slide">
                        <a href="img/banner6.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony living reference"><img src="img/banner6.jpg" alt="Citihaus Harmony interior living reference"></a>
                        <a href="img/about.png" data-fancybox="project-interior" data-caption="Citihaus Harmony planning reference"><img src="img/about.png" alt="Citihaus Harmony interior planning reference"></a>
                        <a href="img/project-4.png" data-fancybox="project-interior" data-caption="Citihaus Harmony finish reference"><img src="img/project-4.png" alt="Citihaus Harmony interior finish reference"></a>
                      </div>
                    </div>
                    <div class="carousel-item">
                      <div class="detail-gallery-slide">
                        <a href="img/banner1.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony interior reference"><img src="img/banner1.jpg" alt="Citihaus Harmony interior reference"></a>
                        <a href="img/banner2.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony room reference"><img src="img/banner2.jpg" alt="Citihaus Harmony room reference"></a>
                        <a href="img/banner5.jpg" data-fancybox="project-interior" data-caption="Citihaus Harmony space reference"><img src="img/banner5.jpg" alt="Citihaus Harmony space reference"></a>
                      </div>
                    </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#interiorGallerySlider" data-bs-slide="prev" aria-label="Previous interior image">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#interiorGallerySlider" data-bs-slide="next" aria-label="Next interior image">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-padding project-location-section">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-5 wow animate__animated animate__fadeInLeft">
              <span class="section-kicker">Location</span>
              <h2>Joka, South Kolkata</h2>
              <p>The project sits in one of South Kolkata's expanding residential belts, with access to nearby education, healthcare, shopping, and commuting routes.</p>
              <ul class="project-location-list">
                <li><i class="bi bi-check2"></i> Near Joka and Thakurpukur growth corridor</li>
                <li><i class="bi bi-check2"></i> Connected to Behala and Pailan neighborhoods</li>
                <li><i class="bi bi-check2"></i> Suitable for end-use and long-term holding</li>
              </ul>
            </div>
            <div class="col-lg-7 wow animate__animated animate__fadeInRight">
              <div class="map-wrap">
                <iframe title="Citihaus Harmony location map" src="https://www.google.com/maps?q=Joka%20Kolkata%20West%20Bengal&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="about-cta project-detail-cta">
        <div class="container">
          <div class="about-cta-box wow animate__animated animate__fadeInUp">
            <div class="row align-items-center g-4">
              <div class="col-lg-8">
                <span class="section-kicker">Book A Site Visit</span>
                <h2>See Citihaus Harmony with a guided visit</h2>
                <p>Share your preferred time and our team will help with project details, visit planning, pricing, and documentation guidance.</p>
              </div>
              <div class="col-lg-4 text-lg-end">
                <a href="contact-us.html#enquiry" class="btn btn-gold me-2">Enquire Now</a>
                <a href="projects.html" class="btn btn-outline-light">Back To Projects</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main> -->

   <?php include('footer.php') ?>
   <?php include('script.php') ?>
   <script>
    $(document).ready(function () {
    $('.floating-enquiry.open_modal_enquiry').attr('data-remote', 'send-enquiry/<?php echo $title ; ?>');
});
   </script>
  </body>
</html>
