<footer class="bg-grey">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="logo-flex">
          <div class="footer-logo me-5">
                                      <?php
$query2=mysqli_query($conn,"SELECT * FROM system_settings WHERE 1");
$row2=mysqli_fetch_assoc($query2);
?>
            <a href="index.php">
  
              <img src="<?=$base_url?>images/Upload/logo/<?=$row2['footer_logo']?>">
            </a>
          </div>
          <div class="follow-us">
            <h5>Follow Us</h5>
 
            <ul class="no-bullet ps-0 mb-0 d-flex">
              <li><a href="<?=$row2['facebook_url']?>" target="_blank"><i class="ri-facebook-fill"></i></a></li>
              <li><a href="<?=$row2['twitter_url']?>" target="_blank"><i class="ri-twitter-x-line"></i></a></li>
              <li><a href="<?=$row2['linkedin_url']?>" target="_blank"><i class="ri-linkedin-line"></i></a></li>
              <li><a href="<?=$row2['instagram_url']?>" target="_blank"><i class="ri-instagram-line"></i></a></li>
            <!--   <li><a href=""><i class="ri-dribbble-line"></i></a></li> -->
            </ul>
          </div>
        </div>
                      <?php
$query1=mysqli_query($conn,"SELECT * FROM about_who_we_are_tbl WHERE 1");
$row1=mysqli_fetch_assoc($query1);
?>
        <div class="mt-4 text-white" style="color:white !important"><?=substr_replace($row1['content'], " ...", 178);?></div>
      </div>
      <div class="col-md-3">
        <h5 class="text-white text-uppercase mb-4">Quick Links</h5>
        <ul class="ps-0 mb-0 no-bullet">
          <li class="border-list"><a href="<?=$base_url?>services.php">Services</a></li>
          <li class="border-list"><a href="our-work.php">Our Work</a></li>
          <li class="border-list"><a href="blog.php">Blog</a></li>
          <li class="border-list"><a href="testimonial.php">Customer Review</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5 class="text-white text-uppercase mb-4">contact info</h5>
        <ul class="ps-0 mb-0 no-bullet">
<?php if($row2['head_office']==true){
  echo'<li class="border-list"><i class="ri-map-pin-line"></i> <a href="https://maps.app.goo.gl/XZpXP1fCZqW9fqHX6" target="_blank">'.$row2['head_office'].'</a></li>';
}?>
   

          <li class="border-list"><i class="ri-map-pin-line"></i> <a href="https://maps.app.goo.gl/HB3tE2rZ5VpuD912A" target="_blank"><?=$row2['website_address']?></a></li>
          <li class="border-list"><i class="ri-mail-line"></i> <a href="mailto:<?=$row2['website_email_id']?>"><?=$row2['website_email_id']?></a></li>
         
           
    <?php
if($row2['mobile_number1']==true){
  echo'<li class="border-list"><i class="ri-smartphone-line"></i><a href="tel:'.$row2['mobile_number1'].'">'.$row2['mobile_number1'].'</a></li>';
}


if($row2['tel_number']==true){
  echo'<li class="border-list"><i class="ri-smartphone-line"></i><a href="tel:'.$row2['tel_number'].'">'.$row2['tel_number'].'</a></li>';
}
    ?>
       

          
        </ul>
      </div>
    </div>
    </div>
</footer>

<footer class="black-bg p-3">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="copyright">
          <p class="mb-0 text-white text-uppercase">Show Art Production &copy; <?= date('Y'); ?>. all right reserved. Design & Developed by <a href="https://websutility.com/" target="_blank" class="text-white">Websutility.com</a></p>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- fact counter -->
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js'></script>
<script type="text/javascript">
   $(document).ready(function($) {
      $('.count-number').counterUp({
          delay: 10,
          time: 10000
      });
   });
</script>

<!-- navbar -->
<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="js/webslidemenu.js"></script>
<script type='text/javascript'>
    $(document).ready(function () {
      $("a[data-theme]").click(function () {
        $("head link#theme").attr("href", $(this).data("theme"));
        $(this).toggleClass('active').siblings().removeClass('active');
      });
      $("a[data-effect]").click(function () {
        $("head link#effect").attr("href", $(this).data("effect"));
        $(this).toggleClass('active').siblings().removeClass('active');
      });
    });
</script>

<!-- scroll to top -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript">var scrolltotop={setting:{startline:100,scrollto:0,scrollduration:1e3,fadeduration:[500,100]},controlHTML:'<img src="img/arrow86.png" />',controlattrs:{offsetx:5,offsety:5},anchorkeyword:"#top",state:{isvisible:!1,shouldvisible:!1},scrollup:function(){this.cssfixedsupport||this.$control.css({opacity:0});var t=isNaN(this.setting.scrollto)?this.setting.scrollto:parseInt(this.setting.scrollto);t="string"==typeof t&&1==jQuery("#"+t).length?jQuery("#"+t).offset().top:0,this.$body.animate({scrollTop:t},this.setting.scrollduration)},keepfixed:function(){var t=jQuery(window),o=t.scrollLeft()+t.width()-this.$control.width()-this.controlattrs.offsetx,s=t.scrollTop()+t.height()-this.$control.height()-this.controlattrs.offsety;this.$control.css({left:o+"px",top:s+"px"})},togglecontrol:function(){var t=jQuery(window).scrollTop();this.cssfixedsupport||this.keepfixed(),this.state.shouldvisible=t>=this.setting.startline?!0:!1,this.state.shouldvisible&&!this.state.isvisible?(this.$control.stop().animate({opacity:1},this.setting.fadeduration[0]),this.state.isvisible=!0):0==this.state.shouldvisible&&this.state.isvisible&&(this.$control.stop().animate({opacity:0},this.setting.fadeduration[1]),this.state.isvisible=!1)},init:function(){jQuery(document).ready(function(t){var o=scrolltotop,s=document.all;o.cssfixedsupport=!s||s&&"CSS1Compat"==document.compatMode&&window.XMLHttpRequest,o.$body=t(window.opera?"CSS1Compat"==document.compatMode?"html":"body":"html,body"),o.$control=t('<div id="topcontrol">'+o.controlHTML+"</div>").css({position:o.cssfixedsupport?"fixed":"absolute",bottom:o.controlattrs.offsety,right:o.controlattrs.offsetx,opacity:0,cursor:"pointer"}).attr({title:"Scroll to Top"}).click(function(){return o.scrollup(),!1}).appendTo("body"),document.all&&!window.XMLHttpRequest&&""!=o.$control.text()&&o.$control.css({width:o.$control.width()}),o.togglecontrol(),t('a[href="'+o.anchorkeyword+'"]').click(function(){return o.scrollup(),!1}),t(window).bind("scroll resize",function(t){o.togglecontrol()})})}};scrolltotop.init();</script>
<noscript>Not seeing a <a href="https://www.scrolltotop.com/">Scroll to Top Button</a>? Go to our FAQ page for more info.</noscript>


<!-- slick slider -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript">
  $('.event-slick').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    fade: true,
    asNavFor: '.slider-nav'
  });
  $('.slider-nav').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    asNavFor: '.event-slick',
    dots: false,
    arrows: false,
    centerMode: true,
    focusOnSelect: true
  });
</script>
<script type="text/javascript">
  $('.slick1').slick({
    dots: true,
    infinite: true,
    speed: 300,
    slidesToShow: 2,
    slidesToScroll: 2,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
      // You can unslick at a given breakpoint now by adding:
      // settings: "unslick"
      // instead of a settings object
    ]
  });
</script>

<script type="text/javascript">
  $('.slick2').slick({
    dots: true,
    infinite: false,
    speed: 300,
    slidesToShow: 1,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
      // You can unslick at a given breakpoint now by adding:
      // settings: "unslick"
      // instead of a settings object
    ]
  });
</script>

<script type="text/javascript">
  $('.slick3').slick({
    dots: true,
    infinite: false,
    speed: 300,
    slidesToShow: 3,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
      // You can unslick at a given breakpoint now by adding:
      // settings: "unslick"
      // instead of a settings object
    ]
  });
</script>

<script type="text/javascript">
  $('.slick4').slick({
    dots: true,
    infinite: false,
    speed: 300,
    slidesToShow: 3,
    slidesToScroll: 1,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
      // You can unslick at a given breakpoint now by adding:
      // settings: "unslick"
      // instead of a settings object
    ]
  });
</script>

<!-- filter gallery -->
<script src='https://cdnjs.cloudflare.com/ajax/libs/mixitup/2.1.11/jquery.mixitup.min.js'></script>
<script type="text/javascript">
  $(function () {
    
    var filterList = {
    
      init: function () {
      
        // https://mixitup.kunkalabs.com/
        $('#gallery').mixItUp({
          selectors: {
            target: '.gallery-item',
            filter: '.filter' 
          },
          load: {
            filter: '.print, .strategy, .logo, .web' // show all items on page load.
          }     
        });               
      
      }

    };
    
    // Filter ALL the things
    filterList.init();
    
  });
</script>

<!-- fancybox -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>

<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement(
        {pageLanguage: 'en'},
        'google_translate_element'
    );
  }
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>



<script type="text/javascript">
    $(document).ready(function() {
  $('#email-form').submit(function(event) {
    event.preventDefault();
    var subscriberemail = $('#search').val();
    $.ajax({
      url: 'subscriber.php',
      method: 'POST',
      data: { subscriberemail: subscriberemail },
      success: function(response) {
        $('#submessage').html(response);
      }
    });
  });
});

</script>






<script type="text/javascript">
    function latest_news_manage(pid, type) {
        console.log('Function called with pid:', pid, 'and type:', type);

        $.ajax({
            type: "POST",
            url: "latest_newsblog_manage.php",
            data: { pid: pid, type: type },
            success: function(result) {
                console.log('AJAX request completed with result:', result);
                if (type !== 'latest_news') {
                    console.log('User not logged in');
                } else {
                       if(pid==1){
                  $('#pills-home').html(result);
            }else if(pid==2){
$('#pills-profile').html(result);
            }else if(pid==3){
              $('#pills-contact').html(result);
            }
              
                  
                    // console.log('Success:', result);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.log('Status:', status);
                console.log('XHR:', xhr);
            }
        });
    }
</script>
</body>

</html>